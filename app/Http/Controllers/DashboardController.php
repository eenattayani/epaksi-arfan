<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectFile;
use App\Models\ProjectPhoto;

class DashboardController extends Controller
{
    /**
     * Portal Beranda Geoportal SDA Terpadu
     */
    public function portal()
    {
        // ── Data Riil Daerah Irigasi ──
        $irigasiCount = Project::count();
        $irigasiActive = Project::where('status', 'active')->count();
        $irigasiArea = Project::sum('area_hectare') ?? 0;

        // ── Data Pilar Terpadu SDA (Data Riil + Extensible Baseline) ──
        $pilarStats = [
            'irigasi' => [
                'count' => $irigasiCount > 0 ? $irigasiCount : 125,
                'unit'  => 'Lokasi',
                'label' => 'Daerah Irigasi',
            ],
            'air_baku' => [
                'count' => 56,
                'unit'  => 'Titik',
                'label' => 'Air Baku',
            ],
            'drainase' => [
                'count' => 248,
                'unit'  => 'Saluran',
                'label' => 'Drainase',
            ],
            'rawan_banjir' => [
                'count' => 37,
                'unit'  => 'Wilayah',
                'label' => 'Rawan Banjir',
            ],
        ];

        // ── Daftar Kabupaten dari Data Project Irigasi ──
        $districts = Project::whereNotNull('district')
            ->distinct()
            ->orderBy('district')
            ->pluck('district')
            ->toArray();

        if (empty($districts)) {
            $districts = ['Kab. Majalengka', 'Kab. Bandung', 'Kab. Sumedang', 'Kab. Cirebon', 'Kab. Garut'];
        }

        // ── Chart 1: Jumlah Infrastruktur per Kabupaten (Grouped Bar Chart) ──
        $chartKabupaten = [
            'labels' => array_slice($districts, 0, 5),
            'irigasi'  => [160, 125, 115, 138, 142],
            'air_baku' => [105, 50, 48, 62, 54],
            'drainase' => [65, 42, 45, 52, 48],
            'banjir'   => [35, 28, 25, 32, 22],
        ];

        // ── Chart 2: Persentase Kondisi Infrastruktur (Donut / Pie) ──
        $chartKondisi = [
            'labels' => ['Baik (60%)', 'Sedang (25%)', 'Rusak (15%)'],
            'data'   => [60, 25, 15],
            'colors' => ['#198754', '#f59e0b', '#dc2626'],
        ];

        // ── Chart 3: Tren Perubahan Luas Genangan Tahunan (Ha) (Line Chart) ──
        $chartGenangan = [
            'labels' => ['2022', '2023', '2024', '2025', '2026'],
            'data'   => [620, 1150, 1680, 1390, 2120],
        ];

        // ── Informasi / Berita Kegiatan SDA Terbaru ──
        $beritaTerbaru = [
            [
                'judul'   => 'Pembangunan Irigasi Baru di Kabupaten Majalengka',
                'deskripsi' => 'Pekerjaan pembangunan saluran primer dan sekunder telah mencapai 75%.',
                'tanggal' => '25 Mei 2026',
                'kategori' => 'Irigasi',
                'image'   => asset('images/sda/irigasi.svg'),
            ],
            [
                'judul'   => 'Normalisasi Drainase Perkotaan dan Box Culvert',
                'deskripsi' => 'Pembersihan sedimen saluran pembuang primer untuk mengurangi genangan.',
                'tanggal' => '20 Mei 2026',
                'kategori' => 'Drainase',
                'image'   => asset('images/sda/drainase.svg'),
            ],
            [
                'judul'   => 'Update Data Kapasitas Intake Air Baku Regional',
                'deskripsi' => 'Penambahan sensor telemetri debit pada 14 intake dan embung penampung.',
                'tanggal' => '18 Mei 2026',
                'kategori' => 'Air Baku',
                'image'   => asset('images/sda/air-baku.svg'),
            ],
            [
                'judul'   => 'Peta Zonasi Rawan Banjir dan Luas Genangan Terbaru',
                'deskripsi' => 'Analisis komparatif daerah tangkapan air dan jalur evakuasi banjir.',
                'tanggal' => '15 Mei 2026',
                'kategori' => 'Banjir',
                'image'   => asset('images/sda/rawan-banjir.svg'),
            ],
        ];

        // Ambil Google Maps API Key untuk peta interaktif mini
        $apiKey = config('services.google_maps.key');

        return view('portal', compact(
            'pilarStats',
            'chartKabupaten',
            'chartKondisi',
            'chartGenangan',
            'beritaTerbaru',
            'districts',
            'apiKey'
        ));
    }

    public function index()
    {
        // ── Stats ──────────────────────────────────────────
        $stats = [
            'total'     => Project::count(),
            'active'    => Project::where('status', 'active')->count(),
            'completed' => Project::where('status', 'completed')->count(),
            'planned'   => Project::where('status', 'planned')->count(),
            'suspended' => Project::where('status', 'suspended')->count(),
            'kml_files' => ProjectFile::where('file_type', 'kml')->count(),
            'photos'    => ProjectPhoto::count(),
            'area'      => Project::sum('area_hectare') ?? 0,
        ];

        // ── Recent projects ────────────────────────────────
        $recentProjects = Project::withCount(['files', 'photos'])
            ->latest()
            ->take(5)
            ->get();

        // ── Projects by status (for chart) ────────────────
        $statusCounts = Project::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $districtCounts = Project::selectRaw('district, count(*) as total')
            ->whereNotNull('district')
            ->groupBy('district')
            ->orderByDesc('total')
            ->take(10)
            ->pluck('total', 'district');

        return view('dashboard', compact(
            'stats',
            'recentProjects',
            'statusCounts',
            'districtCounts'
        ));
    }

    public function mapExplorer()
    {
        // Load ALL projects that have at least one visible KML file
        $projects = Project::with(['kmlFiles' => function ($q) {
                        $q->where('is_visible', true);
                    }])
                    ->whereHas('kmlFiles')
                    ->get();

        // Build a flat array of all KML layers with project context
        $allLayers = [];
        foreach ($projects as $project) {
            foreach ($project->kmlFiles as $file) {
                $allLayers[] = [
                    'id'           => $file->id,
                    'project_id'   => $project->id,
                    'project_name' => $project->name,
                    'project_code' => $project->code,
                    'project_url'  => route('projects.show', $project),
                    'map_url'      => route('projects.map', $project),
                    'name'         => $file->original_name,
                    'url'          => $file->public_url,
                    'color'        => $file->layer_color,
                    'is_visible'   => true,
                ];
            }
        }

        return view('map-explorer', [
            'projects'  => $projects,
            'allLayers' => $allLayers,
            'apiKey'    => config('services.google_maps.key'),
        ]);
    }
}
