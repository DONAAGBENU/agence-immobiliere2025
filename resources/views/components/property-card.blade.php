@extends('layouts.app')
@section()
<div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
    <!-- Image du bien -->
    <div class="h-48 bg-gray-200 relative overflow-hidden">
        @if($property->images->count() > 0)
            <img src="{{ Storage::url($property->images->first()->image_path) }}" 
                 alt="{{ $property->titre }}" 
                 class="w-full h-full object-cover">
        @else
            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                 alt="{{ $property->titre }}" 
                 class="w-full h-full object-cover">
        @endif
        <!-- Badge de type -->
        <span class="absolute top-2 right-2 bg-blue-600 text-white px-2 py-1 rounded-full text-xs font-bold">
            {{ ucfirst($property->type) }}
        </span>
    </div>

    <!-- Détails du bien -->
    <div class="p-4">
        <div class="flex justify-between items-start">
            <h3 class="text-xl font-bold text-gray-800">{{ $property->titre }}</h3>
            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                {{ $property->transaction === 'location' ? 'À louer' : 'À vendre' }}
            </span>
        </div>

        <p class="text-gray-600 mt-2">{{ $property->location }}</p>

        <!-- Caractéristiques -->
        <div class="flex flex-wrap gap-2 mt-3">
            @if($property->rooms)
                <span class="flex items-center text-sm text-gray-500">
                    🛏️ {{ $property->rooms }} chambre(s)
                </span>
            @endif
            @if($property->surface)
                <span class="flex items-center text-sm text-gray-500">
                    📐 {{ $property->surface }} m²
                </span>
            @endif
        </div>

        <!-- Prix et CTA -->
        <div class="mt-4 flex justify-between items-center">
            <p class="text-lg font-bold text-blue-600">
                {{ number_format($property->prix, 0, ',', ' ') }} FCFA
                @if($property->transaction === 'location')
                    <span class="text-sm text-gray-500">/mois</span>
                @endif
            </p>
            <a href="{{ route('properties.show', $property->id) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm transition">
                Voir
            </a>
        </div>
    </div>
</div>
@endsection
