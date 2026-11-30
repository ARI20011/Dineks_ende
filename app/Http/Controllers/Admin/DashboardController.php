<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $connection = DB::connection('dinkes_ende');
        $tables = [
            'users' => 'Pengguna',
            'faskes' => 'Fasilitas kesehatan',
            'program' => 'Program kesehatan',
            'berita' => 'Berita',
            'dokumen' => 'Dokumen',
            'pengaduan' => 'Pengaduan',
            'permohonan_sip' => 'Permohonan SIP/SIK',
        ];

        $counts = [];

        foreach ($tables as $table => $label) {
            $counts[] = [
                'label' => $label,
                'count' => $connection->table($table)->count(),
            ];
        }

        return view('admin.dashboard', [
            'counts' => $counts,
            'resources' => config('admin.resources'),
        ]);
    }
}
