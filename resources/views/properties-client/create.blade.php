<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ajouter un bien - IMMO</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles personnalisés -->
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --secondary-color: #f3f4f6;
            --text-color: #374151;
            --border-color: #e5e7eb;
        }
        
        body {
            font-family: 'Figtree', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: var(--text-color);
        }
        
        .header-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .card-shadow {
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.3);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #6366f1);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-hover), #4f46e5);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-secondary:hover {
            background: linear-gradient(135deg, #4b5563, #374151);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(75, 85, 99, 0.4);
        }
        
        .input-field {
            transition: all 0.3s ease;
            border: 2px solid var(--border-color);
            background: rgba(255, 255, 255, 0.9);
        }
        
        .input-field:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
            background: white;
            transform: translateY(-1px);
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            color: white;
            font-weight: 500;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification.success {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        
        .notification.error {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        
        .notification.warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        
        /* Styles pour la prévisualisation d'images */
        #imagePreviews {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        #imagePreviews .relative {
            position: relative;
        }
        
        #imagePreviews img {
            height: 6rem;
            width: 100%;
            object-fit: cover;
            border-radius: 0.5rem;
            border: 1px solid var(--border-color);
        }
        
        #imagePreviews .group:hover .bg-opacity-0 {
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        #imagePreviews .opacity-0 {
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        #imagePreviews .group:hover .opacity-0 {
            opacity: 1;
        }
        
        #imagePreviews button {
            position: absolute;
            top: -0.5rem;
            right: -0.5rem;
            background-color: #ef4444;
            color: white;
            border-radius: 50%;
            width: 1.25rem;
            height: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        #imagePreviews .group:hover button {
            opacity: 1;
        }
        
        .file-input {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .file-input input[type=file] {
            position: absolute;
            left: -9999px;
        }
        
        .file-input-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            border: 2px dashed #d1d5db;
            border-radius: 0.5rem;
            background: rgba(249, 250, 251, 0.8);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .file-input-label:hover {
            border-color: var(--primary-color);
            background: rgba(249, 250, 251, 1);
            transform: translateY(-2px);
        }
        
        .file-input-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .form-label {
            color: #374151;
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .form-label.required::after {
            content: " *";
            color: #ef4444;
        }

        .image-preview {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 0.5rem;
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .image-preview:hover {
            transform: scale(1.05);
            border-color: var(--primary-color);
        }
        
        .image-preview-container {
            position: relative;
            display: inline-block;
        }
        
        .image-preview-remove {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s ease;
        }
        
        .image-preview-remove:hover {
            background: #dc2626;
            transform: scale(1.1);
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="header-gradient text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="text-center">
                    <h1 class="text-4xl font-bold mb-4">
                        <i class="fas fa-home mr-3 text-yellow-300"></i>
                        Ajouter un Bien Immobilier
                    </h1>
                    <p class="text-xl text-blue-100 max-w-2xl mx-auto">
                        Créez votre annonce immobilière en quelques étapes simples. 
                        Remplissez le formulaire ci-dessous pour mettre votre bien en ligne.
                    </p>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Form Card -->
                <div class="bg-white rounded-2xl card-shadow p-8">
                    <form action="{{ route('client.properties.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Titre -->
                            <div class="md:col-span-2">
                                <label for="titre" class="form-label required">Titre du bien</label>
                                <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required
                                       class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                @error('titre')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label for="description" class="form-label required">Description</label>
                                <textarea name="description" id="description" rows="4" required
                                          class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Adresse -->
                            <div class="md:col-span-2">
                                <label for="adresse" class="form-label required">Adresse</label>
                                <input type="text" name="adresse" id="adresse" value="{{ old('adresse') }}" required
                                       class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                @error('adresse')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Prix -->
                            <div>
                                <label for="prix" class="form-label required">Prix (FCFA)</label>
                                <input type="number" name="prix" id="prix" value="{{ old('prix') }}" required min="0"
                                       class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                @error('prix')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Type -->
                            <div>
                                <label for="type" class="form-label required">Type</label>
                                <select name="type" id="type" required
                                        class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                    <option value="">Sélectionner un type</option>
                                    <option value="maison" {{ old('type') == 'maison' ? 'selected' : '' }}>Maison</option>
                                    <option value="appartement" {{ old('type') == 'appartement' ? 'selected' : '' }}>Appartement</option>
                                    <option value="villa" {{ old('type') == 'villa' ? 'selected' : '' }}>Villa</option>
                                    <option value="studio" {{ old('type') == 'studio' ? 'selected' : '' }}>Studio</option>
                                    <option value="chambre" {{ old('type') == 'chambre' ? 'selected' : '' }}>Chambre</option>
                                    <option value="loft" {{ old('type') == 'loft' ? 'selected' : '' }}>Loft</option>
                                    <option value="duplex" {{ old('type') == 'duplex' ? 'selected' : '' }}>Duplex</option>
                                    <option value="triplex" {{ old('type') == 'triplex' ? 'selected' : '' }}>Triplex</option>
                                    <option value="penthouse" {{ old('type') == 'penthouse' ? 'selected' : '' }}>Penthouse</option>
                                    <option value="chalet" {{ old('type') == 'chalet' ? 'selected' : '' }}>Chalet</option>
                                    <option value="ferme" {{ old('type') == 'ferme' ? 'selected' : '' }}>Ferme</option>
                                    <option value="entrepot" {{ old('type') == 'entrepot' ? 'selected' : '' }}>Entrepôt</option>
                                    <option value="hangar" {{ old('type') == 'hangar' ? 'selected' : '' }}>Hangar</option>
                                </select>
                                @error('type')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Transaction -->
                            <div>
                                <label for="transaction" class="form-label required">Transaction</label>
                                <select name="transaction" id="transaction" required
                                        class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                    <option value="">Sélectionnez...</option>
                                    <option value="vente" {{ old('transaction') == 'vente' ? 'selected' : '' }}>À vendre</option>
                                    <option value="location" {{ old('transaction') == 'location' ? 'selected' : '' }}>À louer</option>
                                </select>
                                @error('transaction')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Chambres -->
                            <div>
                                <label for="chambres" class="form-label">Nombre de chambres</label>
                                <input type="number" name="chambres" id="chambres" value="{{ old('chambres', 0) }}" min="0"
                                       class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                @error('chambres')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Salles de bain -->
                            <div>
                                <label for="salles_de_bain" class="form-label">Nombre de salles de bain</label>
                                <input type="number" name="salles_de_bain" id="salles_de_bain" value="{{ old('salles_de_bain', 0) }}" min="0"
                                       class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                @error('salles_de_bain')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Surface -->
                            <div>
                                <label for="surface" class="form-label required">Surface (m²)</label>
                                <input type="number" name="surface" id="surface" value="{{ old('surface') }}" required min="0"
                                       class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                @error('surface')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Statut -->
                            <div>
                                <label for="statut" class="form-label required">Statut</label>
                                <select name="statut" id="statut" required
                                        class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                    <option value="available" {{ old('statut') == 'available' ? 'selected' : '' }}>Disponible</option>
                                    <option value="pending" {{ old('statut') == 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="sold" {{ old('statut') == 'sold' ? 'selected' : '' }}>Vendu/Loué</option>
                                </select>
                                @error('statut')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Localisation -->
                            <div>
                                <label for="localisation" class="form-label required">Localisation</label>
                                <input type="text" name="localisation" id="localisation" value="{{ old('localisation') }}" required
                                       class="w-full px-4 py-3 input-field rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                @error('localisation')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Images -->
                            <div class="md:col-span-2">
                                <label class="form-label">Images du bien (max 20)</label>
                                
                                <div class="file-input">
                                    <input type="file" name="images[]" multiple accept="image/*,.jpg,.jpeg,.png,.gif,.svg,.webp,.bmp,.tiff" 
                                           id="images">
                                    <label for="images" class="file-input-label">
                                        <div class="file-input-icon">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-700">Glissez-déposez vos images ou cliquez pour parcourir</span>
                                        <span class="text-xs text-gray-500 mt-1">Formats acceptés : JPG, PNG, GIF, SVG, WEBP, BMP, TIFF</span>
                                    </label>
                                </div>
                                
                                <div id="imagePreviews" class="grid grid-cols-4 gap-2 mt-4"></div>
                                
                                @error('images')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                                @error('images.*')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-8 flex justify-between">
                            <a href="{{ route('client.properties.index') }}" class="btn-secondary text-white px-6 py-3 rounded-lg font-semibold flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Retour à la liste
                            </a>
                            <button type="submit" class="btn-primary text-white px-8 py-3 rounded-lg font-semibold flex items-center">
                                <i class="fas fa-save mr-2"></i>
                                Ajouter le bien
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <!-- Notifications -->
    @if(session('success'))
        <div id="notification" class="notification success">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div id="notification" class="notification error">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        </div>
    @endif

    @if(session('warning'))
        <div id="notification" class="notification warning">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                {{ session('warning') }}
            </div>
        </div>
    @endif

    <script>
        // Animation des notifications
        document.addEventListener('DOMContentLoaded', function() {
            const notifications = document.querySelectorAll('.notification');
            
            notifications.forEach(notification => {
                // Afficher la notification
                setTimeout(() => {
                    notification.classList.add('show');
                }, 100);

                // Masquer la notification après 5 secondes
                setTimeout(() => {
                    notification.classList.remove('show');
                    setTimeout(() => {
                        notification.remove();
                    }, 300);
                }, 5000);
            });

            // Gestion des aperçus d'images multiples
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

            // Drag and drop functionality
            const fileInputLabel = document.querySelector('.file-input-label');
            
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                fileInputLabel.addEventListener(eventName, preventDefaults, false);
            });
            
            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            ['dragenter', 'dragover'].forEach(eventName => {
                fileInputLabel.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                fileInputLabel.addEventListener(eventName, unhighlight, false);
            });
            
            function highlight() {
                fileInputLabel.classList.add('bg-blue-50');
                fileInputLabel.classList.add('border-blue-500');
            }
            
            function unhighlight() {
                fileInputLabel.classList.remove('bg-blue-50');
                fileInputLabel.classList.remove('border-blue-500');
            }
            
            fileInputLabel.addEventListener('drop', handleDrop, false);
            
            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                imageInput.files = files;
                
                // Trigger the change event manually
                const event = new Event('change');
                imageInput.dispatchEvent(event);
            }
        });
    </script>
</body>
</html>