<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight">
            {{ __('Mon Profil') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="relative inline-block">
                    <div class="w-32 h-32 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-2xl">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                 alt="Photo de profil" 
                                 class="w-32 h-32 rounded-full object-cover">
                        @else
                            <i class="fas fa-user text-white text-4xl"></i>
                        @endif
                    </div>
                    <button onclick="document.getElementById('profile-photo').click()" 
                            class="absolute bottom-2 right-2 bg-blue-600 text-white p-2 rounded-full hover:bg-blue-700 transition-colors shadow-lg">
                        <i class="fas fa-camera"></i>
                    </button>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ Auth::user()->name }}</h1>
                <p class="text-gray-300">{{ Auth::user()->email }}</p>
                <span class="inline-block px-4 py-1 bg-purple-500/20 text-purple-300 rounded-full text-sm font-semibold mt-2">
                    {{ ucfirst(Auth::user()->role) }}
                </span>
            </div>

            <!-- Profile Photo Upload (Hidden) -->
            <form id="photo-form" action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data" class="hidden">
                @csrf
                <input type="file" id="profile-photo" name="profile_photo" accept="image/*" onchange="this.form.submit()">
            </form>

            <!-- Profile Sections -->
            <div class="space-y-6">
                <!-- Personal Information -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">Informations Personnelles</h2>
                            <p class="text-gray-300">Mettez à jour vos informations de base</p>
                        </div>
                    </div>
                    @include('profile.partials.update-profile-information-form')
                </div>

                <!-- Contact Information -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-phone text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">Informations de Contact</h2>
                            <p class="text-gray-300">Ajoutez vos coordonnées</p>
                        </div>
                    </div>
                    
                    <form method="post" action="{{ route('profile.contact') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-white mb-2">Téléphone</label>
                                <input type="tel" name="phone" id="phone" value="{{ Auth::user()->phone ?? '' }}"
                                       class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="address" class="block text-sm font-medium text-white mb-2">Adresse</label>
                                <input type="text" name="address" id="address" value="{{ Auth::user()->address ?? '' }}"
                                       class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg hover:shadow-green-500/30 transition-all duration-300">
                                <i class="fas fa-save mr-2"></i> Sauvegarder
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Password Change -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-lock text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">Sécurité</h2>
                            <p class="text-gray-300">Changez votre mot de passe</p>
                        </div>
                    </div>
                    @include('profile.partials.update-password-form')
                </div>

                <!-- Account Statistics -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-chart-bar text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">Statistiques du Compte</h2>
                            <p class="text-gray-300">Vos activités sur la plateforme</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-purple-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-home text-purple-400 text-2xl"></i>
                            </div>
                            <p class="text-gray-300 text-sm">Mes Biens</p>
                            <p class="text-white font-bold text-2xl">{{ Auth::user()->properties->count() }}</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="w-16 h-16 bg-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-calendar-alt text-blue-400 text-2xl"></i>
                            </div>
                            <p class="text-gray-300 text-sm">Membre depuis</p>
                            <p class="text-white font-bold text-lg">{{ Auth::user()->created_at->format('M Y') }}</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-star text-green-400 text-2xl"></i>
                            </div>
                            <p class="text-gray-300 text-sm">Statut</p>
                            <p class="text-white font-bold text-lg">{{ ucfirst(Auth::user()->role) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Danger Zone -->
                <div class="bg-red-500/10 backdrop-blur-lg rounded-xl p-6 border border-red-500/20">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-pink-500 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">Zone Dangereuse</h2>
                            <p class="text-gray-300">Actions irréversibles</p>
                        </div>
                    </div>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>

    <script>
    // Auto-submit photo form when file is selected
    document.getElementById('profile-photo').addEventListener('change', function() {
        this.form.submit();
    });
    </script>
</x-app-layout>