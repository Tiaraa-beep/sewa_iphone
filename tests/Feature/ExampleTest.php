<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_halaman_utama_bisa_diakses(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_kalkulasi_sewa_iphone_berhasil(): void
    {
        // Uji simulasi sewa iphone15 selama 3 hari (300.000 * 3 = 900.000)
        $response = $this->get('/?device=iphone15&days=3');
        $response->assertStatus(200);
        $response->assertSee('Rp 900.000');
    }
}