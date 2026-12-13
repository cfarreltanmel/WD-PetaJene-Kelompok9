<?php

namespace Tests\Feature;

use Tests\TestCase;

class SharedRoutesTest extends TestCase
{
    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee("Peta Je'ne", false);
        $response->assertSee('Daftar Sumber Air');
    }

    public function test_sumur_detail_page_renders_successfully(): void
    {
        $response = $this->get(route('sumur.show', 1));

        $response->assertStatus(200);
        $response->assertSee('Detail Sumur #1');
    }

    public function test_lapor_create_page_renders_successfully(): void
    {
        $response = $this->get(route('lapor.create'));

        $response->assertStatus(200);
        $response->assertSee('Lapor Kondisi Sumber Air');
    }

    public function test_laporan_konfirmasi_redirects_with_status_flash(): void
    {
        $response = $this->from(route('sumur.show', 1))
            ->post(route('laporan.konfirmasi', 1));

        $response->assertRedirect(route('sumur.show', 1));
        $response->assertSessionHas('status');
    }

    public function test_lapor_store_redirects_home_with_status_flash(): void
    {
        $response = $this->post(route('lapor.store'));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('status');
    }
}
