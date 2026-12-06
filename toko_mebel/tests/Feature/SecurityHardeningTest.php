<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_attempts_are_limited_across_legacy_login_aliases(): void
    {
        $email = 'rate-limit-'.fake()->uuid().'@example.com';
        $rateLimitKey = hash('sha256', strtolower($email).'|127.0.0.1');
        RateLimiter::clear($rateLimitKey);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $path = $attempt % 2 === 0 ? '/login' : '/user/login';
            $this->post($path, [
                'email' => $email,
                'password' => 'incorrect-password',
            ]);
        }

        $this->post('/login', [
            'email' => $email,
            'password' => 'incorrect-password',
        ])
            ->assertRedirect('/login')
            ->assertSessionHas('error');
    }
}
