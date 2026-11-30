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

        $response->assertOk()
            ->assertSee('Bersama Menjaga Kesehatan Masyarakat')
            ->assertSee('Capaian & Indikator Utama Kabupaten Ende')
            ->assertSee('Fransisca Nusanumba Ero, S.Si.T., M.P.H.')
            ->assertSee(route('faskes'), false)
            ->assertSee(route('sip-sik'), false);
    }
}
