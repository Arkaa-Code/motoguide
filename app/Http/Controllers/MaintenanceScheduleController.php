<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceSchedule;
use App\Models\Motorcycle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaintenanceScheduleController extends Controller
{
    public function index()
    {
        $query = MaintenanceSchedule::with('motorcycle.user');

        if (! auth()->user()->isAdmin()) {
            $query->whereHas('motorcycle', fn ($q) => $q->where('user_id', auth()->id()));
        }

        $schedules = $query->get();

        $schedules = MaintenanceSchedule::sortByUrgency($schedules);

        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $motorcycles = auth()->user()->isAdmin()
            ? Motorcycle::with('user')->get()
            : auth()->user()->motorcycles()->get();

        return view('schedules.create', compact('motorcycles'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        MaintenanceSchedule::create($data);

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal perawatan berhasil ditambahkan.');
    }

    public function edit(MaintenanceSchedule $schedule)
    {
        $this->authorizeSchedule($schedule);

        $motorcycles = auth()->user()->isAdmin()
            ? Motorcycle::with('user')->get()
            : auth()->user()->motorcycles()->get();

        return view('schedules.edit', compact('schedule', 'motorcycles'));
    }

    public function update(Request $request, MaintenanceSchedule $schedule)
    {
        $this->authorizeSchedule($schedule);

        $schedule->update($this->validateData($request));

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal perawatan berhasil diperbarui.');
    }

    public function destroy(MaintenanceSchedule $schedule)
    {
        $this->authorizeSchedule($schedule);

        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal perawatan berhasil dihapus.');
    }

    // Tombol "Sudah diservis": reset hitungan dari kilometer dan tanggal hari ini
    public function markServiced(Request $request, MaintenanceSchedule $schedule)
    {
        $this->authorizeSchedule($schedule);

        $motorcycle = $schedule->motorcycle;
        $validated = $request->validate([
            'km' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ]);
        $servicedAt = now()->toDateString();
        $serviceKm = (int) $validated['km'];

        $motorcycle->update([
            'current_km' => $serviceKm,
        ]);

        $motorcycle->maintenanceSchedules()->update([
            'last_service_km' => $serviceKm,
            'last_service_date' => $servicedAt,
        ]);

        $motorcycle->serviceHistories()->create([
            'service_date' => $servicedAt,
            'km' => $serviceKm,
            'service_type' => $schedule->item_name,
            'replaced_parts' => null,
            'cost' => 0,
        ]);

        return back()->with('success', 'Semua jadwal motor diperbarui dan riwayat servis ditambahkan.');
    }

    // ---------- Fungsi bantu ----------

    // Pastikan jadwal ini milik motor user yang login
    private function authorizeSchedule(MaintenanceSchedule $schedule): void
    {
        if (auth()->user()->isAdmin()) {
            return;
        }

        abort_if(
            (int) $schedule->motorcycle->user_id !== (int) auth()->id(),
            403,
            'Kamu tidak boleh mengakses jadwal ini.'
        );
    }

    private function validateData(Request $request): array
    {
        $motorcycleRule = auth()->user()->isAdmin()
            ? Rule::exists('motorcycles', 'id')
            : Rule::exists('motorcycles', 'id')->where('user_id', auth()->id());

        return $request->validate([
            'motorcycle_id' => [
                'required',
                $motorcycleRule,
            ],
            'item_name' => ['required', 'string', 'max:100'],
            'interval_km' => ['nullable', 'integer', 'min:1', 'required_without:interval_months'],
            'interval_months' => ['nullable', 'integer', 'min:1', 'max:120', 'required_without:interval_km'],
            'last_service_km' => ['required', 'integer', 'min:0'],
            'last_service_date' => ['nullable', 'date', 'before_or_equal:today', 'required_with:interval_months'],
        ], [
            'motorcycle_id.required' => 'Pilih motor terlebih dahulu.',
            'motorcycle_id.exists' => 'Motor tidak valid.',
            'item_name.required' => 'Nama perawatan wajib diisi.',
            'interval_km.required_without' => 'Isi interval kilometer atau interval bulan (minimal salah satu).',
            'interval_months.required_without' => 'Isi interval kilometer atau interval bulan (minimal salah satu).',
            'interval_km.integer' => 'Interval kilometer harus berupa angka bulat.',
            'interval_months.integer' => 'Interval bulan harus berupa angka bulat.',
            'last_service_km.required' => 'Kilometer servis terakhir wajib diisi.',
            'last_service_km.integer' => 'Kilometer servis terakhir harus berupa angka bulat.',
            'last_service_date.required_with' => 'Tanggal servis terakhir wajib diisi jika memakai interval bulan.',
            'last_service_date.before_or_equal' => 'Tanggal servis terakhir tidak boleh di masa depan.',
        ]);
    }
}