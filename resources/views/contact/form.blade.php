@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                🏠 Intéressé par cette propriété ?
            </h1>
            <p class="text-xl text-gray-600">
                Remplissez le formulaire ci-dessous et nous vous contacterons rapidement !
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Informations de la propriété -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">📋 Détails de la propriété</h2>
                
                <div class="space-y-6">
                    <!-- Image principale -->
                    @if($property->images->count() > 0)
                    <div class="relative h-64 rounded-xl overflow-hidden">
                        <img src="{{ asset('storage/' . $property->images->first()->path) }}" 
                             alt="{{ $property->titre }}"
                             class="w-full h-full object-cover">
                        <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full shadow-lg">
                            <span class="text-lg font-bold text-green-600">{{ $property->formatted_price }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Informations -->
                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-gray-900">{{ $property->titre }}</h3>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl">📍</span>
                                <span class="text-gray-700">{{ $property->location }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl">🏘️</span>
                                <span class="text-gray-700">{{ $property->type }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl">📏</span>
                                <span class="text-gray-700">{{ $property->surface }}m²</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl">🛏️</span>
                                <span class="text-gray-700">{{ $property->rooms }} chambres</span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-700">{{ $property->description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulaire de contact -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">📝 Votre demande</h2>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('contact.submit', $property->id) }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Informations personnelles -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">👤 Vos informations</h3>
                        
                        <div>
                            <label for="nom_client" class="block text-sm font-medium text-gray-700 mb-2">
                                Nom complet *
                            </label>
                            <input type="text" name="nom_client" id="nom_client" required
                                   value="{{ old('nom_client') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('nom_client')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="telephone_client" class="block text-sm font-medium text-gray-700 mb-2">
                                    Téléphone *
                                </label>
                                <input type="tel" name="telephone_client" id="telephone_client" required
                                       value="{{ old('telephone_client') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('telephone_client')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email_client" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email *
                                </label>
                                <input type="email" name="email_client" id="email_client" required
                                       value="{{ old('email_client') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('email_client')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Type de demande -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">🎯 Type de demande</h3>
                        
                        <div class="grid grid-cols-3 gap-4">
                            <label class="relative">
                                <input type="radio" name="type_demande" value="location" 
                                       {{ old('type_demande') == 'location' ? 'checked' : '' }} class="sr-only">
                                <div class="border-2 border-gray-200 rounded-lg p-4 text-center cursor-pointer hover:border-blue-500 transition-colors">
                                    <span class="text-2xl">🏠</span>
                                    <p class="font-medium mt-2">Location</p>
                                </div>
                            </label>
                            
                            <label class="relative">
                                <input type="radio" name="type_demande" value="achat" 
                                       {{ old('type_demande') == 'achat' ? 'checked' : '' }} class="sr-only">
                                <div class="border-2 border-gray-200 rounded-lg p-4 text-center cursor-pointer hover:border-blue-500 transition-colors">
                                    <span class="text-2xl">💰</span>
                                    <p class="font-medium mt-2">Achat</p>
                                </div>
                            </label>
                            
                            <label class="relative">
                                <input type="radio" name="type_demande" value="visite" 
                                       {{ old('type_demande') == 'visite' ? 'checked' : '' }} class="sr-only">
                                <div class="border-2 border-gray-200 rounded-lg p-4 text-center cursor-pointer hover:border-blue-500 transition-colors">
                                    <span class="text-2xl">👁️</span>
                                    <p class="font-medium mt-2">Visite</p>
                                </div>
                            </label>
                        </div>
                        @error('type_demande')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mode de contact -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">📞 Comment souhaitez-vous être contacté ?</h3>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <label class="relative">
                                <input type="radio" name="mode_contact" value="email" 
                                       {{ old('mode_contact') == 'email' ? 'checked' : '' }} class="sr-only">
                                <div class="border-2 border-gray-200 rounded-lg p-4 text-center cursor-pointer hover:border-blue-500 transition-colors">
                                    <span class="text-2xl">📧</span>
                                    <p class="font-medium mt-2">Email</p>
                                </div>
                            </label>
                            
                            <label class="relative">
                                <input type="radio" name="mode_contact" value="whatsapp" 
                                       {{ old('mode_contact') == 'whatsapp' ? 'checked' : '' }} class="sr-only">
                                <div class="border-2 border-gray-200 rounded-lg p-4 text-center cursor-pointer hover:border-blue-500 transition-colors">
                                    <span class="text-2xl">💬</span>
                                    <p class="font-medium mt-2">WhatsApp</p>
                                </div>
                            </label>
                        </div>
                        @error('mode_contact')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mode de paiement -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">💳 Mode de paiement préféré</h3>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <label class="relative">
                                <input type="radio" name="mode_paiement_prefere" value="yas" 
                                       {{ old('mode_paiement_prefere') == 'yas' ? 'checked' : '' }} class="sr-only">
                                <div class="border-2 border-gray-200 rounded-lg p-4 text-center cursor-pointer hover:border-blue-500 transition-colors">
                                    <span class="text-2xl">💰</span>
                                    <p class="font-medium mt-2">Yas</p>
                                </div>
                            </label>
                            
                            <label class="relative">
                                <input type="radio" name="mode_paiement_prefere" value="flooz" 
                                       {{ old('mode_paiement_prefere') == 'flooz' ? 'checked' : '' }} class="sr-only">
                                <div class="border-2 border-gray-200 rounded-lg p-4 text-center cursor-pointer hover:border-blue-500 transition-colors">
                                    <span class="text-2xl">📱</span>
                                    <p class="font-medium mt-2">Flooz</p>
                                </div>
                            </label>
                            
                            <label class="relative">
                                <input type="radio" name="mode_paiement_prefere" value="especes" 
                                       {{ old('mode_paiement_prefere') == 'especes' ? 'checked' : '' }} class="sr-only">
                                <div class="border-2 border-gray-200 rounded-lg p-4 text-center cursor-pointer hover:border-blue-500 transition-colors">
                                    <span class="text-2xl">💵</span>
                                    <p class="font-medium mt-2">Espèces</p>
                                </div>
                            </label>
                            
                            <label class="relative">
                                <input type="radio" name="mode_paiement_prefere" value="bancaire" 
                                       {{ old('mode_paiement_prefere') == 'bancaire' ? 'checked' : '' }} class="sr-only">
                                <div class="border-2 border-gray-200 rounded-lg p-4 text-center cursor-pointer hover:border-blue-500 transition-colors">
                                    <span class="text-2xl">🏦</span>
                                    <p class="font-medium mt-2">Bancaire</p>
                                </div>
                            </label>
                        </div>
                        @error('mode_paiement_prefere')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Budget et urgence -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="budget_client" class="block text-sm font-medium text-gray-700 mb-2">
                                Budget (FCFA)
                            </label>
                            <input type="number" name="budget_client" id="budget_client"
                                   value="{{ old('budget_client') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="urgence" class="block text-sm font-medium text-gray-700 mb-2">
                                Niveau d'urgence
                            </label>
                            <select name="urgence" id="urgence" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="faible" {{ old('urgence') == 'faible' ? 'selected' : '' }}>Faible</option>
                                <option value="moyenne" {{ old('urgence') == 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                                <option value="elevee" {{ old('urgence') == 'elevee' ? 'selected' : '' }}>Élevée</option>
                            </select>
                        </div>
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                            Message (optionnel)
                        </label>
                        <textarea name="message" id="message" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="Décrivez vos besoins, questions ou préférences...">{{ old('message') }}</textarea>
                    </div>

                    <!-- Bouton d'envoi -->
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-4 px-6 rounded-lg hover:from-blue-700 hover:to-indigo-700 transform hover:scale-105 transition-all duration-200 shadow-lg">
                        🚀 Envoyer ma demande
                    </button>
                </form>

                <!-- Liens rapides -->
                <div class="mt-8 pt-8 border-t border-gray-200">
                    <p class="text-center text-gray-600 mb-4">Ou contactez-nous directement :</p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('contact.whatsapp', $property->id) }}" 
                           class="flex items-center justify-center space-x-2 bg-green-500 text-white py-3 px-4 rounded-lg hover:bg-green-600 transition-colors">
                            <span class="text-xl">💬</span>
                            <span>WhatsApp</span>
                        </a>
                        
                        <a href="mailto:herve0391@gmail.com?subject=Demande pour {{ $property->titre }}" 
                           class="flex items-center justify-center space-x-2 bg-blue-500 text-white py-3 px-4 rounded-lg hover:bg-blue-600 transition-colors">
                            <span class="text-xl">📧</span>
                            <span>Email</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Amélioration de l'interface utilisateur
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des boutons radio stylisés
    const radioGroups = document.querySelectorAll('input[type="radio"]');
    radioGroups.forEach(radio => {
        radio.addEventListener('change', function() {
            // Retirer la sélection précédente dans le même groupe
            const name = this.name;
            const group = document.querySelectorAll(`input[name="${name}"]`);
            group.forEach(r => {
                const parent = r.parentElement.querySelector('div');
                parent.classList.remove('border-blue-500', 'bg-blue-50');
                parent.classList.add('border-gray-200');
            });
            
            // Ajouter la sélection actuelle
            const parent = this.parentElement.querySelector('div');
            parent.classList.remove('border-gray-200');
            parent.classList.add('border-blue-500', 'bg-blue-50');
        });
    });
});
</script>
@endsection 