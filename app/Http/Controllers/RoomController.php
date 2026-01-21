<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Room::class, 'room');
    }

    public function index(): View
    {
        $rooms = Room::with('equipments')->latest()->paginate(12);
        return view('rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        $equipments = Equipment::orderBy('name')->get();
        return view('rooms.create', compact('equipments'));
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $room = Room::create($request->only(['name', 'capacity', 'photo_url', 'description']));
        $room->equipments()->sync($request->input('equipments', []));
        return redirect()->route('rooms.index');
    }

    public function show(Room $room): View
    {
        $room->load('equipments');
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room): View
    {
        $room->load('equipments');
        $equipments = Equipment::orderBy('name')->get();
        return view('rooms.edit', compact('room', 'equipments'));
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->only(['name', 'capacity', 'photo_url', 'description']));
        $room->equipments()->sync($request->input('equipments', []));
        return redirect()->route('rooms.index');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();
        return redirect()->route('rooms.index');
    }
}
