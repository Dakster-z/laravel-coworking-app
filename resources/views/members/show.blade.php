@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Détails du membre</h1>
            <a href="{{ route('members.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg max-w-3xl mx-auto">
            <div class="p-8">
                <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6">
                    <div class="flex-shrink-0">
                        <img class="h-24 w-24 rounded-full object-cover ring-4 ring-indigo-50" src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&color=7F9CF5&background=EBF4FF" alt="{{ $member->name }}">
                    </div>
                    <div class="flex-1 text-center sm:text-left">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $member->name }}</h2>
                        <p class="text-sm font-medium text-gray-500">{{ $member->email }}</p>
                        <div class="mt-4 flex flex-wrap justify-center sm:justify-start gap-2">
                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium {{ $member->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($member->role) }}
                            </span>
                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                Membre depuis {{ $member->created_at->format('M Y') }}
                            </span>
                        </div>
                    </div>
                    <div class="flex-shrink-0 flex space-x-2">
                        <a href="{{ route('members.edit', $member) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Modifier
                        </a>
                        <form action="{{ route('members.destroy', $member) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce membre ?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-8 border-t border-gray-200 pt-8">
                    <h3 class="text-lg font-medium text-gray-900">Informations détaillées</h3>
                    <dl class="mt-4 grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Identifiant</dt>
                            <dd class="mt-1 text-sm text-gray-900">#{{ $member->id }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Date d'inscription</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $member->created_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Dernière modification</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $member->updated_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
