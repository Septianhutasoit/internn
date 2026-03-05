<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\FuelLog;
use App\Models\ServiceLog;
use App\Models\AppLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $isAdmin = in_array($user->role, ['admin', 'approver']);

        // 1. STATISTIK UTAMA
        $totalVehicles = Vehicle::count();

        if ($isAdmin) {
            $pendingBookings = Booking::where('status', 'pending')->count();
            $activeBookings = Booking::where('status', 'approved')->count();
            $totalFuelCost = FuelLog::sum('cost') ?? 0;
            $totalServiceCost = ServiceLog::sum('cost') ?? 0;
        } else {
            $pendingBookings = Booking::where('user_id', $user->id)->where('status', 'pending')->count();
            $activeBookings = Booking::where('user_id', $user->id)->where('status', 'approved')->count();

            // Untuk User, kita tampilkan total bbm dari kendaraan yang pernah mereka pesan
            $totalFuelCost = FuelLog::whereHas('vehicle.bookings', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->sum('cost') ?? 0;

            $totalServiceCost = 0;
        }

        // 2. DATA GRAFIK: BOOKING 6 BULAN TERAKHIR
        $months = [];
        $bookingCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');

            $query = Booking::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year);

            if (!$isAdmin) {
                $query->where('user_id', $user->id);
            }
            $bookingCounts[] = $query->count();
        }

        // 3. DATA GRAFIK: TOP 5 KENDARAAN (BBM)
        $topVehicles = Vehicle::withSum('fuelLogs', 'amount')
            ->orderByDesc('fuel_logs_sum_amount')
            ->take(5)
            ->get();

        $vehicleNames = $topVehicles->pluck('name')->toArray();
        $fuelUsage = $topVehicles->pluck('fuel_logs_sum_amount')->map(fn($val) => $val ?? 0)->toArray();

        // Fallback data jika kosong agar Chart tidak error
        if (empty($vehicleNames)) {
            $vehicleNames = ['No Data'];
            $fuelUsage = [0];
        }

        // 4. LOGIKA AKTIVITAS TERBARU (DIUBAH JADI DINAMIS)
        $recentLogs = AppLog::with('user')->latest();
        if (!$isAdmin) {
            $recentLogs->where('user_id', $user->id);
        }

        $recentActivities = $recentLogs->take(5)->get()->map(function ($log) {
            // Pemetaan Ikon & Warna berdasarkan isi log
            $icon = 'info-circle';
            $color = 'blue';

            if (str_contains($log->action, 'Booking')) {
                $icon = 'calendar-check';
                $color = 'orange';
            } elseif (str_contains($log->action, 'Vehicle')) {
                $icon = 'truck-monster';
                $color = 'indigo';
            } elseif (str_contains($log->action, 'Approved')) {
                $icon = 'check-circle';
                $color = 'green';
            }

            return (object) [
                'icon' => $icon,
                'color' => $color,
                'title' => $log->action . ': ' . $log->details,
                'time' => $log->created_at->diffForHumans()
            ];
        });

        // 5. DATA TREND
        $lastMonthBookings = Booking::whereMonth('created_at', now()->subMonth()->month);
        if (!$isAdmin) $lastMonthBookings->where('user_id', $user->id);
        $lastMonthCount = $lastMonthBookings->count();

        $currentMonthCount = end($bookingCounts);
        $bookingTrend = $lastMonthCount > 0
            ? round((($currentMonthCount - $lastMonthCount) / $lastMonthCount) * 100, 1)
            : 0;

        return view('dashboard', compact(
            'totalVehicles',
            'pendingBookings',
            'activeBookings',
            'totalFuelCost',
            'totalServiceCost',
            'months',
            'bookingCounts',
            'vehicleNames',
            'fuelUsage',
            'recentActivities',
            'bookingTrend'
        ));
    }
}
