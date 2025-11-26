@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white">Modifier le bien</h1>
                    <p class="text-gray-300 mt-1">{{ $property->title }}</p>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('client.properties.show', $property) }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-eye mr-2"></i> Voir
                    </a>
                    <a href="{{ route('client.properties.index') }}" 
                       class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i> Retour
                    </a>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white/10 backdrop-blur-lg rounded-xl p-8 border border-white/20">
            <form action="{{ route('client.properties.update', $property) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Titre -->
                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-medium text-white mb-2">Titre du bien *</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $property->title) }}" required
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        @error('title')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-white mb-2">Description *</label>
                        <textarea name="description" id="description" rows="4" required
                                  class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('description', $property->description) }}</textarea>
                        @error('description')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Adresse -->
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-white mb-2">Adresse *</label>
                        <input type="text" name="address" id="address" value="{{ old('address', $property->address) }}" required
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        @error('address')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Prix -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-white mb-2">Prix (FCFA) *</label>
                        <input type="number" name="price" id="price" value="{{ old('price', $property->price) }}" required min="0"
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        @error('price')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-white mb-2">Type *</label>
                        <select name="type" id="type" required
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Sélectionner un type</option>
                            <option value="Villa" {{ old('type', $property->type) == 'Villa' ? 'selected' : '' }}>Villa</option>
                            <option value="Appartement" {{ old('type', $property->type) == 'Appartement' ? 'selected' : '' }}>Appartement</option>
                            <option value="Maison" {{ old('type', $property->type) == 'Maison' ? 'selected' : '' }}>Maison</option>
                            <option value="Terrain" {{ old('type', $property->type) == 'Terrain' ? 'selected' : '' }}>Terrain</option>
                            <option value="Bureau" {{ old('type', $property->type) == 'Bureau' ? 'selected' : '' }}>Bureau</option>
                            <option value="Commerce" {{ old('type', $property->type) == 'Commerce' ? 'selected' : '' }}>Commerce</option>
                        </select>
                        @error('type')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Chambres -->
                    <div>
                        <label for="bedrooms" class="block text-sm font-medium text-white mb-2">Nombre de chambres</label>
                        <input type="number" name="bedrooms" id="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" min="0"
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        @error('bedrooms')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Salles de bain -->
                    <div>
                        <label for="bathrooms" class="block text-sm font-medium text-white mb-2">Nombre de salles de bain</label>
                        <input type="number" name="bathrooms" id="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" min="0"
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        @error('bathrooms')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Surface -->
                    <div>
                        <label for="area" class="block text-sm font-medium text-white mb-2">Surface (m²) *</label>
                        <input type="number" name="area" id="area" value="{{ old('area', $property->area) }}" required min="0"
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        @error('area')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Statut -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-white mb-2">Statut *</label>
                        <select name="status" id="status" required
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Disponible</option>
                            <option value="pending" {{ old('status', $property->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="sold" {{ old('status', $property->status) == 'sold' ? 'selected' : '' }}>Vendu/Loué</option>
                        </select>
                        @error('status')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Images existantes -->
                    @if($property->images->count() > 0)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-white mb-2">Images actuelles</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                                @foreach($property->images as $image)
                                    <div class="relative">
                                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                                             alt="Image" 
                                             class="w-full h-24 object-cover rounded-lg">
                                        <button type="button" 
                                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600"
                                                onclick="deleteImage({{ $image->id }})">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Nouvelles Images -->
                    <div class="md:col-span-2">
                        <label for="images" class="block text-sm font-medium text-white mb-2">Ajouter de nouvelles images</label>
                        <input type="file" name="images[]" id="images" multiple accept="image/*"
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <p class="text-gray-400 text-sm mt-1">Vous pouvez sélectionner plusieurs images</p>
                        @error('images')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8 flex justify-end">
                    <button type="submit" 
                            class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg hover:shadow-purple-500/30 transition-all duration-300">
                        <i class="fas fa-save mr-2"></i>
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function deleteImage(imageId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette image ?')) {
        fetch(`/client/properties/images/${imageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression de l\'image');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la suppression de l\'image');
        });
    }
}
</script>
@endsection
