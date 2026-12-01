<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MotorcycleController extends Controller
{
    public function index(Request $request)
    {
        $motorcycles = $request->user()
            ->motorcycles()
            ->withCount('serviceHistories')
            ->latest()
            ->get();

        return view('motorcycles.index', compact('motorcycles'));
    }

    public function create()
    {
        return view('motorcycles.create');
    }

    public function store(Request $request)
    {
        $maxYear = now()->year + 1;

        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . $maxYear],
            'license_plate' => ['nullable', 'string', 'max:255'],
            'current_km' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ]);

        $request->user()->motorcycles()->create($validated);

        return redirect()->route('motorcycles.index')->with('success', 'Data motor berhasil ditambahkan.');
    }

    public function edit(Request $request, string $motorcycle)
    {
        $motorcycle = $request->user()->motorcycles()->findOrFail($motorcycle);

        return view('motorcycles.edit', compact('motorcycle'));
    }

    public function update(Request $request, string $motorcycle)
    {
        $motorcycle = $request->user()->motorcycles()->findOrFail($motorcycle);
        $maxYear = now()->year + 1;

        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . $maxYear],
            'license_plate' => ['nullable', 'string', 'max:255'],
            'current_km' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ]);

        $motorcycle->update($validated);

        return redirect()->route('motorcycles.index')->with('success', 'Data motor berhasil diperbarui.');
    }

    public function destroy(Request $request, string $motorcycle)
    {
        $motorcycle = $request->user()->motorcycles()->findOrFail($motorcycle);
        $motorcycle->delete();

        return redirect()->route('motorcycles.index')->with('success', 'Data motor berhasil dihapus.');
    }
}
