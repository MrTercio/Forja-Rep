<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\PasswordResetMail;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordRecoveryTest extends TestCase
{
    use RefreshDatabase;

    private const MESSAGE = 'Si existe una cuenta con ese correo, recibirás un enlace para restablecer la contraseña.';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.url' => 'https://forjarep.example.org',
            'mail.default' => 'smtp',
            'mail.from.address' => 'cuentas@forjarep.example.org',
        ]);
        Notification::fake();
    }

    public function test_existing_and_unknown_addresses_get_the_same_response(): void
    {
        $user = User::factory()->create(['email' => 'MiUsuario@Example.org']);

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => '  miusuario@example.org  '])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', self::MESSAGE)
            ->assertSessionDoesntHaveErrors();

        Notification::assertSentTo($user, ResetPassword::class);

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'desconocido@example.org'])
            ->assertSessionHas('status', self::MESSAGE)
            ->assertSessionDoesntHaveErrors();

        Notification::assertCount(1);
    }

    public function test_reset_link_uses_the_configured_url_and_can_reset_a_legacy_address(): void
    {
        $user = User::factory()->create(['email' => 'MiUsuario@Example.org']);

        $this->post(route('password.email'), ['email' => 'miusuario@example.org']);

        $notification = Notification::sent($user, ResetPassword::class)->first();
        $this->assertNotNull($notification);
        $this->assertStringStartsWith('https://forjarep.example.org/reset-password/', $notification->toMail($user)->actionUrl);

        $this->post(route('password.update'), [
            'token' => $notification->token,
            'email' => 'MIUSUARIO@example.org',
            'password' => 'NuevaClave123!',
            'password_confirmation' => 'NuevaClave123!',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('NuevaClave123!', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_unconfigured_mail_does_not_create_a_token_or_claim_to_send(): void
    {
        config(['mail.default' => 'array']);
        User::factory()->create(['email' => 'usuario@example.org']);

        $this->post(route('password.email'), ['email' => 'usuario@example.org'])
            ->assertSessionHas('reset_error');

        Notification::assertNothingSent();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_resend_requires_an_api_key(): void
    {
        config(['mail.default' => 'resend', 'services.resend.key' => '']);
        $this->assertFalse(PasswordResetMail::isConfigured());

        config(['services.resend.key' => 'test-key']);
        $this->assertTrue(PasswordResetMail::isConfigured());
    }

    public function test_registration_normalizes_and_rejects_case_duplicates(): void
    {
        $this->post(route('register'), [
            'name' => 'Prueba',
            'email' => '  USUARIO@Example.org  ',
            'country_code' => 'ES',
            'password' => 'Prueba123!',
            'password_confirmation' => 'Prueba123!',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'usuario@example.org']);

        $this->post(route('logout'));
        $this->post(route('register'), [
            'name' => 'Otra cuenta',
            'email' => 'Usuario@EXAMPLE.org',
            'country_code' => 'ES',
            'password' => 'Prueba123!',
            'password_confirmation' => 'Prueba123!',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_ambiguous_legacy_addresses_do_not_receive_a_reset(): void
    {
        User::factory()->create(['email' => 'Usuario@example.org']);
        User::factory()->create(['email' => 'usuario@example.org']);

        $this->post(route('password.email'), ['email' => 'usuario@example.org'])
            ->assertSessionHas('status', self::MESSAGE);

        Notification::assertNothingSent();
    }
}
