@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white">{{ $property->title }}</h1>
                    <p class="text-gray-300 mt-1">{{ $property->address }}</p>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('client.properties.edit', $property) }}" 
                       class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i> Modifier
                    </a>
                    <a href="{{ route('client.properties.index') }}" 
                       class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i> Retour
                    </a>
                </div>
            </div>
        </div>

        <!-- Property Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Images Gallery -->
                @if($property->images->count() > 0)
                    <div class="bg-white/10 backdrop-blur-lg rounded-xl overflow-hidden border border-white/20 mb-8">
                        <div class="relative">
                            <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" 
                                 alt="{{ $property->title }}" 
                                 class="w-full h-96 object-cover">
                            
                            @if($property->images->count() > 1)
                                <div class="absolute bottom-4 left-4 bg-black/50 text-white px-3 py-1 rounded-full text-sm">
                                    {{ $property->images->count() }} photos
                                </div>
                            @endif
                        </div>
                        
                        @if($property->images->count() > 1)
                            <div class="p-4">
                                <div class="grid grid-cols-4 gap-2">
                                    @foreach($property->images->take(4) as $image)
                                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                                             alt="{{ $property->title }}" 
                                             class="w-full h-20 object-cover rounded-lg cursor-pointer hover:opacity-80 transition-opacity">
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl h-96 flex items-center justify-center mb-8">
                        <i class="fas fa-home text-white text-6xl"></i>
                    </div>
                @endif

                <!-- Property Information -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20 mb-8">
                    <h2 class="text-2xl font-bold text-white mb-4">Description</h2>
                    <p class="text-gray-300 leading-relaxed">{{ $property->description }}</p>
                </div>

                <!-- Property Features -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                    <h2 class="text-2xl font-bold text-white mb-6">Caractéristiques</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-purple-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-bed text-purple-400 text-xl"></i>
                            </div>
                            <p class="text-gray-300 text-sm">Chambres</p>
                            <p class="text-white font-bold text-lg">{{ $property->bedrooms }}</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="w-16 h-16 bg-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-bath text-blue-400 text-xl"></i>
                            </div>
                            <p class="text-gray-300 text-sm">Salles de bain</p>
                            <p class="text-white font-bold text-lg">{{ $property->bathrooms }}</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-ruler-combined text-green-400 text-xl"></i>
                            </div>
                            <p class="text-gray-300 text-sm">Surface</p>
                            <p class="text-white font-bold text-lg">{{ $property->area }} m²</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="w-16 h-16 bg-yellow-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-home text-yellow-400 text-xl"></i>
                            </div>
                            <p class="text-gray-300 text-sm">Type</p>
                            <p class="text-white font-bold text-lg">{{ $property->type }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Price Card -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20 mb-6">
                    <div class="text-center">
                        <p class="text-gray-300 text-sm mb-2">Prix</p>
                        <p class="text-3xl font-bold text-purple-400 mb-4">{{ number_format($property->price) }} FCFA</p>
                        
                        @php
                            $statusColors = [
                                'available' => 'bg-green-500 text-white',
                                'pending' => 'bg-yellow-500 text-white',
                                'sold' => 'bg-red-500 text-white',
                            ];
                            $badgeColor = $statusColors[$property->status] ?? 'bg-gray-500 text-white';
                        @endphp

                        <div class="flex items-center justify-center mb-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                {{ ucfirst($property->status) }}
                            </span>
                        </div>
                        
                        <div class="space-y-3">
                            <button class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white py-3 rounded-lg font-semibold hover:shadow-lg hover:shadow-purple-500/30 transition-all duration-300">
                                <i class="fas fa-phone mr-2"></i> Contacter
                            </button>
                            
                            <button class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                                <i class="fas fa-share mr-2"></i> Partager
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Property Details -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20 mb-6">
                    <h3 class="text-lg font-bold text-white mb-4">Détails</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-300">Type:</span>
                            <span class="text-white font-semibold">{{ $property->type }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-300">Statut:</span>
                            <span class="text-white font-semibold">{{ ucfirst($property->status) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-300">Ajouté le:</span>
                            <span class="text-white font-semibold">{{ $property->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-300">Dernière mise à jour:</span>
                            <span class="text-white font-semibold">{{ $property->updated_at->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                    <h3 class="text-lg font-bold text-white mb-4">Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('client.properties.edit', $property) }}" 
                           class="w-full bg-yellow-600 text-white py-3 rounded-lg font-semibold hover:bg-yellow-700 transition-colors flex items-center justify-center">
                            <i class="fas fa-edit mr-2"></i> Modifier
                        </a>
                        
                        <form action="{{ route('client.properties.destroy', $property) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors flex items-center justify-center"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce bien ?')">
                                <i class="fas fa-trash mr-2"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Property Button -->
        <div class="mt-8 text-center">
            <a href="{{ route('client.properties.create') }}" 
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                <i class="fas fa-plus mr-2"></i> Ajouter un bien
            </a>
        </div>
    </div>
</div>
@endsection