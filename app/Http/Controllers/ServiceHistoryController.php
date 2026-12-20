<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use App\Models\ServiceHistory;
use Illuminate\Http\Request;

class ServiceHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceHistory::query();

        if (! $request->user()->isAdmin()) {
            $query->whereHas('motorcycle', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            });
        }

        $serviceHistories = $query
            ->with('motorcycle.user')
            ->latest('service_date')
            ->latest('id')
            ->paginate(15);

        return view('service-histories.index', compact('serviceHistories'));
    }

    public function create(Request $request, string $motorcycle)
    {
        $motorcycle = $this->findMotorcycle($request, $motorcycle);

        return view('service-histories.create', compact('motorcycle'));
    }

    public function store(Request $request, string $motorcycle)
    {
        $motorcycle = $this->findMotorcycle($request, $motorcycle);
        $validated = $this->validateServiceHistory($request);

        $motorcycle->serviceHistories()->create($validated);

        return redirect()->route('service-histories.index')->with('success', 'Riwayat servis berhasil ditambahkan.');
    }

    public function edit(Request $request, string $motorcycle, string $serviceHistory)
    {
        $motorcycle = $this->findMotorcycle($request, $motorcycle);
        $serviceHistory = $motorcycle->serviceHistories()->findOrFail($serviceHistory);

        return view('service-histories.edit', compact('motorcycle', 'serviceHistory'));
    }

    public function update(Request $request, string $motorcycle, string $serviceHistory)
    {
        $motorcycle = $this->findMotorcycle($request, $motorcycle);
        $serviceHistory = $motorcycle->serviceHistories()->findOrFail($serviceHistory);
        $validated = $this->validateServiceHistory($request);

        $serviceHistory->update($validated);

        return redirect()->route('service-histories.index')->with('success', 'Riwayat servis berhasil diperbarui.');
    }

    public function destroy(Request $request, string $motorcycle, string $serviceHistory)
    {
        $motorcycle = $this->findMotorcycle($request, $motorcycle);
        $motorcycle->serviceHistories()->findOrFail($serviceHistory)->delete();

        return redirect()->route('service-histories.index')->with('success', 'Riwayat servis berhasil dihapus.');
    }

    private function findMotorcycle(Request $request, string $motorcycle): Motorcycle
    {
        if ($request->user()->isAdmin()) {
            return Motorcycle::findOrFail($motorcycle);
        }

        return $request->user()->motorcycles()->findOrFail($motorcycle);
    }

    private function validateServiceHistory(Request $request): array
    {
        return $request->validate([
            'service_date' => ['required', 'date', 'before_or_equal:today'],
            'km' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'service_type' => ['required', 'string', 'max:255'],
            'replaced_parts' => ['nullable', 'string'],
            'cost' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ]);
    }
}
