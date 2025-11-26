<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestion des Biens Immobiliers') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-blue-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <div>
                        <p class="font-medium">{{ session('success') }}</p>
                        @if(session('highlight'))
                            <p class="text-sm mt-1">Le bien #{{ session('highlight') }} a été ajouté avec succès</p>
                        @endif
                    </div>
                </div>
            @endif

            <div class="bg-indigo-50 overflow-hidden shadow-sm sm:rounded-lg border border-indigo-100">
                <div class="p-6 bg-indigo-50 border-b border-indigo-100">
                    <h2 class="text-2xl font-bold mb-6 text-indigo-800">Ajouter un nouveau bien immobilier</h2>

                    <form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <!-- Type -->
                                <div class="mb-4">
                                    <label class="block text-indigo-700 mb-2 font-medium">Type de bien</label>
                                    <select name="type" class="bg-black text-white w-full px-3 py-2 border border-indigo-200 rounded-md focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                                        <option value="maison">Maison</option>
                                        <option value="appartement">Appartement</option>
                                        <option value="villa">Villa</option>
                                        <option value="studio">Studio</option>
                                        <option value="chambre">Chambre</option>
                                        <option value="loft">Loft</option>
                                        <option value="duplex">Duplex</option>
                                        <option value="triplex">Triplex</option>
                                        <option value="penthouse">Penthouse</option>
                                        <option value="chalet">Chalet</option>
                                        <option value="ferme">Ferme</option>
                                        <option value="entrepot">Entrepôt</option>
                                        <option value="hangar">Hangar</option>
                                    </select>
                                </div>

                                <!-- Titre -->
                                <div class="mb-4">
                                    <label class="block text-indigo-700 mb-2 font-medium">Titre</label>
                                    <input type="text" name="titre" class="bg-black text-white w-full px-3 py-2 border border-indigo-200 rounded-md focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                                </div>

                                <!-- Transaction -->
                                <div class="mb-4">
                                    <label class="block text-indigo-700 mb-2 font-medium">Transaction</label>
                                    <select name="transaction" class="bg-black text-white w-full px-3 py-2 border border-indigo-200 rounded-md focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" required>
                                        <option value="">Sélectionnez...</option>
                                        <option value="vente">À vendre</option>
                                        <option value="location">À louer</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <!-- Prix -->
                                <div class="mb-4">
                                    <label class="block text-indigo-700 mb-2 font-medium">Prix (FCFA)</label>
                                    <input type="number" name="prix" class="bg-black text-white w-full px-3 py-2 border border-indigo-200 rounded-md focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                                </div>

                                <!-- Surface -->
                                <div class="mb-4">
                                    <label class="block text-indigo-700 mb-2 font-medium">Surface (m²)</label>
                                    <input type="number" name="surface" class="bg-black text-white w-full px-3 py-2 border border-indigo-200 rounded-md focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                                </div>

                                <!-- Chambres -->
                                <div class="mb-4">
                                    <label class="block text-indigo-700 mb-2 font-medium">Nombre de chambres</label>
                                    <input type="number" name="rooms" class="bg-black text-white w-full px-3 py-2 border border-indigo-200 rounded-md focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <!-- Localisation -->
                                <div class="mb-4">
                                    <label class="block text-indigo-700 mb-2 font-medium">Localisation</label>
                                    <input type="text" name="location" class="bg-black text-white w-full px-3 py-2 border border-indigo-200 rounded-md focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                                </div>
                            </div>

                            <div>
                                <!-- Images multiples améliorées -->
                                <div class="mb-4">
                                    <label class="block text-indigo-700 mb-2 font-medium">Images (max 20)</label>
                                    <input type="file" name="images[]" multiple accept="image/*,.jpg,.jpeg,.png,.gif,.svg,.webp,.bmp,.tiff" 
                                           id="images" 
                                           class="w-full px-3 py-2 border border-indigo-200 rounded-md file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200">
                                    <p class="text-sm text-gray-500 mt-1">Formats acceptés : JPG, PNG, GIF, SVG, WEBP, BMP, TIFF</p>
                                    <div id="imagePreviews" class="grid grid-cols-4 gap-2 mt-4"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label class="block text-indigo-700 mb-2 font-medium">Description</label>
                            <textarea name="description" rows="4" class="bg-black text-white w-full px-3 py-2 border border-indigo-200 rounded-md focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400"></textarea>
                        </div>

                        <!-- Boutons -->
                        <div class="flex justify-end mt-6 space-x-4">
                            <a href="{{ route('dashboard') }}" class="bg-gray-500 text-white px-6 py-2 rounded-md hover:bg-gray-600 transition duration-300">
                                Annuler
                            </a>
                            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition duration-300 flex items-center">
                                <i class="fas fa-save mr-2"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts améliorés -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const imageInput = document.getElementById('images');
            const previewContainer = document.getElementById('imagePreviews');
            
            // Fonction pour vérifier le type de fichier
            function isValidImage(file) {
                const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp', 'image/bmp', 'image/tiff'];
                return validTypes.includes(file.type);
            }

            // Gestion des aperçus d'images multiples
            imageInput.addEventListener('change', function(e) {
                previewContainer.innerHTML = '';
                
                // Vérification du nombre d'images
                if (this.files.length > 20) {
                    alert('Maximum 20 images autorisées');
                    this.value = '';
                    return;
                }
                
                // Vérification des types de fichiers
                const invalidFiles = Array.from(this.files).filter(file => !isValidImage(file));
                if (invalidFiles.length > 0) {
                    alert('Certains fichiers ne sont pas des images valides. Formats acceptés : JPG, PNG, GIF, SVG, WEBP, BMP, TIFF');
                    this.value = '';
                    return;
                }
                
                // Affichage des aperçus
                Array.from(this.files).forEach((file, index) => {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'relative group';
                        div.innerHTML = `
                            <img src="${e.target.result}" class="h-24 w-full object-cover rounded border">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                <span class="text-white text-xs bg-black bg-opacity-70 px-1 rounded">${file.name}</span>
                            </div>
                            <button type="button" class="absolute top-0 right-0 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs transform translate-x-1/2 -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                &times;
                            </button>
                        `;
                        
                        // Suppression de l'aperçu au clic
                        const removeBtn = div.querySelector('button');
                        removeBtn.addEventListener('click', (event) => {
                            event.preventDefault();
                            div.remove();
                            
                            // Créer un nouveau DataTransfer pour mettre à jour les fichiers
                            const dataTransfer = new DataTransfer();
                            Array.from(imageInput.files)
                                .filter((_, i) => i !== index)
                                .forEach(file => dataTransfer.items.add(file));
                                
                            imageInput.files = dataTransfer.files;
                        });
                        
                        previewContainer.appendChild(div);
                    };
                    
                    reader.readAsDataURL(file);
                });
            });
        });
    </script>
</x-app-layout>