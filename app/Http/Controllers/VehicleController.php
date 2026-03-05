<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
// PERBAIKAN 1: Namespace Storage harus Support\Facades dan S-nya Kapital
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::all();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('vehicles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'plate_number' => 'required|string|unique:vehicles,plate_number',
            'type' => 'required|in:owned,rented',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // PERBAIKAN 2: Siapkan array data agar gambar bisa masuk ke database
        $data = $request->only(['name', 'plate_number', 'type']);
        $data['status'] = 'available';

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('vehicles', 'public');
            $data['image'] = $imagePath; // Masukkan path gambar ke array data
        }

        // PERBAIKAN 3: Gunakan variabel $data agar kolom 'image' ikut tersimpan
        $vehicle = Vehicle::create($data);

        LogService::log("Tambah Kendaraan", "Menambahkan kendaraan baru: " . $vehicle->name);

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil ditambahkan!');
    }

    public function edit($id): View
    {
        $vehicle = Vehicle::findOrFail($id);
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $vehicle = Vehicle::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'plate_number' => 'required|string|unique:vehicles,plate_number,' . $id,
            'type' => 'required|in:owned,rented',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'plate_number', 'type']);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($vehicle->image) {
                Storage::disk('public')->delete($vehicle->image);
            }
            $data['image'] = $request->file('image')->store('vehicles', 'public');
        }

        $vehicle->update($data);

        LogService::log("Update Kendaraan", "Mengubah data kendaraan: " . $vehicle->name);

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil diperbarui!');
    }

    public function destroy($id): RedirectResponse
    {
        $vehicle = Vehicle::findOrFail($id);

        if ($vehicle->image) {
            Storage::disk('public')->delete($vehicle->image);
        }

        $vehicle->delete();

        LogService::log("Hapus Kendaraan", "Menghapus kendaraan: " . $vehicle->name);

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil dihapus!');
    }
}
