<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceSchedule;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Semua motor milik user yang login
        $motorcycles = auth()->user()->motorcycles()->get();

        // Motor yang ditampilkan: pilihan dari ?motor=ID, kalau tidak ada pakai yang pertama
        $motorcycle = $motorcycles->firstWhere('id', $request->query('motor')) ?? $motorcycles->first();

        $schedules = collect();
        $latestServices = collect();
        $nextSchedule = null;
        $overallLevel = null;

        if ($motorcycle) {
            $schedules = MaintenanceSchedule::sortByUrgency(
                $motorcycle->maintenanceSchedules()->with('motorcycle')->get()
            );

            $nextSchedule = $schedules->first();

            if ($schedules->isNotEmpty()) {
                $overallLevel = $schedules->max(fn ($s) => $s->statusLevel());
            }

            $latestServices = $motorcycle->serviceHistories()
                ->latest('service_date')
                ->take(5)
                ->get();
        }

        return view('dashboard', compact(
            'motorcycles', 'motorcycle', 'schedules', 'nextSchedule', 'overallLevel', 'latestServices'
        ));
    }
}