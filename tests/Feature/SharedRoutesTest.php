<?php

namespace Tests\Feature;

use Tests\TestCase;

class SharedRoutesTest extends TestCase
{
    public function test_home_page_renders_in_lite_mode_by_default(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('<html lang="id" data-mode="lite">', false);
        $response->assertSee("PETA JE'NE", false);
        $response->assertSee('Mode aktif: LITE');
        $response->assertDontSee('Slot Peta Interaktif (Leaflet)');
    }

    public function test_user_can_switch_between_normal_and_lite_modes(): void
    {
        $switchNormal = $this->from(route('home'))
            ->post(route('mode.update'), ['mode' => 'normal']);

        $switchNormal->assertRedirect(route('home'));
        $switchNormal->assertSessionHas('app_mode', 'normal');
        $switchNormal->assertCookie('app_mode', 'normal');

        $normalHome = $this->get(route('home'));
        $normalHome->assertStatus(200);
        $normalHome->assertSee('<html lang="id" data-mode="normal">', false);
        $normalHome->assertSee('Mode aktif: NORMAL');
        $normalHome->assertSee('Slot Peta Interaktif (Leaflet)');

        $switchLite = $this->from(route('home'))
            ->post(route('mode.update'), ['mode' => 'lite']);

        $switchLite->assertRedirect(route('home'));
        $switchLite->assertSessionHas('app_mode', 'lite');
        $switchLite->assertCookie('app_mode', 'lite');

        $liteHome = $this->get(route('home'));
        $liteHome->assertStatus(200);
        $liteHome->assertSee('Mode aktif: LITE');
        $liteHome->assertDontSee('Slot Peta Interaktif (Leaflet)');
    }

    public function test_invalid_mode_falls_back_to_lite(): void
    {
        $response = $this->from(route('home'))
            ->post(route('mode.update'), ['mode' => 'unknown']);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('app_mode', 'lite');
        $response->assertCookie('app_mode', 'lite');
    }

    public function test_sumur_detail_page_renders_successfully(): void
    {
        $response = $this->get(route('sumur.show', 1));

        $response->assertStatus(200);
        $response->assertSee('Detail Sumur #1');
        $response->assertSee('Perbarui Status');
        $response->assertSee('Kirim Laporan');
    }

    public function test_lapor_create_page_renders_successfully(): void
    {
        $response = $this->get(route('lapor.create'));

        $response->assertStatus(200);
        $response->assertSee('Lapor Kondisi Sumber Air');
        $response->assertSee('Kirim Laporan');
    }

    public function test_sumur_konfirmasi_redirects_with_status_flash(): void
    {
        $response = $this->from(route('sumur.show', 1))
            ->post(route('sumur.konfirmasi', 1));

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
