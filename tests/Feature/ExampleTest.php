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

        $response->assertStatus(200)
            ->assertSee('5 APLIKASI')
            ->assertSee('Pemanggil Antrean Poliklinik')
            ->assertSee(route('pemanggil.poliklinik'), false)
            ->assertSee('Pemanggil Antrean Administrasi')
            ->assertSee(route('pemanggil.administrasi'), false);
    }
}
