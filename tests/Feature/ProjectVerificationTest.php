<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\Routine;
use App\Models\User;
use Database\Seeders\ExerciseSeeder;
use Database\Seeders\RoutineSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function exercise(string $name): Exercise
    {
        return Exercise::create(['name' => $name, 'muscle_group' => 'Piernas']);
    }

    private function routine(User $owner, bool $public = true, int $count = 1): Routine
    {
        $routine = $owner->routines()->create([
            'name' => 'Rutina de prueba', 'difficulty' => 'beginner',
            'location' => 'home', 'is_public' => $public, 'is_template' => false,
        ]);
        for ($i = 0; $i < $count; $i++) {
            $exercise = $this->exercise('Ejercicio '.$i);
            $routine->exercises()->attach($exercise->id, [
                'sets' => 3, 'reps' => '10', 'rest_seconds' => 60, 'position' => $i,
            ]);
        }
        return $routine;
    }

    public function test_login_logout_and_protected_dashboard(): void
    {
        $user = User::factory()->create(['email' => 'usuario@example.org', 'country_code' => 'ES']);
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->post(route('login'), ['email' => 'USUARIO@example.org', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_invalid_password_is_rejected(): void
    {
        User::factory()->create(['email' => 'usuario@example.org']);
        $this->post(route('login'), ['email' => 'usuario@example.org', 'password' => 'incorrecta'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_seeded_routines_are_filtered_by_location(): void
    {
        $this->seed(ExerciseSeeder::class);
        $this->seed(RoutineSeeder::class);
        $home = $this->get(route('routines.index', ['location' => 'home']))->assertOk()->viewData('routines');
        $gym = $this->get(route('routines.index', ['location' => 'gym']))->assertOk()->viewData('routines');
        $this->assertEquals(['home'], $home->pluck('location')->unique()->values()->all());
        $this->assertEquals(['gym'], $gym->pluck('location')->unique()->values()->all());
        $this->assertSame(2, $home->count());
        $this->assertSame(2, $gym->count());
        $this->assertSame(['Sin material'], $home->getCollection()->flatMap->exercises->pluck('equipment')->unique()->values()->all());
        $equipment = $gym->getCollection()->flatMap->exercises->pluck('equipment')->all();
        $this->assertNotContains('Sin material', $equipment);
        $this->assertContains('Máquina', $equipment);
        $this->assertContains('Mancuernas', $equipment);
    }

    public function test_create_routine_with_exercise_settings(): void
    {
        $user = User::factory()->create();
        $exercise = $this->exercise('Sentadilla');
        $this->actingAs($user)->post(route('routines.store'), [
            'name' => 'Piernas en casa', 'difficulty' => 'beginner', 'location' => 'home',
            'is_public' => true, 'exercises' => [$exercise->id],
            'settings' => [$exercise->id => ['sets' => 3, 'reps' => '10', 'rest_seconds' => 60]],
        ])->assertRedirect();
        $routine = Routine::where('name', 'Piernas en casa')->firstOrFail();
        $this->assertSame($user->id, $routine->user_id);
        $this->assertDatabaseHas('routine_exercise', [
            'routine_id' => $routine->id, 'exercise_id' => $exercise->id,
            'sets' => 3, 'reps' => '10', 'rest_seconds' => 60,
        ]);
    }

    public function test_invalid_routine_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('routines.store'), [
            'name' => '', 'difficulty' => 'beginner', 'location' => 'unknown', 'exercises' => [],
        ])->assertSessionHasErrors(['name', 'location', 'exercises', 'settings']);
        $this->assertDatabaseCount('routines', 0);
    }

    public function test_owner_can_update_and_delete_a_routine(): void
    {
        $owner = User::factory()->create();
        $routine = $this->routine($owner);
        $exercise = $routine->exercises()->firstOrFail();
        $this->actingAs($owner)->put(route('routines.update', $routine), [
            'name' => 'Rutina actualizada', 'difficulty' => 'intermediate', 'location' => 'gym',
            'is_public' => false, 'exercises' => [$exercise->id],
            'settings' => [$exercise->id => ['sets' => 4, 'reps' => '12', 'rest_seconds' => 90]],
        ])->assertRedirect(route('routines.show', $routine));
        $this->assertDatabaseHas('routines', ['id' => $routine->id, 'name' => 'Rutina actualizada', 'location' => 'gym']);
        $this->assertDatabaseHas('routine_exercise', ['routine_id' => $routine->id, 'sets' => 4]);
        $this->delete(route('routines.destroy', $routine))->assertRedirect(route('routines.index'));
        $this->assertModelMissing($routine);
    }

    public function test_private_routine_is_protected_from_other_users(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $routine = $this->routine($owner, false);
        $this->actingAs($other)->get(route('routines.show', $routine))->assertNotFound();
        $this->get(route('routines.edit', $routine))->assertForbidden();
        $this->delete(route('routines.destroy', $routine))->assertForbidden();
        $this->assertModelExists($routine);
    }

    public function test_completion_records_session_and_experience(): void
    {
        $user = User::factory()->create();
        $routine = $this->routine($user, true, 2);
        $this->actingAs($user)->post(route('routines.complete', $routine), [
            'duration_minutes' => 30, 'notes' => 'Sesión de prueba',
        ])->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('workout_sessions', [
            'user_id' => $user->id, 'routine_id' => $routine->id,
            'duration_minutes' => 30, 'xp_earned' => 50,
        ]);
        $this->assertSame(50, $user->fresh()->total_xp);
        $this->get(route('workouts.index'))->assertOk();
    }

    public function test_invalid_duration_is_rejected(): void
    {
        $user = User::factory()->create();
        $routine = $this->routine($user);
        $this->actingAs($user)->post(route('routines.complete', $routine), ['duration_minutes' => 4])
            ->assertSessionHasErrors('duration_minutes');
        $this->assertDatabaseCount('workout_sessions', 0);
    }

    public function test_empty_routine_cannot_be_completed(): void
    {
        $user = User::factory()->create();
        $routine = $this->routine($user, true, 0);
        $this->actingAs($user)->post(route('routines.complete', $routine), ['duration_minutes' => 20])
            ->assertStatus(422);
        $this->assertDatabaseCount('workout_sessions', 0);
    }

    public function test_sixth_session_of_the_day_is_rejected(): void
    {
        $user = User::factory()->create();
        $routine = $this->routine($user);
        for ($i = 0; $i < 5; $i++) {
            $user->workoutSessions()->create([
                'routine_id' => $routine->id, 'completed_at' => now(),
                'duration_minutes' => 20, 'xp_earned' => 40,
            ]);
        }
        $this->actingAs($user)->post(route('routines.complete', $routine), ['duration_minutes' => 20])
            ->assertSessionHasErrors('duration_minutes');
        $this->assertDatabaseCount('workout_sessions', 5);
    }

    public function test_global_and_national_rankings_are_sorted(): void
    {
        $a = User::factory()->create(['country_code' => 'ES']);
        $b = User::factory()->create(['country_code' => 'ES']);
        $c = User::factory()->create(['country_code' => 'FR']);
        $a->forceFill(['total_xp' => 100])->save();
        $b->forceFill(['total_xp' => 300])->save();
        $c->forceFill(['total_xp' => 500])->save();
        $global = $this->get(route('rankings'))->assertOk()->viewData('users');
        $national = $this->get(route('rankings', ['scope' => 'national', 'country' => 'ES']))
            ->assertOk()->viewData('users');
        $this->assertSame([$c->id, $b->id, $a->id], $global->pluck('id')->all());
        $this->assertSame([$b->id, $a->id], $national->pluck('id')->all());
    }

    public function test_dashboard_shows_level_for_total_experience(): void
    {
        $user = User::factory()->create(['country_code' => 'ES']);
        $user->forceFill(['total_xp' => 1500])->save();
        $level = $this->actingAs($user)->get(route('dashboard'))->assertOk()->viewData('level');
        $this->assertSame('Plata', $level['name']);
    }

    public function test_catalog_requires_admin_and_protects_used_exercises(): void
    {
        $user = User::factory()->create();
        $routine = $this->routine($user);
        $exercise = $routine->exercises()->firstOrFail();
        $this->actingAs($user)->get(route('admin.exercises.index'))->assertForbidden();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin)->get(route('admin.exercises.index'))->assertOk();
        $this->delete(route('admin.exercises.destroy', $exercise))->assertSessionHasErrors('exercise');
        $this->assertModelExists($exercise);
    }
}
