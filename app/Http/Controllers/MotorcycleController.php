<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MotorcycleController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->isAdmin()
            ? Motorcycle::query()->with('user')
            : $request->user()->motorcycles();

        $motorcycles = $query
            ->withCount('serviceHistories')
            ->latest()
            ->get();

        return view('motorcycles.index', compact('motorcycles'));
    }

    public function create(Request $request)
    {
        $users = $request->user()->isAdmin()
            ? User::query()->where('role', 'user')->orderBy('name')->get()
            : collect();

        return view('motorcycles.create', compact('users'));
    }

    public function store(Request $request)
    {
        $maxYear = now()->year + 1;

        $validated = $request->validate(array_merge([
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . $maxYear],
            'license_plate' => ['nullable', 'string', 'max:255'],
            'current_km' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ], $request->user()->isAdmin() ? [
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', 'user')],
        ] : []));

        $ownerId = $request->user()->isAdmin()
            ? $validated['user_id']
            : $request->user()->id;
        unset($validated['user_id']);

        User::findOrFail($ownerId)->motorcycles()->create($validated);

        return redirect()->route('motorcycles.index')->with('success', 'Data motor berhasil ditambahkan.');
    }

    public function edit(Request $request, string $motorcycle)
    {
        $motorcycle = $this->findMotorcycle($request, $motorcycle);
        $users = $request->user()->isAdmin()
            ? User::query()->where('role', 'user')->orderBy('name')->get()
            : collect();

        return view('motorcycles.edit', compact('motorcycle', 'users'));
    }

    public function update(Request $request, string $motorcycle)
    {
        $motorcycle = $this->findMotorcycle($request, $motorcycle);
        $maxYear = now()->year + 1;

        $validated = $request->validate(array_merge([
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . $maxYear],
            'license_plate' => ['nullable', 'string', 'max:255'],
            'current_km' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ], $request->user()->isAdmin() ? [
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', 'user')],
        ] : []));

        $motorcycle->update($validated);

        return redirect()->route('motorcycles.index')->with('success', 'Data motor berhasil diperbarui.');
    }

    public function destroy(Request $request, string $motorcycle)
    {
        $motorcycle = $this->findMotorcycle($request, $motorcycle);
        $motorcycle->delete();

        return redirect()->route('motorcycles.index')->with('success', 'Data motor berhasil dihapus.');
    }

    private function findMotorcycle(Request $request, string $motorcycle): Motorcycle
    {
        if ($request->user()->isAdmin()) {
            return Motorcycle::findOrFail($motorcycle);
        }

        return $request->user()->motorcycles()->findOrFail($motorcycle);
    }
}
