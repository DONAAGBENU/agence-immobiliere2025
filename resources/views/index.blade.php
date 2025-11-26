@extends('layouts.app')

@section('title', 'Liste des Biens Immobiliers')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Titre et bouton d'ajout -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <h1 class="text-3xl font-bold text-gray-800">Nos Biens Immobiliers</h1>
        <a href="{{ route('blog.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow transition flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
            </svg>
            Ajouter un biens
        </a>
    </div>

    <!-- Filtres -->
    <div class="mb-8 bg-white p-4 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-4 text-gray-700">Filtrer les biens</h2>
        <div class="flex flex-wrap gap-4">
            <select class="border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                <option value="">Tous les types</option>
                <option value="maison">Maison</option>
                <option value="appartement">Appartement</option>
                <option value="villa">Villa</option>
                <option value="terrain">Terrain</option>
            </select>
            
            <select class="border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                <option value="">Toutes transactions</option>
                <option value="vente">À vendre</option>
                <option value="location">À louer</option>
            </select>
            
            <select class="border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                <option value="">Toutes villes</option>
                <option value="lome">Lomé</option>
                <option value="kara">Kara</option>
                <option value="sokode">Sokodé</option>
            </select>
            
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                Appliquer
            </button>
        </div>
    </div>

    <!-- Liste des biens -->
    @if($biens->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($biens as $bien)
                <x-property-card :property="$bien" />
            @endforeach
        </div>

        <!-- Pagination - SEULEMENT SI $biens EST PAGINÉ -->
        <div class="mt-8">
            {{ $biens->links() }}
        </div>
    @else
        <div class="bg-white p-8 rounded-lg shadow text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <h3 class="text-xl font-medium text-gray-600 mt-4">Aucun bien disponible</h3>
            <p class="text-gray-500 mt-2">Ajoutez votre premier bien en cliquant sur le bouton ci-dessus</p>
        </div>
    @endif
</div>
@endsection