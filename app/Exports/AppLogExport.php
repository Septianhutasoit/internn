<?php

namespace App\Exports;

use App\Models\AppLog;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AppLogExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Ambil log beserta data user-nya
        return AppLog::with('user')->latest()->get();
    }

    public function headings(): array
    {
        return ["Waktu", "User", "Role", "Aktivitas", "Detail", "IP Address"];
    }

    public function map($log): array
    {
        return [
            $log->created_at->format('d M Y H:i:s'),
            $log->user->name ?? 'System',
            $log->user->role ?? 'System',
            $log->action, // Sesuaikan jika kolom Anda bernama 'activity'
            $log->details,
            $log->ip_address,
        ];
    }
}
