<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\FuelLog;
use App\Models\ServiceLog;
use Illuminate\Http\Request;

class FuelServiceController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with(['fuelLogs', 'serviceLogs'])->get();
        return view('monitoring.index', compact('vehicles'));
    }

    public function storeFuel(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required',
            'amount' => 'required|numeric',
            'cost' => 'required|numeric',
            'date' => 'required|date',
            'mileage' => 'required'
        ]);

        FuelLog::create($request->all());
        return redirect()->back()->with('success', 'Data BBM berhasil dicatat.');
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required',
            'cost' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'required'
        ]);

        ServiceLog::create($request->all());
        return redirect()->back()->with('success', 'Data Servis berhasil dicatat.');
    }
}