<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Demande de location - {{ $property->titre }}
            </h2>
            <a href="{{ route('properties.show', $property) }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-md flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour au bien
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-2xl rounded-2xl">
                <!-- Slider Principal -->
                <div class="relative h-96 bg-gradient-to-r from-gray-700 to-gray-800 rounded-t-2xl overflow-hidden group">
                    @if($property->images->count() > 0)
                        @foreach($property->images as $image)
                            <div class="absolute inset-0 transition-all duration-700 ease-in-out transform {{ $loop->first ? 'opacity-100 z-20 scale-100' : 'opacity-0 z-10 scale-105' }}" 
                                 data-slide="{{ $loop->index }}">
                                <img src="{{ asset('storage/' . $image->image_path) }}" 
                                     alt="Image du bien {{ $property->id }} - {{ $loop->iteration }}" 
                                     class="w-full h-full object-cover object-center hover:scale-110 transition-transform duration-1000">
                                <!-- Enhanced Overlay -->
                                <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black/80 via-black/40 to-transparent p-6 flex items-end">
                                    <div class="text-white">
                                        <h3 class="text-2xl font-bold drop-shadow-lg">{{ $property->titre }}</h3>
                                        <p class="text-green-300 font-medium mt-1 flex items-center">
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
                    <div class="absolute top-6 right-6 bg-gradient-to-r from-green-500 to-green-600 text-white text-sm font-bold px-6 py-3 rounded-full shadow-2xl backdrop-blur-sm border border-white/20 transform hover:scale-105 transition-all duration-200">
                        À louer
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
                            <button type="button" class="w-4 h-4 rounded-full transition-all duration-300 transform hover:scale-125 {{ $loop->first ? 'bg-gradient-to-r from-green-500 to-green-600 shadow-lg' : 'bg-gray-500 hover:bg-green-400' }}" 
                                    data-slide-to="{{ $index }}" aria-label="Aller à l'image {{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                @endif

                <!-- Formulaire de location -->
                <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-2">
                        <h1 class="text-4xl font-extrabold text-white mb-4 leading-tight">
                            Formulaire de location
                        </h1>
                        <p class="text-lg text-gray-300 mb-8">
                            Veuillez remplir ce formulaire pour exprimer votre intérêt pour ce bien. Notre équipe vous contactera dans les plus brefs délais.
                        </p>

                        <form method="POST" action="{{ route('properties.rent', $property) }}" id="rentForm">
                            @csrf

                            <!-- Coordonnées -->
                            <div class="mb-8">
                                <h3 class="text-2xl font-bold mb-4 text-white flex items-center">
                                    <div class="w-1 h-8 bg-gradient-to-b from-green-500 to-green-600 rounded-full mr-3"></div>
                                    Vos coordonnées
                                </h3>
                                <div class="bg-gray-700 p-6 rounded-xl shadow-inner grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-gray-300 font-medium mb-2">Nom complet</label>
                                        <input type="text" name="full_name" required
                                            class="w-full px-4 py-3 bg-gray-800 border-2 border-gray-700 text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300">
                                    </div>
                                    <div>
                                        <label class="block text-gray-300 font-medium mb-2">Téléphone</label>
                                        <input type="tel" name="phone" required
                                            class="w-full px-4 py-3 bg-gray-800 border-2 border-gray-700 text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300">
                                    </div>
                                    <div>
                                        <label class="block text-gray-300 font-medium mb-2">Email</label>
                                        <input type="email" name="email" required
                                            class="w-full px-4 py-3 bg-gray-800 border-2 border-gray-700 text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300">
                                    </div>
                                    <div>
                                        <label class="block text-gray-300 font-medium mb-2">CNI/Passport</label>
                                        <input type="text" name="id_number" required
                                            class="w-full px-4 py-3 bg-gray-800 border-2 border-gray-700 text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300">
                                    </div>
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="mb-8">
                                <h3 class="text-2xl font-bold mb-4 text-white flex items-center">
                                    <div class="w-1 h-8 bg-gradient-to-b from-green-500 to-green-600 rounded-full mr-3"></div>
                                    Message au propriétaire
                                </h3>
                                <div class="bg-gray-700 p-6 rounded-xl shadow-inner">
                                    <textarea name="message" rows="4"
                                        class="w-full px-4 py-3 bg-gray-800 border-2 border-gray-700 text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300"
                                        placeholder="Exprimez vos attentes ou questions..."></textarea>
                                </div>
                            </div>

                            <!-- Type de contrat -->
                            <div class="mb-8">
                                <h3 class="text-2xl font-bold mb-4 text-white flex items-center">
                                    <div class="w-1 h-8 bg-gradient-to-b from-green-500 to-green-600 rounded-full mr-3"></div>
                                    Type de contrat
                                </h3>
                                <div class="bg-gray-700 p-6 rounded-xl shadow-inner grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <label class="flex items-center space-x-4 p-4 border-2 border-gray-600 rounded-lg cursor-pointer hover:border-green-400 transition-all has-[:checked]:border-green-500">
                                        <input type="radio" name="contract_type" value="standard" class="h-5 w-5 text-green-600" checked>
                                        <div>
                                            <span class="block font-bold text-white">STANDARD</span>
                                            <span class="block text-sm text-gray-400">1 an renouvelable</span>
                                        </div>
                                    </label>
                                    
                                    <label class="flex items-center space-x-4 p-4 border-2 border-gray-600 rounded-lg cursor-pointer hover:border-green-400 transition-all has-[:checked]:border-green-500">
                                        <input type="radio" name="contract_type" value="long_term" class="h-5 w-5 text-green-600">
                                        <div>
                                            <span class="block font-bold text-white">LONG TERME</span>
                                            <span class="block text-sm text-gray-400">3-5 ans avec option</span>
                                        </div>
                                    </label>
                                    
                                    <label class="flex items-center space-x-4 p-4 border-2 border-gray-600 rounded-lg cursor-pointer hover:border-green-400 transition-all has-[:checked]:border-green-500">
                                        <input type="radio" name="contract_type" value="short_term" class="h-5 w-5 text-green-600">
                                        <div>
                                            <span class="block font-bold text-white">COURT TERME</span>
                                            <span class="block text-sm text-gray-400">3-6 mois</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Méthode de paiement -->
                            <div class="mb-8">
                                <h3 class="text-2xl font-bold mb-4 text-white flex items-center">
                                    <div class="w-1 h-8 bg-gradient-to-b from-green-500 to-green-600 rounded-full mr-3"></div>
                                    Méthode de paiement
                                </h3>
                                <div class="bg-gray-700 p-6 rounded-xl shadow-inner grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <label class="flex items-center space-x-4 p-4 border-2 border-gray-600 rounded-lg cursor-pointer hover:border-green-400 transition-all has-[:checked]:border-green-500">
                                        <input type="radio" name="payment_method" value="credit_card" class="h-5 w-5 text-green-600" checked>
                                        <div>
                                            <span class="block font-bold text-white">CARTE BANCAIRE</span>
                                            <span class="block text-sm text-gray-400">Visa, Mastercard</span>
                                        </div>
                                    </label>
                                    
                                    <label class="flex items-center space-x-4 p-4 border-2 border-gray-600 rounded-lg cursor-pointer hover:border-green-400 transition-all has-[:checked]:border-green-500">
                                        <input type="radio" name="payment_method" value="mobile_money" class="h-5 w-5 text-green-600">
                                        <div>
                                            <span class="block font-bold text-white">MOBILE MONEY</span>
                                            <span class="block text-sm text-gray-400">MIXX BY YAS, FLOOZ</span>
                                        </div>
                                    </label>
                                    
                                    <label class="flex items-center space-x-4 p-4 border-2 border-gray-600 rounded-lg cursor-pointer hover:border-green-400 transition-all has-[:checked]:border-green-500">
                                        <input type="radio" name="payment_method" value="international" class="h-5 w-5 text-green-600">
                                        <div>
                                            <span class="block font-bold text-white">TRANSFERT INTERNATIONAL</span>
                                            <span class="block text-sm text-gray-400">RIA, WESTERN UNION</span>
                                        </div>
                                    </label>
                                    
                                    <label class="flex items-center space-x-4 p-4 border-2 border-gray-600 rounded-lg cursor-pointer hover:border-green-400 transition-all has-[:checked]:border-green-500">
                                        <input type="radio" name="payment_method" value="cash" class="h-5 w-5 text-green-600">
                                        <div>
                                            <span class="block font-bold text-white">PAIEMENT EN ESPÈCES</span>
                                            <span class="block text-sm text-gray-400">Sur place</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Soumission -->
                            <div class="flex flex-col md:flex-row justify-between items-center gap-6 mt-8">
                                <div class="text-gray-400 text-sm">
                                    <p>En envoyant, vous acceptez nos <a href="#" class="text-green-400 hover:underline">conditions générales</a>.</p>
                                </div>
                                <button type="submit"
                                        class="bg-gradient-to-r from-green-600 to-green-800 hover:from-green-700 hover:to-green-900 text-white px-10 py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition-all duration-300 flex items-center transform hover:scale-105">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Envoyer la demande
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Sidebar avec résumé -->
                    <div class="md:col-span-1">
                        <div class="bg-gray-700 p-8 rounded-2xl sticky top-4 shadow-2xl border border-gray-600">
                            <div class="text-center mb-8">
                                <h3 class="text-2xl font-bold text-white mb-4">Résumé du bien</h3>
                                
                                <div class="bg-gray-800 rounded-2xl p-6 mb-6">
                                    <span class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-green-500">
                                        {{ $property->formatted_price }}
                                    </span>
                                    <p class="text-gray-400 mt-2 font-medium">
                                        Prix de location /mois
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-6">
                                <!-- Caractéristiques -->
                                <div class="bg-gray-800 p-6 rounded-xl">
                                    <h4 class="text-lg font-bold text-white mb-4">Caractéristiques</h4>
                                    <ul class="space-y-3">
                                        <li class="flex justify-between">
                                            <span class="text-gray-400">Type</span>
                                            <span class="font-medium text-white">{{ $property->type }}</span>
                                        </li>
                                        <li class="flex justify-between">
                                            <span class="text-gray-400">Surface</span>
                                            <span class="font-medium text-white">{{ $property->surface }} m²</span>
                                        </li>
                                        <li class="flex justify-between">
                                            <span class="text-gray-400">Chambres</span>
                                            <span class="font-medium text-white">{{ $property->rooms }}</span>
                                        </li>
                                        <li class="flex justify-between">
                                            <span class="text-gray-400">Localisation</span>
                                            <span class="font-medium text-white">{{ $property->location }}</span>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Référent -->
                                @if($property->referent)
                                <div class="bg-gray-800 p-6 rounded-xl border border-gray-700">
                                    <h4 class="text-lg font-bold text-white mb-4 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        Référent
                                    </h4>
                                    <div class="flex items-center">
                                        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-full w-12 h-12 flex items-center justify-center text-white font-bold mr-4">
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        Contacter le référent
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de choix d'envoi -->
    <div id="sendChoiceModal" class="fixed inset-0 bg-black bg-opacity-70 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen">
            <div class="bg-gray-800 rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl border border-gray-700 transform transition-all duration-300 scale-95 opacity-0">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-white">Envoyer la demande</h3>
                    <button id="closeModal" class="text-gray-400 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <p class="text-gray-300 mb-6">Comment souhaitez-vous envoyer votre demande de location ?</p>
                
                <div class="space-y-4">
                    <button id="sendWhatsApp" class="w-full bg-green-600 hover:bg-green-700 text-white px-6 py-4 rounded-xl font-bold flex items-center justify-center transition-all duration-300 transform hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        Envoyer via WhatsApp
                    </button>
                    
                    <button id="sendEmail" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-4 rounded-xl font-bold flex items-center justify-center transition-all duration-300 transform hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Envoyer par Email
                    </button>
                    
                    <button id="sendBoth" class="w-full bg-gradient-to-r from-blue-600 to-green-600 hover:from-blue-700 hover:to-green-700 text-white px-6 py-4 rounded-xl font-bold flex items-center justify-center transition-all duration-300 transform hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                        </svg>
                        Envoyer les deux
                    </button>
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
        
        #sendChoiceModal .bg-gray-800 {
            animation: modalEnter 0.3s forwards;
        }
        
        @keyframes modalEnter {
            to {
                transform: scale(1);
                opacity: 1;
            }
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
                    btn.classList.toggle('from-green-500', i === index);
                    btn.classList.toggle('to-green-600', i === index);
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

            // Gestion du formulaire avec choix d'envoi
            document.getElementById('rentForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Afficher le modal de choix
                const modal = document.getElementById('sendChoiceModal');
                const modalContent = modal.querySelector('.bg-gray-800');
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modalContent.style.opacity = '1';
                    modalContent.style.transform = 'scale(1)';
                }, 10);
                
                // Stocker les données du formulaire
                const formData = new FormData(this);
                const data = Object.fromEntries(formData.entries());
                
                // Préparer les données pour l'envoi
                const title = "{{ $property->titre }}";
                const price = "{{ $property->formatted_price }}";
                const location = "{{ $property->location }}";
                const images = @json($property->images->pluck('image_path'));
                
                const message = `NOUVELLE DEMANDE DE LOCATION :

🏡 PROPRIÉTÉ: ${title}
📍 LOCALISATION: ${location}
💰 PRIX: ${price}/mois

👤 CLIENT:
- NOM: ${data.full_name}
- TÉLÉPHONE: ${data.phone}
- EMAIL: ${data.email}
- CNI/PASSPORT: ${data.id_number}

📝 MESSAGE: ${data.message || 'Aucun message'}

📄 TYPE DE CONTRAT: ${data.contract_type.toUpperCase().replace('_', ' ')}
💳 MÉTHODE DE PAIEMENT: ${data.payment_method.toUpperCase().replace('_', ' ')}`;
                
                // Gestion des boutons du modal
                document.getElementById('sendWhatsApp').addEventListener('click', function() {
                    const encodedMessage = encodeURIComponent(message);
                    window.open(`https://wa.me/22893873463?text=${encodedMessage}`, '_blank');
                    submitForm();
                });
                
                document.getElementById('sendEmail').addEventListener('click', function() {
                    const subject = encodeURIComponent(`Demande de location pour ${title}`);
                    const body = encodeURIComponent(message);
                    window.open(`mailto:{{ $property->referent->email ?? 'contact@example.com' }}?subject=${subject}&body=${body}`, '_blank');
                    submitForm();
                });
                
                document.getElementById('sendBoth').addEventListener('click', function() {
                    const encodedMessage = encodeURIComponent(message);
                    window.open(`https://wa.me/22893873463?text=${encodedMessage}`, '_blank');
                    
                    const subject = encodeURIComponent(`Demande de location pour ${title}`);
                    const body = encodeURIComponent(message);
                    window.open(`mailto:{{ $property->referent->email ?? 'contact@example.com' }}?subject=${subject}&body=${body}`, '_blank');
                    
                    submitForm();
                });
                
                document.getElementById('closeModal').addEventListener('click', function() {
                    modalContent.style.opacity = '0';
                    modalContent.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        modal.classList.add('hidden');
                    }, 300);
                });
                
                function submitForm() {
                    // Soumettre le formulaire après un délai
                    setTimeout(() => {
                        document.getElementById('rentForm').submit();
                    }, 1000);
                    
                    // Fermer le modal
                    modalContent.style.opacity = '0';
                    modalContent.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        modal.classList.add('hidden');
                    }, 300);
                }
            });
        });
    </script>
</x-app-layout>