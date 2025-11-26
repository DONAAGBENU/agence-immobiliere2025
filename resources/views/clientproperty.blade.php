<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-4 0H9m4 0V9a2 2 0 00-2-2H5a2 2 0 00-2 2v10m4 0h4m-4 0V9" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ __('Mes Biens Immobiliers') }}</h2>
                    <p class="text-gray-600">Gérez votre portefeuille immobilier</p>
                </div>
            </div>
            @php($isAdmin = auth()->check() && in_array(strtolower(auth()->user()->email), ['donaagbenu2000@gmail.com','herve0391@gmail.com']))
            <a href="{{ $isAdmin ? route('properties.create') : route('client.properties.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white px-6 py-3 rounded-xl flex items-center space-x-2 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>Nouveau Bien </span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Notification -->
            @if(session('success'))
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 p-6 mb-8 rounded-2xl shadow-lg flex items-center space-x-4 animate-fade-in">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-green-800">{{ session('success') }}</p>
                        @if(session('highlight'))
                            <p class="text-sm text-green-700 mt-1">Bien #PROP{{ str_pad(session('highlight'), 3, '0', STR_PAD_LEFT) }} mis à jour</p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-white to-gray-50 p-6 rounded-3xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-2">Total des biens</p>
                            <p class="text-4xl font-bold text-gray-900">{{ $properties->count() }}</p>
                        </div>
                        <div class="p-4 bg-blue-50 rounded-2xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-white to-gray-50 p-6 rounded-3xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-2">À vendre</p>
                            <p class="text-4xl font-bold text-blue-600">{{ $properties->where('transaction', 'vente')->count() }}</p>
                        </div>
                        <div class="p-4 bg-blue-50 rounded-2xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-white to-gray-50 p-6 rounded-3xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-2">À louer</p>
                            <p class="text-4xl font-bold text-green-600">{{ $properties->where('transaction', 'location')->count() }}</p>
                        </div>
                        <div class="p-4 bg-green-50 rounded-2xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-lg p-8 mb-8 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-6">Filtres de recherche</h3>
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                    <div class="lg:col-span-2">
                        <div class="relative">
                            <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input
                                type="text"
                                id="searchInput"
                                placeholder="Rechercher par titre, localisation..."
                                class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition-all duration-300 text-gray-700 bg-white"
                            />
                        </div>
                    </div>
                    
                    <select
                        id="typeFilter"
                        class="px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition-all duration-300 bg-white text-gray-700"
                    >
                        <option value="">Tous les types</option>
                        <option value="maison">Maison</option>
                        <option value="appartement">Appartement</option>
                        <option value="villa">Villa</option>
                        <option value="terrain">Terrain</option>
                        <option value="studio">Studio</option>
                    </select>
                    
                    <select
                        id="transactionFilter"
                        class="px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition-all duration-300 bg-white text-gray-700"
                    >
                        <option value="">Toutes transactions</option>
                        <option value="vente">À vendre</option>
                        <option value="location">À louer</option>
                    </select>
                </div>
                <div class="flex justify-end mt-6">
                    <button
                        id="resetFilters"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl flex items-center space-x-2 transition-all duration-300 hover:shadow-md"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Réinitialiser</span>
                    </button>
                </div>
            </div>

            <!-- Properties Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="propertiesGrid">
                @foreach($properties as $property)
                    <div class="property-card group bg-white rounded-3xl shadow-xl overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-3 @if(session('highlight') == $property->id) ring-4 ring-blue-500 ring-opacity-50 animate-pulse @endif"
                         data-id="{{ $property->id }}"
                         data-title="{{ strtolower($property->titre) }}"
                         data-type="{{ strtolower($property->type) }}"
                         data-transaction="{{ $property->transaction }}">
                        
                        <!-- Image Section -->
                        <div class="relative h-64 overflow-hidden">
                            @foreach($property->images->take(20) as $image)
                                <div class="absolute inset-0 transition-all duration-700 {{ $loop->first ? 'opacity-100 scale-100' : 'opacity-0 scale-105' }}" data-slide="{{ $loop->index }}">
                                    <img src="{{ Storage::url($image->image_path) }}" alt="{{ $property->titre }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                </div>
                            @endforeach
                            
                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            
                            <!-- Transaction Badge -->
                            <div class="absolute top-4 right-4 px-4 py-2 rounded-full text-sm font-bold text-white backdrop-blur-md {{ $property->transaction === 'vente' ? 'bg-blue-600/90' : 'bg-green-600/90' }}">
                                {{ $property->transaction === 'vente' ? 'À VENDRE' : 'À LOUER' }}
                            </div>

                            <!-- Property ID -->
                            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md text-gray-800 text-sm font-bold px-3 py-1 rounded-full">
                                #PROP{{ str_pad($property->id, 3, '0', STR_PAD_LEFT) }}
                            </div>
                            
                            <!-- Image Navigation -->
                            @if($property->images->count() > 1)
                                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                                    @foreach($property->images->take(5) as $index => $image)
                                        <button
                                            data-slide-to="{{ $index }}"
                                            class="w-3 h-3 rounded-full transition-all duration-300 {{ $loop->first ? 'bg-white scale-125' : 'bg-white/50 hover:bg-white/75' }}"
                                        ></button>
                                    @endforeach
                                    @if($property->images->count() > 5)
                                        <span class="text-white text-sm">+{{ $property->images->count() - 5 }}</span>
                                    @endif
                                </div>
                            @endif

                            <!-- Action Buttons Overlay -->
                            <div class="absolute inset-0 bg-black/60 flex items-center justify-center space-x-4 transition-all duration-300 opacity-0 group-hover:opacity-100 pointer-events-none group-hover:pointer-events-auto">
                                <a href="{{ route('client.properties.show', $property) }}" class="bg-white/20 backdrop-blur-lg text-white p-4 rounded-2xl hover:bg-white/30 transition-all duration-300 transform hover:scale-110" title="Voir détails">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                @if($isAdmin || $property->user_id === auth()->id())
                                <a href="{{ route('client.properties.edit', $property) }}" class="bg-white/20 backdrop-blur-lg text-white p-4 rounded-2xl hover:bg-white/30 transition-all duration-300 transform hover:scale-110" title="Modifier">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                @endif
                                @if($isAdmin || $property->user_id === auth()->id())
                                <form action="{{ route('client.properties.destroy', $property) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500/80 backdrop-blur-lg text-white p-4 rounded-2xl hover:bg-red-600/80 transition-all duration-300 transform hover:scale-110" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce bien ?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                                    {{ $property->titre }}
                                </h3>
                                <span class="text-xs text-gray-600 bg-gray-100 px-3 py-2 rounded-xl">
                                    {{ $property->type }}
                                </span>
                            </div>
                            
                            <div class="flex items-center text-gray-600 text-sm mb-5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="line-clamp-1">{{ $property->location }}</span>
                            </div>

                            <!-- Property Features -->
                            <div class="grid grid-cols-3 gap-3 mb-5">
                                <div class="bg-gray-50 p-3 rounded-xl text-center group-hover:bg-blue-50 transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto text-blue-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <p class="text-sm font-semibold text-gray-800">{{ $property->rooms }}</p>
                                    <p class="text-xs text-gray-600">Chambres</p>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-xl text-center group-hover:bg-blue-50 transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto text-blue-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-sm font-semibold text-gray-800">{{ $property->bathrooms ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-600">SDB</p>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-xl text-center group-hover:bg-blue-50 transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto text-blue-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                    </svg>
                                    <p class="text-sm font-semibold text-gray-800">{{ $property->surface }}</p>
                                    <p class="text-xs text-gray-600">m²</p>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                                <div>
                                    <span class="text-2xl font-bold {{ $property->transaction === 'vente' ? 'text-blue-600' : 'text-green-600' }}">
                                        {{ number_format($property->prix, 0, ',', ' ') }} FCFA
                                        @if($property->transaction === 'location')<span class="text-sm font-normal">/mois</span>@endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($properties->count() === 0)
                <div class="text-center py-20">
                    <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl p-8 w-32 h-32 mx-auto mb-6 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-600 mb-3">Aucun bien trouvé</h3>
                    <p class="text-gray-500 mb-6">Essayez d'ajuster vos critères de recherche</p>
                    <a href="{{ route('client.properties.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl transition-all duration-300">
                        Ajouter votre premier bien
                    </a>
                </div>
            @endif
        </div>
    </div>

    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fade-in 0.6s ease-out forwards;
        }
        
        .line-clamp-1 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
        }
        
        .line-clamp-2 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }
        
        select option {
            color: #374151;
            background-color: white;
            padding: 12px;
        }
        
        .property-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .property-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const typeFilter = document.getElementById('typeFilter');
            const transactionFilter = document.getElementById('transactionFilter');
            const resetFilters = document.getElementById('resetFilters');
            const propertyCards = document.querySelectorAll('.property-card');

            @if(session('highlight'))
            const highlightedCard = document.querySelector('.property-card[data-id="{{ session('highlight') }}"]');
            if (highlightedCard) {
                highlightedCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => {
                    highlightedCard.classList.remove('animate-pulse', 'ring-4', 'ring-blue-500', 'ring-opacity-50');
                }, 3000);
            }
            @endif

            propertyCards.forEach(card => {
                const slides = card.querySelectorAll('[data-slide]');
                const dots = card.querySelectorAll('[data-slide-to]');
                let currentIndex = 0;

                if (slides.length > 1) {
                    function showSlide(index) {
                        slides.forEach(slide => {
                            slide.style.opacity = '0';
                            slide.style.transform = 'scale(1.05)';
                        });
                        slides[index].style.opacity = '1';
                        slides[index].style.transform = 'scale(1)';
                        currentIndex = index;
                    }

                    const slideInterval = setInterval(() => {
                        const nextIndex = (currentIndex + 1) % slides.length;
                        showSlide(nextIndex);
                    }, 5000);

                    dots.forEach(dot => {
                        dot.addEventListener('click', () => {
                            clearInterval(slideInterval);
                            showSlide(parseInt(dot.dataset.slideTo));
                        });
                    });

                    card.addEventListener('mouseleave', () => {
                        clearInterval(slideInterval);
                        setInterval(() => {
                            const nextIndex = (currentIndex + 1) % slides.length;
                            showSlide(nextIndex);
                        }, 5000);
                    });
                }
            });

            function filterProperties() {
                const searchTerm = searchInput.value.toLowerCase();
                const typeValue = typeFilter.value.toLowerCase();
                const transactionValue = transactionFilter.value;

                propertyCards.forEach(card => {
                    const title = card.dataset.title;
                    const type = card.dataset.type;
                    const transaction = card.dataset.transaction;

                    const matchesSearch = title.includes(searchTerm);
                    const matchesType = typeValue === '' || type.includes(typeValue);
                    const matchesTransaction = transactionValue === '' || transaction === transactionValue;

                    if (matchesSearch && matchesType && matchesTransaction) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }

            searchInput.addEventListener('input', filterProperties);
            typeFilter.addEventListener('change', filterProperties);
            transactionFilter.addEventListener('change', filterProperties);

            resetFilters.addEventListener('click', function() {
                searchInput.value = '';
                typeFilter.value = '';
                transactionFilter.value = ''; 
                filterProperties();
            });
        });
    </script>
</x-app-layout>