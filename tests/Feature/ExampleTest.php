<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_landing_memuat_vanta_rough_notation_dan_lottie(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('VANTA.NET', false)
            ->assertSee('0xF4A940', false)
            ->assertSee('0x4A2312', false)
            ->assertSee('RoughNotation.annotate', false)
            ->assertSee('lottie.loadAnimation', false)
            ->assertSee('setSpeed(0.55)', false)
            ->assertSee('new Lenis', false)
            ->assertSee('animations/materi.json', false)
            ->assertSee('animations/kuis.json', false)
            ->assertSee('animations/game.json', false);

        foreach (['materi.json', 'kuis.json', 'game.json'] as $file) {
            $path = public_path('animations/' . $file);
            $this->assertFileExists($path);
            $decoded = json_decode((string) file_get_contents($path), true);
            $this->assertIsArray($decoded);
            $this->assertArrayHasKey('layers', $decoded);
        }

        $this->get('/login')->assertStatus(200);
    }
}
