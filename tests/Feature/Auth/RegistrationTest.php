<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200)
            ->assertSee('placeholder="Mínimo 8 caracteres"', false)
            ->assertSee('Debe contener al menos 8 caracteres.');
    }

    public function test_registration_validation_messages_are_in_spanish(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => '',
            'email' => '',
            'password' => 'short',
            'password_confirmation' => 'different',
        ]);

        $response->assertRedirect('/register')
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $errors = session('errors')->getBag('default');
        $this->assertSame('El campo nombre completo es obligatorio.', $errors->first('name'));
        $this->assertSame('El campo correo electrónico es obligatorio.', $errors->first('email'));
        $this->assertContains('La contraseña debe tener al menos 8 caracteres.', $errors->get('password'));
        $this->assertContains('Las contraseñas no coinciden.', $errors->get('password'));
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }
}
