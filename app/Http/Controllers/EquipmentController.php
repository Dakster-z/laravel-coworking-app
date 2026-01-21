<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Equipment::class, 'equipment');
    }

    public function index(): View
    {
        $equipments = Equipment::latest()->paginate(12);
        return view('equipments.index', compact('equipments'));
    }

    public function create(): View
    {
        return view('equipments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:equipments'],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);

        Equipment::create($request->only('name', 'icon'));

        return redirect()->route('equipments.index')->with('success', 'Equipment created successfully.');
    }

    public function show(Equipment $equipment): View
    {
        return view('equipments.show', compact('equipment'));
    }

    public function edit(Equipment $equipment): View
    {
        return view('equipments.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:equipments,name,' . $equipment->id],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);

        $equipment->update($request->only('name', 'icon'));

        return redirect()->route('equipments.index')->with('success', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $equipment->delete();
        return redirect()->route('equipments.index')->with('success', 'Equipment deleted successfully.');
    }
}
