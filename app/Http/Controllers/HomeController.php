<?php

namespace App\Http\Controllers;

use App\Models\WaterSource;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    /**
     * Display the water source directory home page.
     */
    public function index(Request $request): View
    {
        $selectedDesa = trim((string) $request->query('desa', ''));
        $rawStatus = strtolower(trim((string) $request->query('status', 'all')));
        $allowedStatuses = array_merge(['all'], WaterSource::STATUSES);
        $activeStatus = in_array($rawStatus, $allowedStatuses, true) ? $rawStatus : 'all';
        $activeSort = $request->query('sort') === 'nearest' ? 'nearest' : 'default';

        $summary = [
            'aktif' => 0,
            'keruh' => 0,
            'mengering' => 0,
        ];
        $locations = collect();
        $sources = collect();
        $mapPins = [];
        $activeLocationLabel = 'Desa Ampekale, Maros';

        if (Schema::hasTable('water_sources')) {
            $locations = WaterSource::query()
                ->select('desa', 'kabupaten')
                ->distinct()
                ->orderBy('desa')
                ->get();

            if ($selectedDesa === '' && $locations->count() === 1) {
                $only = $locations->first();
                $activeLocationLabel = "{$only->desa}, {$only->kabupaten}";
            } elseif ($selectedDesa !== '') {
                $matched = $locations->firstWhere('desa', $selectedDesa);
                $activeLocationLabel = $matched
                    ? "{$matched->desa}, {$matched->kabupaten}"
                    : $selectedDesa;
            } elseif ($locations->isNotEmpty()) {
                $activeLocationLabel = 'Semua Desa';
            }

            $baseQuery = WaterSource::query();
            if ($selectedDesa !== '') {
                $baseQuery->where('desa', $selectedDesa);
            }

            $villageSources = $baseQuery->get();

            // Group 6 statuses into 3 wireframe summary buckets before filtering.
            $summary = [
                'aktif' => $villageSources->whereIn('status', ['aktif', 'jernih'])->count(),
                'keruh' => $villageSources->whereIn('status', ['keruh', 'menipis'])->count(),
                'mengering' => $villageSources->whereIn('status', ['mengering', 'habis'])->count(),
            ];

            $filteredQuery = WaterSource::query();
            if ($selectedDesa !== '') {
                $filteredQuery->where('desa', $selectedDesa);
            }

            if ($activeStatus !== 'all') {
                $statusGroup = match ($activeStatus) {
                    'aktif' => ['aktif', 'jernih'],
                    'keruh' => ['keruh', 'menipis'],
                    'mengering' => ['mengering', 'habis'],
                    default => [$activeStatus],
                };
                $filteredQuery->whereIn('status', $statusGroup);
            }

            if ($activeSort === 'nearest') {
                $filteredQuery->orderBy('distance_m');
            } else {
                $filteredQuery->orderBy('id');
            }

            $sources = $filteredQuery->get()->map(function (WaterSource $source): array {
                $bucket = match ($source->status) {
                    'aktif', 'jernih' => 'aktif',
                    'keruh', 'menipis' => 'keruh',
                    default => 'mengering',
                };

                $distanceText = $source->distance_m >= 1000
                    ? '± ' . number_format($source->distance_m / 1000, 1, ',', '.') . ' km'
                    : '± ' . $source->distance_m . ' m';

                $updatedAt = $source->status_updated_at;

                return [
                    'id' => $source->id,
                    'name' => $source->name,
                    'type' => $source->type,
                    'dusun' => $source->dusun,
                    'desa' => $source->desa,
                    'kabupaten' => $source->kabupaten,
                    'distance_m' => $source->distance_m,
                    'distance_text' => $distanceText,
                    'status' => $source->status,
                    'status_label' => ucfirst($source->status),
                    'bucket' => $bucket,
                    'is_stale' => $updatedAt ? $updatedAt->lt(now()->subHours(24)) : true,
                    'relative_time' => $updatedAt ? $updatedAt->locale('id')->diffForHumans() : null,
                    'latitude' => $source->latitude,
                    'longitude' => $source->longitude,
                ];
            });

            $mapPins = $sources
                ->filter(fn (array $item): bool => $item['latitude'] !== null && $item['longitude'] !== null)
                ->map(fn (array $item): array => [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'dusun' => $item['dusun'],
                    'distance_text' => $item['distance_text'],
                    'status_label' => $item['status_label'],
                    'bucket' => $item['bucket'],
                    'latitude' => $item['latitude'],
                    'longitude' => $item['longitude'],
                    'detail_url' => route('sumur.show', $item['id']),
                ])
                ->values()
                ->all();
        }

        return view('home', [
            'sources' => $sources,
            'summary' => $summary,
            'locations' => $locations,
            'selectedDesa' => $selectedDesa,
            'activeLocationLabel' => $activeLocationLabel,
            'activeStatus' => $activeStatus,
            'activeSort' => $activeSort,
            'mapPins' => $mapPins,
        ]);
    }
}
