@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Ajouter une nouvelle salle</h1>
            <a href="{{ route('rooms.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg max-w-2xl mx-auto">
            <div class="p-6 bg-white border-b border-gray-200">
                <form method="POST" action="{{ route('rooms.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nom de la salle</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Salle de Conférence A" required>
                        </div>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="capacity" class="block text-sm font-medium text-gray-700">Capacité (personnes)</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input type="number" name="capacity" id="capacity" value="{{ old('capacity') }}" min="1" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="10" required>
                        </div>
                        @error('capacity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="photo_url" class="block text-sm font-medium text-gray-700">URL de la photo</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input type="url" name="photo_url" id="photo_url" value="{{ old('photo_url') }}" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="https://example.com/photo.jpg">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Laissez vide pour utiliser une image par défaut.</p>
                        @error('photo_url')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <div class="mt-1">
                            <textarea id="description" name="description" rows="3" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Une salle spacieuse avec lumière naturelle...">{{ old('description') }}</textarea>
                        </div>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Équipements disponibles</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border border-gray-200 rounded-md p-4 bg-gray-50 max-h-60 overflow-y-auto">
                            @forelse($equipments as $eq)
                                <div class="relative flex items-start">
                                    <div class="flex items-center h-5">
                                        <input id="equipment-{{ $eq->id }}" name="equipments[]" value="{{ $eq->id }}" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="equipment-{{ $eq->id }}" class="font-medium text-gray-700">{{ $eq->name }}</label>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 col-span-2">Aucun équipement disponible.</p>
                            @endforelse
                        </div>
                        @error('equipments')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end pt-4 border-t border-gray-200">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
                            Créer la salle
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
