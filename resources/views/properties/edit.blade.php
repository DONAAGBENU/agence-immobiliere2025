<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Modifier le Bien #{{ $property->id }}
            </h2>
            <a href="{{ route('properties.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl flex items-center shadow-lg hover:shadow-xl transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded-lg shadow-lg flex items-center animate-pulse">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mr-3 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="font-medium">Erreurs de validation</p>
                        <ul class="list-disc list-inside text-sm mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-gradient-to-r from-green-400 to-green-500 text-white p-4 mb-8 rounded-xl shadow-lg flex items-center animate-pulse">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mr-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                    <button class="ml-auto text-white hover:text-gray-200 text-xl font-bold">
                        ×
                    </button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-2xl rounded-2xl">
                <form method="POST" action="{{ route('properties.update', $property) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Slider Principal -->
                    <div class="relative h-96 bg-gradient-to-r from-gray-100 to-gray-200 rounded-t-2xl overflow-hidden group">
                        @if($property->images->count() > 0)
                            @foreach($property->images as $image)
                                <div class="absolute inset-0 transition-all duration-700 ease-in-out transform {{ $loop->first ? 'opacity-100 z-20 scale-100' : 'opacity-0 z-10 scale-105' }}" 
                                     data-slide="{{ $loop->index }}">
                                    <img src="{{ Storage::url($image->image_path) }}" 
                                         alt="Image du bien {{ $property->id }}" 
                                         class="w-full h-full object-cover object-center hover:scale-110 transition-transform duration-1000">
                                </div>
                            @endforeach
                        @else
                            <div class="flex flex-col items-center justify-center h-full text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-lg font-medium">Aucune image disponible</span>
                            </div>
                        @endif

                        <!-- Enhanced Transaction Badge -->
                        <div class="absolute top-6 right-6 {{ $property->transaction === 'vente' ? 'bg-gradient-to-r from-blue-500 to-blue-600' : 'bg-gradient-to-r from-green-500 to-green-600' }} text-white text-sm font-bold px-6 py-3 rounded-full shadow-2xl backdrop-blur-sm border border-white/20 transform hover:scale-105 transition-all duration-200">
                            {{ $property->transaction === 'vente' ? 'À vendre' : 'À louer' }}
                        </div>

                        <!-- Enhanced Navigation Arrows -->
                        @if($property->images->count() > 1)
                            <button type="button" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 backdrop-blur-sm text-white rounded-full p-4 z-30 transition-all duration-200 transform hover:scale-110 shadow-xl opacity-80 group-hover:opacity-100" id="prevSlide" aria-label="Image précédente">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button type="button" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 backdrop-blur-sm text-white rounded-full p-4 z-30 transition-all duration-200 transform hover:scale-110 shadow-xl opacity-80 group-hover:opacity-100" id="nextSlide" aria-label="Image suivante">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        @endif
                    </div>

                    <!-- Enhanced Slide Indicators -->
                    @if($property->images->count() > 1)
                        <div class="flex justify-center mt-6 space-x-3">
                            @foreach($property->images as $index => $image)
                                <button type="button" class="w-4 h-4 rounded-full transition-all duration-300 transform hover:scale-125 {{ $loop->first ? 'bg-gradient-to-r from-blue-500 to-blue-600 shadow-lg' : 'bg-gray-300 hover:bg-blue-400' }}" 
                                        data-slide-to="{{ $index }}" aria-label="Aller à l'image {{ $loop->iteration }}"></button>
                            @endforeach
                        </div>
                    @endif

                    <!-- Informations rapides -->
                    <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-4 border-b">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center space-x-6">
                                <div class="flex items-center space-x-2 text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                    </svg>
                                    <span class="font-medium">{{ $property->surface }} m²</span>
                                </div>
                                <div class="flex items-center space-x-2 text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <span class="font-medium">{{ $property->rooms }} chambres</span>
                                </div>
                                <div class="flex items-center space-x-2 text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span class="font-medium">{{ $property->location }}</span>
                                </div>
                            </div>
                            
                            <!-- Indicateur de transaction avec animation -->
                            <div class="px-4 py-2 rounded-full font-semibold text-sm animate-pulse {{ $property->transaction === 'vente' ? 'bg-emerald-500 text-white' : 'bg-blue-500 text-white' }}">
                                {{ $property->transaction === 'vente' ? '💰 VENTE' : '🏠 LOCATION' }}
                            </div>
                        </div>
                    </div>

                    <!-- Formulaire -->
                    <div class="p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Colonne 1 -->
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Type de bien
                                    </label>
                                    <select 
                                        name="type"
                                        class="w-full border-2 border-gray-300 bg-black text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                                    >
                                        @foreach(['maison', 'appartement', 'villa', 'terrain', 'studio', 'chambre', 'loft', 'duplex', 'triplex', 'penthouse', 'chalet', 'ferme', 'entrepot', 'hangar'] as $type)
                                            <option value="{{ $type }}" {{ $property->type === $type ? 'selected' : '' }}>
                                                {{ ucfirst($type) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Titre
                                    </label>
                                    <input 
                                        type="text"
                                        name="titre"
                                        value="{{ old('titre', $property->titre) }}"
                                        class="w-full border-2 border-gray-300 bg-black text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Description
                                    </label>
                                    <textarea 
                                        rows="4"
                                        name="description"
                                        class="w-full border-2 border-gray-300 bg-black text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors resize-none"
                                    >{{ old('description', $property->description) }}</textarea>
                                </div>
                            </div>

                            <!-- Colonne 2 -->
                            <div class="space-y-6">
                                <!-- Transaction avec indicateur visuel fort -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Type de transaction
                                    </label>
                                    <div class="grid grid-cols-2 gap-3">
                                        <button
                                            type="button"
                                            onclick="document.querySelector('select[name=transaction]').value = 'vente'"
                                            class="p-4 rounded-xl border-2 transition-all text-center {{ $property->transaction === 'vente' ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-gray-200 hover:border-emerald-300' }}"
                                        >
                                            <div class="text-2xl mb-2">💰</div>
                                            <div class="font-semibold">À VENDRE</div>
                                        </button>
                                        <button
                                            type="button"
                                            onclick="document.querySelector('select[name=transaction]').value = 'location'"
                                            class="p-4 rounded-xl border-2 transition-all text-center {{ $property->transaction === 'location' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 hover:border-blue-300' }}"
                                        >
                                            <div class="text-2xl mb-2">🏠</div>
                                            <div class="font-semibold">À LOUER</div>
                                        </button>
                                    </div>
                                    <select name="transaction" class="hidden">
                                        <option value="vente" {{ $property->transaction === 'vente' ? 'selected' : '' }}>À vendre</option>
                                        <option value="location" {{ $property->transaction === 'location' ? 'selected' : '' }}>À louer</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Prix (FCFA)
                                    </label>
                                    <div class="relative">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <input 
                                            type="number"
                                            name="prix"
                                            value="{{ old('prix', $property->prix) }}"
                                            class="w-full border-2 border-gray-300 bg-black text-white rounded-xl pl-12 pr-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                                        />
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                                            Surface (m²)
                                        </label>
                                        <input 
                                            type="number"
                                            name="surface"
                                            value="{{ old('surface', $property->surface) }}"
                                            class="w-full border-2 border-gray-300 bg-black text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                                            Chambres
                                        </label>
                                        <input 
                                            type="number"
                                            name="rooms"
                                            value="{{ old('rooms', $property->rooms) }}"
                                            class="w-full border-2 border-gray-300 bg-black text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Localisation
                                    </label>
                                    <div class="relative">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <input 
                                            type="text"
                                            name="location"
                                            value="{{ old('location', $property->location) }}"
                                            class="w-full border-2 border-gray-300 bg-black text-white rounded-xl pl-12 pr-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gestion des images -->
                        <div class="mt-8 pt-8 border-t border-gray-200">
                            <h3 class="text-lg font-semibold mb-6 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                Gestion des images
                            </h3>
                            
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-6">
                                @foreach($property->images as $image)
                                    <div class="relative group">
                                        <img 
                                            src="{{ Storage::url($image->image_path) }}"
                                            class="w-full h-32 object-cover rounded-lg border-2 border-gray-200"
                                        />
                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all rounded-lg">
                                            <button
                                                type="button"
                                                onclick="confirmDeleteImage({{ $image->id }})"
                                                class="text-white bg-red-500 rounded-full w-10 h-10 flex items-center justify-center hover:bg-red-600 transition-colors"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                <p class="text-gray-600">
                                    Ajouter des images ({{ 20 - $property->images->count() }} restantes)
                                </p>
                                <input 
                                    type="file" 
                                    name="new_images[]" 
                                    multiple 
                                    accept="image/*"
                                    class="mt-2 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                    {{ $property->images->count() >= 20 ? 'disabled' : '' }}
                                />
                            </div>
                        </div>

                        <!-- Bouton de soumission -->
                        <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end">
                            <button 
                                type="submit"
                                class="px-8 py-3 rounded-xl text-white font-semibold flex items-center space-x-2 transition-all transform hover:scale-105 {{ $property->transaction === 'vente' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-blue-600 hover:bg-blue-700' }}"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Enregistrer les modifications</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.8;
            }
        }
        .animate-pulse {
            animation: pulse 2s infinite;
        }
    </style>

    <script>
        // Slider amélioré : auto, manuel, flèches, indicateur
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('[data-slide]');
            const slideButtons = document.querySelectorAll('[data-slide-to]');
            const prevBtn = document.getElementById('prevSlide');
            const nextBtn = document.getElementById('nextSlide');
            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.style.opacity = (i === index) ? '1' : '0';
                    slide.style.zIndex = (i === index) ? '20' : '10';
                    slide.style.transform = (i === index) ? 'scale(1)' : 'scale(1.05)';
                });
                slideButtons.forEach((btn, i) => {
                    btn.classList.toggle('bg-gradient-to-r', i === index);
                    btn.classList.toggle('from-blue-500', i === index);
                    btn.classList.toggle('to-blue-600', i === index);
                    btn.classList.toggle('bg-gray-300', i !== index);
                });
                currentSlide = index;
            }

            function nextSlide() {
                showSlide((currentSlide + 1) % slides.length);
            }
            function prevSlideFn() {
                showSlide((currentSlide - 1 + slides.length) % slides.length);
            }

            if (slides.length > 1) {
                slideInterval = setInterval(nextSlide, 5000);

                slideButtons.forEach((button, i) => {
                    button.addEventListener('click', () => {
                        clearInterval(slideInterval);
                        showSlide(i);
                        slideInterval = setInterval(nextSlide, 5000);
                    });
                });
                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        clearInterval(slideInterval);
                        nextSlide();
                        slideInterval = setInterval(nextSlide, 5000);
                    });
                }
                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        clearInterval(slideInterval);
                        prevSlideFn();
                        slideInterval = setInterval(nextSlide, 5000);
                    });
                }
            }
            showSlide(0);
        });

        function confirmDeleteImage(imageId) {
            if (confirm('Supprimer cette image ?')) {
                fetch(`/property-images/${imageId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                }).then(response => {
                    if (response.ok) location.reload();
                });
            }
        }
    </script>
</x-app-layout>