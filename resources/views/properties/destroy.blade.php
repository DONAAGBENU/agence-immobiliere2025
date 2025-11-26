 @extends('layouts.app')

@section('content')
<div class="py-12 bg-gradient-to-b from-blue-50 to-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-indigo-50 overflow-hidden shadow-sm sm:rounded-lg border border-indigo-100">
            <div class="p-6 bg-indigo-50 border-b border-indigo-100">
                <h2 class="text-2xl font-bold mb-6 text-indigo-800">Confirmer la suppression</h2>
                
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <div class="flex flex-col md:flex-row gap-6">
                        <!-- Image du bien -->
                        @if($property->image)
                        <div class="w-full md:w-1/3">
                            <img src="{{ asset('storage/' . $property->image) }}" alt="{{ $property->titre }}" class="w-full h-48 object-cover rounded-lg shadow-sm">
                        </div>
                        @endif
                        
                        <!-- Détails du bien -->
                        <div class="w-full md:w-2/3">
                            <h3 class="text-xl font-bold text-indigo-700 mb-2">{{ $property->titre }}</h3>
                            <div class="flex items-center text-indigo-600 mb-1">
                                <i class="fas fa-home mr-2"></i>
                                <span>{{ ucfirst($property->type) }}</span>
                                <span class="mx-2">•</span>
                                <span class="{{ $property->transaction === 'vente' ? 'text-blue-600' : 'text-green-600' }}">
                                    {{ $property->transaction === 'vente' ? 'À vendre' : 'À louer' }}
                                </span>
                            </div>
                            <p class="text-indigo-600 mb-3">
                                <i class="fas fa-map-marker-alt mr-2"></i> {{ $property->location }}
                            </p>
                            
                            <div class="grid grid-cols-3 gap-2 mt-4 text-center">
                                <div class="bg-indigo-50 p-2 rounded-lg">
                                    <p class="text-xs text-indigo-500">Surface</p>
                                    <p class="font-semibold">{{ $property->surface }} m²</p>
                                </div>
                                <div class="bg-indigo-50 p-2 rounded-lg">
                                    <p class="text-xs text-indigo-500">Chambres</p>
                                    <p class="font-semibold">{{ $property->rooms ?? 'N/A' }}</p>
                                </div>
                                <div class="bg-indigo-50 p-2 rounded-lg">
                                    <p class="text-xs text-indigo-500">Prix</p>
                                    <p class="font-semibold {{ $property->transaction === 'vente' ? 'text-blue-600' : 'text-green-600' }}">
                                        {{ number_format($property->prix, 0, ',', ' ') }} FCFA
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($property->description)
                    <div class="mt-6 border-t border-indigo-100 pt-4">
                        <h4 class="text-lg font-semibold text-indigo-700 mb-2">Description</h4>
                        <p class="text-gray-700">{{ $property->description }}</p>
                    </div>
                    @endif
                </div>
                
                <!-- Avertissement et formulaire de suppression -->
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-400 mt-1"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-700">
                                Attention : Suppression définitive
                            </h3>
                            <div class="mt-2 text-sm text-red-600">
                                <p>
                                    Vous êtes sur le point de supprimer définitivement ce bien immobilier.
                                    Cette action ne peut pas être annulée.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('properties.destroy', $property) }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="flex justify-end mt-6 space-x-4">
                        <a href="{{ route('properties.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-md hover:bg-gray-600 transition duration-300 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i> Retour
                        </a>
                        <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700 transition duration-300 flex items-center" onclick="return confirm('Êtes-vous certain de vouloir supprimer ce bien ? Cette action est irréversible.')">
                            <i class="fas fa-trash-alt mr-2"></i> Confirmer la suppression
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection