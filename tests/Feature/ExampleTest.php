<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        // Проверяем, что главная страница редиректит на login
        $response->assertRedirect(route('login'));
    }

    public function test_login_page_loads_successfully(): void
    {
        $response = $this->get('/login');

        // Проверяем, что страница логина загружается успешно
        $response->assertStatus(200);
        $response->assertSee('Вход в систему');
    }
}
