@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900">
    <!-- Header -->
    <div class="bg-white/10 backdrop-blur-lg border-b border-white/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-3xl font-bold text-white">Biens Achetés/Loués</h1>
                    <p class="text-gray-300 mt-1">Gestion des transactions immobilières</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-green-500/20 px-4 py-2 rounded-lg">
                        <span class="text-green-400 font-semibold">{{ $purchasedProperties->count() }} transactions</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                <div class="flex items-center">
                    <div class="p-3 bg-green-500/20 rounded-lg">
                        <i class="fas fa-shopping-cart text-green-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-300 text-sm">Total Achetés</p>
                        <p class="text-2xl font-bold text-white">{{ $purchasedProperties->where('contract_type', 'buy')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-500/20 rounded-lg">
                        <i class="fas fa-key text-blue-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-300 text-sm">Total Loués</p>
                        <p class="text-2xl font-bold text-white">{{ $purchasedProperties->where('contract_type', 'rent')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-500/20 rounded-lg">
                        <i class="fas fa-users text-purple-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-300 text-sm">Clients Uniques</p>
                        <p class="text-2xl font-bold text-white">{{ $purchasedProperties->unique('user_id')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-500/20 rounded-lg">
                        <i class="fas fa-money-bill-wave text-yellow-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-300 text-sm">Valeur Totale</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($purchasedProperties->sum('price')) }} FCFA</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Properties Grid -->
        @if($purchasedProperties->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($purchasedProperties as $property)
                <div class="bg-white/10 backdrop-blur-lg rounded-xl overflow-hidden border border-white/20 hover:shadow-xl hover:shadow-blue-500/20 transition-all duration-300 group">
                    <div class="relative">
                        @if($property->images->count() > 0)
                            <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" 
                                 alt="{{ $property->title }}" 
                                 class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-48 bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center">
                                <i class="fas fa-home text-white text-4xl"></i>
                            </div>
                        @endif
                        
                        <div class="absolute top-4 right-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($property->contract_type == 'buy') bg-green-500/80 text-white
                                @else bg-blue-500/80 text-white @endif">
                                {{ $property->contract_type == 'buy' ? 'Acheté' : 'Loué' }}
                            </span>
                        </div>

                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-500/80 text-white">
                                {{ $property->user->role == 'admin' ? 'Admin' : 'Client' }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-white mb-2">{{ $property->title }}</h3>
                        <p class="text-gray-300 text-sm mb-4">{{ $property->address }}</p>
                        
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-2xl font-bold text-blue-400">{{ number_format($property->price) }} FCFA</span>
                            <span class="text-sm text-gray-400">{{ $property->type }}</span>
                        </div>

                        <div class="flex items-center space-x-4 text-gray-300 text-sm mb-6">
                            <span><i class="fas fa-bed mr-1"></i> {{ $property->bedrooms }} chambres</span>
                            <span><i class="fas fa-bath mr-1"></i> {{ $property->bathrooms }} sdb</span>
                            <span><i class="fas fa-ruler-combined mr-1"></i> {{ $property->area }} m²</span>
                        </div>

                        <!-- Client Information -->
                        <div class="bg-white/5 rounded-lg p-4 mb-4">
                            <h4 class="text-sm font-semibold text-white mb-2">Informations Client</h4>
                            <div class="space-y-1 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-300">Nom:</span>
                                    <span class="text-white">{{ $property->user->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-300">Email:</span>
                                    <span class="text-white">{{ $property->user->email }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-300">Téléphone:</span>
                                    <span class="text-white">{{ $property->user->phone ?? 'Non renseigné' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-300">Date:</span>
                                    <span class="text-white">{{ $property->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Actions -->
                        <div class="flex items-center justify-between">
                            <div class="flex space-x-2">
                                @if($property->user->phone)
                                    <a href="tel:{{ $property->user->phone }}" 
                                       class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition-colors">
                                        <i class="fas fa-phone mr-1"></i> Appeler
                                    </a>
                                    
                                    <a href="https://wa.me/{{ $property->user->phone }}" target="_blank"
                                       class="px-4 py-2 bg-green-500 text-white rounded-lg text-sm hover:bg-green-600 transition-colors">
                                        <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                                    </a>
                                @endif
                                
                                <a href="mailto:{{ $property->user->email }}" 
                                   class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-envelope mr-1"></i> Email
                                </a>
                            </div>
                            
                            <a href="{{ route('properties.show', $property) }}" 
                               class="px-4 py-2 bg-purple-600 text-white rounded-lg text-sm hover:bg-purple-700 transition-colors">
                                <i class="fas fa-eye mr-1"></i> Voir
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shopping-cart text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Aucune transaction</h3>
                <p class="text-gray-300 mb-6">Aucun bien n'a été acheté ou loué pour le moment</p>
            </div>
        @endif
    </div>
</div>
@endsection
