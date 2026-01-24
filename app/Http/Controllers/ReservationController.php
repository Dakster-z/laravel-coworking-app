<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Reservation::class, 'reservation');
    }

    public function index(Request $request): View
    {
        $query = Reservation::with(['user', 'room'])->latest();

        if (!$request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        $reservations = $query->paginate(12);
        return view('reservations.index', compact('reservations'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        $rooms = Room::orderBy('name')->get();
        return view('reservations.create', compact('users', 'rooms'));
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        // Debugging test failure
        if (app()->environment('testing')) {
             // logger('User Role: ' . $request->user()->role);
        }

        $data = $request->validated();
        if (!$request->user()->isAdmin()) {
            $data['user_id'] = $request->user()->id;
        }
        Reservation::create($data);
        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    public function show(Reservation $reservation): View
    {
        $reservation->load(['user', 'room']);
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation): View
    {
        $reservation->load(['user', 'room']);
        $users = User::orderBy('name')->get();
        $rooms = Room::orderBy('name')->get();
        return view('reservations.edit', compact('reservation', 'users', 'rooms'));
    }

    public function update(UpdateReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        $reservation->update($request->validated());
        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();
        return redirect()->route('reservations.index');
    }
}
