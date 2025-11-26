<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                {{ __('Gestion des Biens Immobiliers') }}
          </h2>
            @if(auth()->check() && in_array(strtolower(auth()->user()->email), ['admin@agence.com']))
            <a href="{{ route('properties.create') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-xl flex items-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Ajouter un bien  
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 text-green-800 p-6 mb-8 rounded-2xl shadow-lg flex items-center animate-slideInDown">
                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold">{{ session('success') }}</p>
                        @if(session('highlight'))
                            <p class="text-sm text-green-700 mt-1">Le bien #PROP{{ str_pad(session('highlight'), 3, '0', STR_PAD_LEFT) }} a été mis à jour.</p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total des biens</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $properties->count() }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">À vendre</p>
                            <p class="text-3xl font-bold text-blue-600">{{ $properties->where('transaction', 'vente')->count() }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">À louer</p>
                            <p class="text-3xl font-bold text-green-600">{{ $properties->where('transaction', 'location')->count() }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100">
                <div class="flex flex-col lg:flex-row gap-4">
                    <div class="flex-1 relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Rechercher un bien..."
                            class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-gray-700"
                        />
                    </div>
                    
                    <select
                        id="typeFilter"
                        class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 bg-white text-gray-700"
                    >
                        <option value="">Tous les types</option>
                        <option value="maison">Maison</option>
                        <option value="appartement">Appartement</option>
                        <option value="villa">Villa</option>
                        <option value="terrain">Terrain</option>
                        <option value="studio">Studio</option>
                        <option value="chambre">Chambre</option>
                        <option value="loft">Loft</option>
                        <option value="duplex">Duplex</option>
                        <option value="triplex">Triplex</option>
                        <option value="penthouse">Penthouse</option>
                        <option value="chalet">Chalet</option>
                        <option value="ferme">Ferme</option>
                        <option value="entrepôt">Entrepôt</option>
                        <option value="hangar">Hangar</option>
                    </select>
                    
                    <select
                        id="transactionFilter"
                        class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 bg-white text-gray-700"
                    >
                        <option value="">Toutes transactions</option>
                        <option value="vente">À vendre</option>
                        <option value="location">À louer</option>
                    </select>
                    
                    <button
                        id="resetFilters"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl flex items-center transition-all duration-300 hover:shadow-md"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Réinitialiser
                    </button>
                </div>
            </div>

            <!-- Properties Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="propertiesGrid">
                @foreach($properties as $property)
                    <div class="property-card group bg-white rounded-2xl shadow-lg overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 @if(session('highlight') == $property->id) ring-4 ring-blue-500 ring-opacity-50 animate-pulse @endif"
                         data-id="{{ $property->id }}"
                         data-title="{{ strtolower($property->titre) }}"
                         data-type="{{ strtolower($property->type) }}"
                         data-transaction="{{ $property->transaction }}">
                        <!-- Image Section -->
                        <div class="relative h-56 overflow-hidden">
                            @foreach($property->images->take(20) as $image)
                                <div class="absolute inset-0 transition-all duration-700 {{ $loop->first ? 'opacity-100 scale-100' : 'opacity-0 scale-105' }}" data-slide="{{ $loop->index }}">
                                    <img src="{{ Storage::url($image->image_path) }}" alt="{{ $property->titre }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                </div>
                            @endforeach
                            
                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                            
                            <!-- Transaction Badge -->
                            <div class="absolute top-4 right-4 px-3 py-1 rounded-full text-xs font-bold text-white backdrop-blur-sm {{ $property->transaction === 'vente' ? 'bg-blue-600/90' : 'bg-green-600/90' }}">
                                {{ $property->transaction === 'vente' ? 'À VENDRE' : 'À LOUER' }}
                            </div>

                            <!-- Property ID -->
                            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-gray-800 text-xs font-bold px-2 py-1 rounded-full">
                                #PROP{{ str_pad($property->id, 3, '0', STR_PAD_LEFT) }}
                            </div>
                            
                            <!-- Image Navigation -->
                            @if($property->images->count() > 1)
                                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                                    @foreach($property->images->take(5) as $index => $image)
                                        <button
                                            data-slide-to="{{ $index }}"
                                            class="w-2 h-2 rounded-full transition-all duration-300 {{ $loop->first ? 'bg-white scale-125' : 'bg-white/50 hover:bg-white/75' }}"
                                        ></button>
                                    @endforeach
                                    @if($property->images->count() > 5)
                                        <span class="text-white text-xs">+{{ $property->images->count() - 5 }}</span>
                                    @endif
                                </div>
                            @endif

                            <!-- Action Buttons Overlay -->
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center space-x-4 transition-all duration-300 opacity-0 group-hover:opacity-100 pointer-events-none group-hover:pointer-events-auto">
                                <a href="{{ route('properties.show', $property) }}" class="bg-white/20 backdrop-blur-sm text-white p-3 rounded-full hover:bg-white/30 transition-all duration-300 transform hover:scale-110">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                @if(auth()->check() && in_array(strtolower(auth()->user()->email), ['admin@agence.com']))
                                <a href="{{ route('properties.edit', $property) }}" class="bg-white/20 backdrop-blur-sm text-white p-3 rounded-full hover:bg-white/30 transition-all duration-300 transform hover:scale-110">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                @endif
                                @if(auth()->check() && in_array(strtolower(auth()->user()->email), ['admin@agence.com']))
                                <form action="{{ route('properties.destroy', $property) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500/80 backdrop-blur-sm text-white p-3 rounded-full hover:bg-red-600/80 transition-all duration-300 transform hover:scale-110" onclick="return confirm('Supprimer ce bien?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors duration-300">
                                    {{ $property->titre }}
                                </h3>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                                    {{ $property->type }}
                                </span>
                            </div>
                            
                            <div class="flex items-center text-gray-600 text-sm mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ $property->location }}
                            </div>

                            <!-- Property Features -->
                            <div class="grid grid-cols-3 gap-3 mb-4">
                                <div class="bg-gray-50 p-3 rounded-xl text-center group-hover:bg-blue-50 transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-auto text-blue-600 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <p class="text-xs font-medium text-gray-700">{{ $property->rooms }}</p>
                                    <p class="text-xs text-gray-500">Chambres</p>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-xl text-center group-hover:bg-blue-50 transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-auto text-blue-600 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-xs font-medium text-gray-700">{{ $property->bathrooms ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500">SDB</p>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-xl text-center group-hover:bg-blue-50 transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-auto text-blue-600 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                    </svg>
                                    <p class="text-xs font-medium text-gray-700">{{ $property->surface }}</p>
                                    <p class="text-xs text-gray-500">m²</p>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="flex justify-between items-center">
                                <div>
                                    <span class="text-xl font-bold {{ $property->transaction === 'vente' ? 'text-blue-600' : 'text-green-600' }}">
                                        {{ number_format($property->prix, 0, ',', ' ') }} FCFA
                                        @if($property->transaction === 'location')/mois @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($properties->count() === 0)
                <div class="text-center py-16">
                    <div class="bg-gray-100 rounded-full p-6 w-24 h-24 mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucun bien trouvé</h3>
                    <p class="text-gray-500">Essayez de modifier vos critères de recherche</p>
                </div>
            @endif
        </div>
    </div>

    <style>
        @keyframes slideInDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        .animate-slideInDown {
            animation: slideInDown 0.5s ease-out forwards;
        }
        
        /* Style pour les options des select */
        select option {
            color: #374151; /* gray-700 */
            background-color: white;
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