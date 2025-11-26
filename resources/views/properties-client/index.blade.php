<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mes Biens Immobiliers clients - Mon Apps Immo</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Styles personnalisés -->
    <style>
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            font-family: 'Figtree', sans-serif;
        }

        .overlay {
            background-color: rgba(0, 0, 0, 0.55);
            min-height: 100vh;
        }

        main {
            padding: 2rem;
        }

        .nav-link-custom {
            color: white !important;
        }

        .nav-link-custom:hover {
            color: #93c5fd !important;
        }

        /* Styles pour les notifications */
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
        
        /* Styles spécifiques à la page */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 0.75rem;
            padding: 1.5rem;
        }
        
        .property-table {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 0.75rem;
            overflow: hidden;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
        }
        
        .gradient-button {
            background: linear-gradient(to right, #8b5cf6, #ec4899);
            transition: all 0.3s ease;
        }
        
        .gradient-button:hover {
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.3);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="font-sans antialiased text-white">
    <div class="overlay">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white bg-opacity-80 text-gray-900 shadow">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1">
                <!-- Header -->
                <div class="bg-white/10 backdrop-blur-lg border-b border-white/20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between items-center py-6">
                            <div>
                                <h1 class="text-3xl font-bold text-white">Mes Biens Immobiliers clients</h1>
                                <p class="text-gray-300 mt-1">Gérez vos propriétés clientels</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('client.properties.create') }}" 
                                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                    <i class="fas fa-plus mr-2"></i> Créer un bien
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <!-- Statistics Cards -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="flex items-center">
                                <div class="p-3 bg-purple-500/20 rounded-lg">
                                    <i class="fas fa-home text-purple-400 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-gray-300 text-sm">Total Biens</p>
                                    <p class="text-2xl font-bold text-white">{{ $properties->count() }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="flex items-center">
                                <div class="p-3 bg-green-500/20 rounded-lg">
                                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-gray-300 text-sm">Disponibles</p>
                                    <p class="text-2xl font-bold text-white">{{ $properties->where('status', 'available')->count() }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="flex items-center">
                                <div class="p-3 bg-yellow-500/20 rounded-lg">
                                    <i class="fas fa-clock text-yellow-400 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-gray-300 text-sm">En Attente</p>
                                    <p class="text-2xl font-bold text-white">{{ $properties->where('status', 'pending')->count() }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="flex items-center">
                                <div class="p-3 bg-red-500/20 rounded-lg">
                                    <i class="fas fa-times-circle text-red-400 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-gray-300 text-sm">Vendus/Loués</p>
                                    <p class="text-2xl font-bold text-white">{{ $properties->where('status', 'sold')->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Properties Table -->
                    @if($properties->count() > 0)
                        <div class="property-table">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-white/20">
                                    <thead class="bg-purple-600 text-white">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Titre</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Type</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Prix</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10">
                                        @foreach($properties as $property)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $property->titre }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $property->type }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-purple-400">{{ number_format($property->prix) }} FCFA</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <a href="{{ route('client.properties.show', $property) }}" class="text-blue-400 hover:text-blue-300 transition-colors mr-3">
                                                    <i class="fas fa-eye mr-1"></i> Voir
                                                </a>
                                                <a href="{{ route('client.properties.edit', $property) }}" class="text-purple-400 hover:text-purple-300 transition-colors">
                                                    <i class="fas fa-edit mr-1"></i> Modifier
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="w-24 h-24 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-home text-white text-3xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2">Aucun bien ajouté</h3>
                            <p class="text-gray-300 mb-6">Commencez par ajouter votre premier bien immobilier</p>
                            <a href="{{ route('client.properties.create') }}" 
                               class="gradient-button text-white px-8 py-3 rounded-lg font-semibold inline-block">
                                <i class="fas fa-plus mr-2"></i>
                                Ajouter mon premier bien
                            </a>
                        </div>
                    @endif
                </div>
            </main>
        </div>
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
        });
    </script>
</body>
</html>