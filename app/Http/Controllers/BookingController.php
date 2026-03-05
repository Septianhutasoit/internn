<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Services\LogService;
use App\Services\BookingService;
use App\Exports\BookingExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(): View
    {
        // 1. Ambil data booking dengan relasi
        $bookings = Booking::with(['vehicle', 'driver', 'user'])
            ->latest()
            ->paginate(10);


        // 2. HITUNG STATISTIK (WAJIB ADA agar tidak error di View)
        $pendingCount = $bookings->where('status', 'pending')->count();
        $approvedCount = $bookings->where('status', 'approved')->count();
        $rejectedCount = $bookings->where('status', 'rejected')->count();

        // Hitung pesanan milik user yang sedang login
        $myBookingsCount = Booking::where('user_id', auth()->id())->count();

        // 3. Kirim semua variabel ke view menggunakan compact
        return view('bookings.index', compact(
            'bookings',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    public function create(): View
    {
        // Hanya ambil kendaraan yang statusnya 'available'
        $vehicles = Vehicle::where('status', 'available')->get();
        $drivers = Driver::all();

        return view('bookings.create', compact('vehicles', 'drivers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'pending',
            'current_approval_level' => 1,
        ]);

        LogService::log("Create Booking", "Booking #{$booking->id} created by " . auth()->user()->name);

        return redirect()->route('bookings.index')->with('success', 'Pemesanan berhasil diajukan.');
    }

    public function approve($id): RedirectResponse
    {
        try {
            $this->bookingService->approveBooking($id);
            return redirect()->back()->with('success', 'Booking berhasil disetujui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reject($id): RedirectResponse
    {
        $this->bookingService->rejectBooking($id);
        return redirect()->back()->with('warning', 'Booking telah ditolak.');
    }

    public function export()
    {
        return Excel::download(new BookingExport, 'laporan-booking-' . date('Y-m-d') . '.xlsx');
    }

    public function show($id)
    {
        return redirect()->route('bookings.index');
    }
}
