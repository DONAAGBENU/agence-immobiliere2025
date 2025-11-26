<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Détails du Bien #{{ $property->id }}
            </h2>
            <a href="{{ route('properties.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-md flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-4 mb-8 rounded-xl shadow-lg flex items-center animate-pulse">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mr-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                    <button class="ml-auto text-white hover:text-gray-300 text-xl font-bold">
                        ×
                    </button>
                </div>
            @endif

            <div class="bg-gray-800 overflow-hidden shadow-2xl rounded-2xl">
                <!-- Slider Principal -->
                <div class="relative h-96 bg-gradient-to-r from-gray-700 to-gray-800 rounded-t-2xl overflow-hidden group">
                    @if($property->images->count() > 0)
                        @foreach($property->images as $image)
                            <div class="absolute inset-0 transition-all duration-700 ease-in-out transform {{ $loop->first ? 'opacity-100 z-20 scale-100' : 'opacity-0 z-10 scale-105' }}" 
                                 data-slide="{{ $loop->index }}">
                                <img src="{{ Storage::url($image->image_path) }}" 
                                     alt="Image du bien {{ $property->id }} - {{ $loop->iteration }}" 
                                     class="w-full h-full object-cover object-center hover:scale-110 transition-transform duration-1000">
                                <!-- Enhanced Overlay -->
                                <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black/80 via-black/40 to-transparent p-6 flex items-end">
                                    <div class="text-white">
                                        <h3 class="text-2xl font-bold drop-shadow-lg">{{ $property->titre }}</h3>
                                        <p class="text-blue-300 font-medium mt-1 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            {{ $property->location }}
                                        </p>
                                    </div>
                                </div>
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

                    <!-- Action Buttons -->
                    <div class="absolute top-6 left-6 flex space-x-3">
                        <button class="bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-full p-3 transition-all duration-200 transform hover:scale-110 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>
                        <button class="bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-full p-3 transition-all duration-200 transform hover:scale-110 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                        </button>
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
                            <button type="button" class="w-4 h-4 rounded-full transition-all duration-300 transform hover:scale-125 {{ $loop->first ? 'bg-gradient-to-r from-blue-500 to-blue-600 shadow-lg' : 'bg-gray-500 hover:bg-blue-400' }}" 
                                    data-slide-to="{{ $index }}" aria-label="Aller à l'image {{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                @endif

                <!-- Détails du bien -->
                <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-2">
                        <h1 class="text-4xl font-extrabold text-white mb-4 leading-tight">
                            {{ $property->titre }}
                        </h1>
                        <div class="flex items-center mt-4 text-gray-300 text-lg font-medium bg-gray-700 p-4 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mr-3 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ $property->location }}</span>
                        </div>

                        <div class="mt-8">
                            <h3 class="text-2xl font-bold mb-4 text-white flex items-center">
                                <div class="w-1 h-8 bg-gradient-to-b from-blue-500 to-blue-600 rounded-full mr-3"></div>
                                Description
                            </h3>
                            <div class="bg-gray-700 p-6 rounded-xl shadow-inner">
                                <p class="text-gray-300 whitespace-pre-line leading-relaxed text-lg">
                                    {{ $property->description }}
                                </p>
                            </div>
                        </div>

                        <!-- Enhanced Stats Cards -->
                        <div class="mt-8 grid grid-cols-3 gap-6">
                            <div class="bg-gray-700 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-600">
                                <div class="text-center">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 shadow-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                        </svg>
                                    </div>
                                    <p class="font-bold text-xl text-white">{{ $property->rooms }}</p>
                                    <p class="text-gray-400 font-medium">Chambres</p>
                                </div>
                            </div>
                            <div class="bg-gray-700 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-600">
                                <div class="text-center">
                                    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 shadow-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                        </svg>
                                    </div>
                                    <p class="font-bold text-xl text-white">{{ $property->surface }}</p>
                                    <p class="text-gray-400 font-medium">m²</p>
                                </div>
                            </div>
                            <div class="bg-gray-700 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-600">
                                <div class="text-center">
                                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 shadow-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                    </div>
                                    <p class="font-bold text-xl text-white">{{ $property->type }}</p>
                                    <p class="text-gray-400 font-medium">Type</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Sidebar -->
                    <div class="md:col-span-1">
                        <div class="bg-gray-700 p-8 rounded-2xl sticky top-4 shadow-2xl border border-gray-600">
                            <div class="text-center mb-8">
                                <div class="bg-gray-800 rounded-2xl p-6 mb-6">
                                    <span class="text-4xl font-extrabold {{ $property->transaction === 'vente' ? 'text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-blue-500' : 'text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-green-500' }}">
                                        {{ $property->formatted_price }}
                                    </span>
                                    <p class="text-gray-400 mt-2 font-medium">
                                        {{ $property->transaction === 'vente' ? 'Prix de vente' : 'Prix de location' }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <!-- Bouton Acheter/Louer selon le type de transaction -->
                                @if($property->transaction === 'vente')
                                    <a href="{{ route('properties.buy', $property) }}" 
                                       class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-4 rounded-xl flex items-center justify-center font-bold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Acheter ce bien
                                    </a>
                                @else
                                    <a href="{{ route('properties.rent', $property) }}" 
                                       class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-6 py-4 rounded-xl flex items-center justify-center font-bold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                                        </svg>
                                        Louer ce bien
                                    </a>
                                @endif

                                <!-- Section Référent -->
                                <div class="mt-6 bg-gray-800 p-6 rounded-xl border border-gray-700">
                                    <h4 class="text-lg font-bold text-white mb-4 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        Référent
                                    </h4>
                                    @if($property->referent)
                                        <div class="flex items-center">
                                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-full w-12 h-12 flex items-center justify-center text-white font-bold mr-4">
                                                {{ substr($property->referent->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-white">{{ $property->referent->name }}</p>
                                                <p class="text-gray-400 text-sm">{{ $property->referent->email }}</p>
                                                <p class="text-gray-400 text-sm">{{ $property->referent->phone }}</p>
                                            </div>
                                        </div>
                                        <a href="tel:{{ $property->referent->phone }}" class="mt-4 w-full bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-md flex items-center justify-center font-medium transition-all duration-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.949.684V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            Contacter le référent
                                        </a>
                                    @else
                                        <p class="text-gray-500 italic">Aucun référent assigné</p>
                                    @endif
                                </div>

                                <!-- Boutons Modifier/Supprimer -->
                                <div class="mt-6 space-y-4">
                                    <a href="{{ route('properties.edit', $property) }}" 
                                       class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white px-6 py-4 rounded-xl flex items-center justify-center font-bold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Modifier
                                    </a>
                                    <form action="{{ route('properties.destroy', $property) }}" method="POST" class="w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-6 py-4 rounded-xl flex items-center justify-center font-bold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105"
                                                onclick="return confirm('Supprimer ce bien?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                    btn.classList.toggle('bg-gray-500', i !== index);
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
    </script>
</x-app-layout>