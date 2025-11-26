@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Ajouter un bien immobilier</h2>
        
        <form method="POST" action="{{ route('blog.store') }}" class="space-y-6">
            @csrf

            <!-- Type de bien -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Type de bien</label>
                <select name="type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                    <option value="maison">Maison</option>
                    <option value="appartement">Appartement</option>
                    <option value="terrain">Terrain</option>
                    <option value="villa">Villa</option>
                    <option value="bureau">Bureau</option>
                </select>
            </div>

            <!-- Transaction -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Transaction</label>
                <select name="transaction" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                    <option value="vente">À vendre</option>
                    <option value="location">À louer</option>
                </select>
            </div>

            <!-- Nombre de chambres -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre de chambres</label>
                <input type="number" name="chambres" class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>

            
<div class="mb-4">
    <label class="block text-gray-700">Nombre d'étages</label>
    <input type="number" name="etages" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
</div>

<div class="mb-4">
    <label class="block text-gray-700">Surface (m²)</label>
    <input type="number" name="surface" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
</div>

<div class="mb-4">
    <label class="block text-gray-700">Modes de paiement (séparés par des virgules)</label>
    <input type="text" name="paiement" placeholder="cash, crédit, leasing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
</div>

<div class="mb-4">
    <label class="block text-gray-700">Image URL</label>
    <input type="text" name="image" placeholder="https://..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
</div>

            <!-- Bouton de soumission -->
            <div class="flex justify-end">
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection