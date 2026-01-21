@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Modifier la réservation</h1>
            <a href="{{ route('reservations.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg max-w-2xl mx-auto">
            <div class="p-6 bg-white border-b border-gray-200">
                <form method="POST" action="{{ route('reservations.update', $reservation) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="user_id" class="block text-sm font-medium text-gray-700">Membre</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <select name="user_id" id="user_id" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                                <option value="">Sélectionnez un membre</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}" @selected(old('user_id', $reservation->user_id) == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        @error('user_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="room_id" class="block text-sm font-medium text-gray-700">Salle</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <select name="room_id" id="room_id" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                                <option value="">Sélectionnez une salle</option>
                                @foreach($rooms as $r)
                                    <option value="{{ $r->id }}" @selected(old('room_id', $reservation->room_id) == $r->id)>{{ $r->name }} (Capacité: {{ $r->capacity }})</option>
                                @endforeach
                            </select>
                        </div>
                        @error('room_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="starts_at" class="block text-sm font-medium text-gray-700">Date et heure de début</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input type="datetime-local" name="starts_at" id="starts_at" value="{{ old('starts_at', \Carbon\Carbon::parse($reservation->starts_at)->format('Y-m-d\\TH:i')) }}" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                            </div>
                            @error('starts_at')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="ends_at" class="block text-sm font-medium text-gray-700">Date et heure de fin</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input type="datetime-local" name="ends_at" id="ends_at" value="{{ old('ends_at', \Carbon\Carbon::parse($reservation->ends_at)->format('Y-m-d\\TH:i')) }}" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                            </div>
                            @error('ends_at')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notes (optionnel)</label>
                        <div class="mt-1">
                            <textarea id="notes" name="notes" rows="3" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Détails supplémentaires...">{{ old('notes', $reservation->notes) }}</textarea>
                        </div>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end pt-4 border-t border-gray-200">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
                            Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
