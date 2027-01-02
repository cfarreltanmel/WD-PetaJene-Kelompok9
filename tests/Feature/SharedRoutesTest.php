<?php

namespace Tests\Feature;

use App\Models\WaterSource;
use Database\Seeders\WaterSourceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SharedRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(WaterSourceSeeder::class);
    }

    public function test_home_page_renders_wireframe_in_lite_mode_by_default(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('<html lang="id" data-mode="lite">', false);
        $response->assertSee("PETA JE'NE", false);
        $response->assertSee('Cek air sebelum berangkat');
        $response->assertSee('Mata Air A');
        $response->assertSee('Sumur D');
        $response->assertSee('Sumur B');
        $response->assertDontSee('id="home-map-section"', false);
        $response->assertDontSee('unpkg.com/leaflet', false);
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
        $normalHome->assertSee('id="home-map-section"', false);

        // When a source has coordinates in Normal Mode, Leaflet assets load.
        WaterSource::where('name', 'Mata Air A')->update([
            'latitude' => -4.961234,
            'longitude' => 119.551234,
        ]);

        $normalWithMap = $this->get(route('home'));
        $normalWithMap->assertStatus(200);
        $normalWithMap->assertSee('unpkg.com/leaflet', false);
        $normalWithMap->assertSee('id="peta-sumur"', false);

        $switchLite = $this->from(route('home'))
            ->post(route('mode.update'), ['mode' => 'lite']);

        $switchLite->assertRedirect(route('home'));
        $switchLite->assertSessionHas('app_mode', 'lite');
        $switchLite->assertCookie('app_mode', 'lite');

        $liteHome = $this->get(route('home'));
        $liteHome->assertStatus(200);
        $liteHome->assertDontSee('id="home-map-section"', false);
        $liteHome->assertDontSee('unpkg.com/leaflet', false);
    }

    public function test_home_filters_by_aktif_status_and_sorts_by_nearest(): void
    {
        $filtered = $this->get(route('home', ['status' => 'aktif']));
        $filtered->assertStatus(200);
        $filtered->assertSee('Mata Air A');
        $filtered->assertSee('Sumur D');
        $filtered->assertDontSee('Sumur B');
        $filtered->assertDontSee('Sungai C');

        $sorted = $this->get(route('home', ['sort' => 'nearest']));
        $sorted->assertStatus(200);
        $sorted->assertSeeInOrder(['Mata Air A', 'Sumur B', 'Sungai C', 'Sumur D', 'Belik E']);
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
        $response->assertSee('Konfirmasi Kondisi');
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

    public function test_lapor_store_redirects_to_detail_with_status_flash(): void
    {
        $source = \App\Models\WaterSource::firstOrFail();

        $response = $this->post(route('lapor.store'), [
            'water_source_id' => $source->id,
            'status'          => 'aktif',
        ]);

        $response->assertRedirectContains(route('sumur.show', $source->id));
        $response->assertSessionHas('status');
    }
}
