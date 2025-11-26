<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMMO - Excellence Immobilière</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'float-slow': 'float-slow 6s ease-in-out infinite',
                        'float-medium': 'float-medium 5s ease-in-out infinite',
                        'float-fast': 'float-fast 4s ease-in-out infinite',
                        'spin-slow': 'spin-slow 20s linear infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        'float-slow': {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-15px)' },
                        },
                        'float-medium': {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        'float-fast': {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        'spin-slow': {
                            from: { transform: 'translate(-50%, -50%) rotate(0deg)' },
                            to: { transform: 'translate(-50%, -50%) rotate(360deg)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            overflow-x: hidden;
        }
        
        .hero-title {
            font-family: 'Playfair Display', serif;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #22d3ee 0%, #3b82f6 50%, #6366f1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .property-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .property-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }
        
        .floating-element {
            animation: float-slow 6s ease-in-out infinite;
        }
        
        .floating-element:nth-child(2) {
            animation-delay: 2s;
        }
        
        .floating-element:nth-child(3) {
            animation-delay: 4s;
        }
        
        .parallax-bg {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .shine-effect {
            position: relative;
            overflow: hidden;
        }
        
        .shine-effect::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(30deg);
            animation: shine 6s infinite linear;
        }
        
        @keyframes shine {
            0% {
                transform: translateX(-100%) rotate(30deg);
            }
            100% {
                transform: translateX(100%) rotate(30deg);
            }
        }
        
        .typed-cursor {
            opacity: 1;
            animation: blink 0.7s infinite;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass-effect py-4 px-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="text-2xl font-bold gradient-text">IMMO</div>
            <div class="hidden md:flex space-x-8">
                <a href="#" class="text-white hover:text-cyan-400 transition-colors">Accueil</a>
                <a href="#" class="text-white hover:text-cyan-400 transition-colors">Propriétés</a>
                <a href="#" class="text-white hover:text-cyan-400 transition-colors">Services</a>
                <a href="#" class="text-white hover:text-cyan-400 transition-colors">À propos</a>
                <a href="#" class="text-white hover:text-cyan-400 transition-colors">Contact</a>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="text-white hover:text-cyan-400 transition-colors">Connexion</a>
                <a href="{{ route('register') }}" class="bg-gradient-to-r from-cyan-500 to-blue-500 text-white px-6 py-2 rounded-full hover:shadow-lg hover:shadow-cyan-500/30 transition-all">Inscription</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-72 h-72 bg-cyan-500/20 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-purple-500/10 rounded-full blur-3xl animate-spin-slow"></div>
        </div>

        <!-- Floating Villas -->
        <div class="absolute left-5 md:left-20 w-64 h-64 md:w-80 md:h-80 floating-element z-10">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c" 
                 class="w-full h-full object-cover rounded-2xl shadow-2xl transform hover:scale-105 transition-transform duration-500 glass-effect"
                 style="clip-path: polygon(0 0, 100% 0, 90% 100%, 10% 100%)"
                 alt="Luxury Villa">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent rounded-2xl"></div>
            <div class="absolute bottom-6 left-6 text-white">
                <p class="text-sm opacity-80">Villa de Luxe</p>
                <p class="text-lg font-bold">2.5M FCFA</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="relative z-20 text-center px-4 max-w-4xl mx-auto">
            <h1 class="hero-title text-5xl md:text-7xl font-extrabold mb-6 gradient-text animate-float-medium">
                Bienvenue sur<br>
                <span class="text-6xl md:text-8xl">IMMO</span>
            </h1>
            
            <p class="text-xl md:text-2xl text-gray-100 mb-10 animate-float-slow delay-1000">
                L'<span class="text-cyan-300 font-semibold animate-float-fast" id="typed-text">excellence</span><span class="typed-cursor">|</span> immobilière réinventée
            </p>
            
            <div class="animate-float-medium delay-1500 space-y-4">
                <a href="{{ route('start') }}" 
                   class="relative inline-block px-12 py-4 text-lg font-bold text-white rounded-full bg-gradient-to-r from-cyan-600 to-blue-500 shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 shine-effect">
                   <span class="relative z-10">TROUVEZ VOTRE MAISON DE RÊVE</span>
                </a>
                
                <div class="animate-float-medium delay-2000">
                    <a href="{{ route('client.properties.index') }}" 
                       class="relative inline-block px-8 py-3 text-base font-semibold text-white rounded-full bg-gradient-to-r from-purple-600 to-pink-500 shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 shine-effect">
                       <span class="relative z-10">DES BIENS SOUS MA GESTION</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Villa -->
        <div class="absolute right-5 md:right-20 w-64 h-64 md:w-80 md:h-80 floating-element z-10" style="animation-delay: 3s;">
            <img src="https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6" 
                 class="w-full h-full object-cover rounded-2xl shadow-2xl transform hover:scale-105 transition-transform duration-500 glass-effect"
                 style="clip-path: polygon(10% 0, 90% 0, 100% 100%, 0% 100%)"
                 alt="Modern Penthouse">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent rounded-2xl"></div>
            <div class="absolute bottom-6 right-6 text-white text-right">
                <p class="text-sm opacity-80">Penthouse Vue Mer</p>
                <p class="text-lg font-bold">3.2M FCFA</p>
            </div>
        </div>

        <!-- Floating Elements -->
        <div class="absolute top-20 right-20 glass-effect rounded-2xl p-4 floating-element">
            <div class="flex items-center space-x-2 text-white">
                <i class="fas fa-star text-yellow-400"></i>
                <span class="font-semibold">4.9/5</span>
            </div>
            <p class="text-sm text-white/80">Note clients</p>
        </div>

        <div class="absolute bottom-20 left-20 glass-effect rounded-2xl p-4 floating-element" style="animation-delay: 2s;">
            <div class="flex items-center space-x-2 text-white">
                <i class="fas fa-users text-cyan-400"></i>
                <span class="font-semibold">500+</span>
            </div>
            <p class="text-sm text-white/80">Clients satisfaits</p>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 px-6 relative">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center group">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-2xl mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-home text-white text-xl"></i>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold gradient-text mb-2">
                        500+
                    </div>
                    <p class="text-white/80 font-medium">Propriétés Vendues</p>
                </div>
                
                <div class="text-center group">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-2xl mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-star text-white text-xl"></i>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold gradient-text mb-2">
                        98%
                    </div>
                    <p class="text-white/80 font-medium">Clients Satisfaits</p>
                </div>
                
                <div class="text-center group">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-2xl mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-calendar-alt text-white text-xl"></i>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold gradient-text mb-2">
                        15
                    </div>
                    <p class="text-white/80 font-medium">Années d'Expérience</p>
                </div>
                
                <div class="text-center group">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-2xl mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-chart-line text-white text-xl"></i>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold gradient-text mb-2">
                        50M€
                    </div>
                    <p class="text-white/80 font-medium">Volume de Ventes</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Properties -->
    <section class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold gradient-text mb-4">
                    Propriétés d'Exception
                </h2>
                <p class="text-xl text-white/80">Découvrez notre sélection exclusive</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="property-card group relative glass-effect rounded-3xl overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800" 
                            alt="Villa Moderne de Luxe"
                            class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700"
                        />
                        <div class="absolute top-4 right-4">
                            <button class="p-2 glass-effect rounded-full text-white hover:bg-red-500 transition-colors">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center text-cyan-400 mb-2">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            <span class="text-sm">Nice, France</span>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Villa Moderne de Luxe</h3>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-2xl font-bold gradient-text">
                                2,500,000 FCFA   
                            </span>
                        </div>
                        <div class="flex items-center space-x-4 text-white/60 text-sm">
                            <span><i class="fas fa-bed mr-1"></i> 5 chambres</span>
                            <span><i class="fas fa-bath mr-1"></i> 4 sdb</span>
                        </div>
                    </div>
                </div>
                
                <div class="property-card group relative glass-effect rounded-3xl overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?w=800" 
                            alt="Penthouse Vue Mer"
                            class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700"
                        />
                        <div class="absolute top-4 right-4">
                            <button class="p-2 glass-effect rounded-full text-white hover:bg-red-500 transition-colors">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center text-cyan-400 mb-2">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            <span class="text-sm">Cannes, France</span>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Penthouse Vue Mer</h3>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-2xl font-bold gradient-text">
                                3,200,000 FCFA
                            </span>
                        </div>
                        <div class="flex items-center space-x-4 text-white/60 text-sm">
                            <span><i class="fas fa-bed mr-1"></i> 4 chambres</span>
                            <span><i class="fas fa-bath mr-1"></i> 3 sdb</span>
                        </div>
                    </div>
                </div>
                
                <div class="property-card group relative glass-effect rounded-3xl overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800" 
                            alt="Château Historique"
                            class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700"
                        />
                        <div class="absolute top-4 right-4">
                            <button class="p-2 glass-effect rounded-full text-white hover:bg-red-500 transition-colors">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center text-cyan-400 mb-2">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            <span class="text-sm">Bordeaux, France</span>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Château Historique</h3>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-2xl font-bold gradient-text">
                                5,800,000 FCFA
                            </span>
                        </div>
                        <div class="flex items-center space-x-4 text-white/60 text-sm">
                            <span><i class="fas fa-bed mr-1"></i> 8 chambres</span>
                            <span><i class="fas fa-bath mr-1"></i> 6 sdb</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <div class="glass-effect rounded-3xl p-8 md:p-12 border border-white/20">
                <h2 class="text-4xl md:text-5xl font-bold gradient-text mb-6">
                    Prêt à trouver votre propriété de rêve ?
                </h2>
                <p class="text-xl text-white/80 mb-8">
                    Rejoignez des centaines de clients satisfaits et découvrez l'excellence immobilière
                </p>
                
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full text-white font-bold text-lg hover:shadow-2xl hover:shadow-cyan-500/50 hover:scale-105 transition-all duration-300 shine-effect">
                        COMMENCER MA RECHERCHE
                    </a>
                    <button class="px-8 py-4 border-2 border-white/30 rounded-full text-white font-semibold hover:bg-white/10 transition-all duration-300 flex items-center justify-center">
                        <i class="fas fa-phone-alt mr-2"></i>
                        NOUS APPELER
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-16 px-6 border-t border-white/10">
        <div class="max-w-6xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="text-3xl font-bold gradient-text mb-4">
                        IMMO
                    </div>
                    <p class="text-white/60">L'excellence immobilière depuis 15 ans</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold text-white mb-4">Services</h3>
                    <ul class="space-y-2 text-white/60">
                        <li>Vente de propriétés</li>
                        <li>Location de luxe</li>
                        <li>Conseils en investissement</li>
                        <li>Gestion de patrimoine</li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold text-white mb-4">Contact</h3>
                    <div class="space-y-2 text-white/60">
                        <div class="flex items-center">
                            <i class="fas fa-phone-alt mr-2"></i>
                            <span>+228 93873463</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-envelope mr-2"></i>
                            <span>herve0391@gmail.com</span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold text-white mb-4">Suivez-nous</h3>
                    <div class="flex space-x-4">
                        <div class="w-10 h-10 glass-effect rounded-full flex items-center justify-center hover:bg-cyan-500 transition-colors cursor-pointer">
                            <i class="fab fa-facebook-f"></i>
                        </div>
                        <div class="w-10 h-10 glass-effect rounded-full flex items-center justify-center hover:bg-cyan-500 transition-colors cursor-pointer">
                            <i class="fab fa-linkedin-in"></i>
                        </div>
                        <div class="w-10 h-10 glass-effect rounded-full flex items-center justify-center hover:bg-cyan-500 transition-colors cursor-pointer">
                            <i class="fab fa-instagram"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-white/10 mt-8 pt-8 text-center text-white/60">
                <p>&copy; 2025 IMMO. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Typing animation
        document.addEventListener('DOMContentLoaded', function() {
            const words = ['excellence', 'luxe', 'prestige', 'qualité', 'élégance'];
            let wordIndex = 0;
            let charIndex = 0;
            let isDeleting = false;
            const typingSpeed = 100;
            const deleteSpeed = 50;
            const pauseTime = 1500;
            
            function type() {
                const currentWord = words[wordIndex];
                const typedElement = document.getElementById('typed-text');
                
                if (isDeleting) {
                    // Delete characters
                    typedElement.textContent = currentWord.substring(0, charIndex - 1);
                    charIndex--;
                } else {
                    // Type characters
                    typedElement.textContent = currentWord.substring(0, charIndex + 1);
                    charIndex++;
                }
                
                // Determine next action
                if (!isDeleting && charIndex === currentWord.length) {
                    // Pause at end of word
                    isDeleting = true;
                    setTimeout(type, pauseTime);
                } else if (isDeleting && charIndex === 0) {
                    // Move to next word
                    isDeleting = false;
                    wordIndex = (wordIndex + 1) % words.length;
                    setTimeout(type, typingSpeed);
                } else {
                    // Continue typing or deleting
                    setTimeout(type, isDeleting ? deleteSpeed : typingSpeed);
                }
            }
            
            // Start typing animation
            setTimeout(type, 1000);
        });
    </script>
</body>
</html>