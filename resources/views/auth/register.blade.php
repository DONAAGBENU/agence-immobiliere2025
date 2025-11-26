<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Immobilier Premium</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Styles de base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=870&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.85) 0%, rgba(168, 85, 247, 0.85) 100%);
            z-index: 0;
        }
        
        /* Images flottantes */
        .floating-image {
            position: absolute;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            z-index: 1;
            transition: transform 0.5s ease, box-shadow 0.5s ease;
            border: 3px solid white;
        }
        
        .floating-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .floating-image:nth-child(1) {
            width: 200px;
            height: 140px;
            top: 10%;
            left: 5%;
            animation: float1 15s infinite ease-in-out;
        }
        
        .floating-image:nth-child(2) {
            width: 180px;
            height: 180px;
            top: 15%;
            right: 5%;
            animation: float2 18s infinite ease-in-out;
        }
        
        .floating-image:nth-child(3) {
            width: 220px;
            height: 150px;
            bottom: 15%;
            left: 8%;
            animation: float3 20s infinite ease-in-out;
        }
        
        .floating-image:nth-child(4) {
            width: 190px;
            height: 190px;
            bottom: 10%;
            right: 7%;
            animation: float4 16s infinite ease-in-out;
        }
        
        .floating-image:hover {
            transform: scale(1.08) rotate(3deg);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.4);
            z-index: 2;
        }
        
        @keyframes float1 {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-25px) rotate(3deg); }
        }
        
        @keyframes float2 {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(30px) rotate(-4deg); }
        }
        
        @keyframes float3 {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        @keyframes float4 {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(25px) rotate(-3deg); }
        }
        
        /* Conteneur principal */
        .register-container {
            display: flex;
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            z-index: 10;
            position: relative;
        }
        
        /* Section de gauche avec le formulaire */
        .register-form-section {
            flex: 1.2;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        /* Section de droite avec les images */
        .register-image-section {
            flex: 0.8;
            position: relative;
            display: flex;
            overflow: hidden;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }
        
        .image-slider {
            width: 100%;
            height: 100%;
            position: relative;
        }
        
        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease;
            background-size: cover;
            background-position: center;
        }
        
        .slide.active {
            opacity: 1;
        }
        
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.6) 0%, rgba(168, 85, 247, 0.6) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: white;
            text-align: center;
        }
        
        .overlay h2 {
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .overlay p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 300px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }
        
        /* Logo */
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: #6366f1;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        
        .logo span {
            color: #a855f7;
        }
        
        /* Titre du formulaire */
        .form-title {
            margin-bottom: 30px;
        }
        
        .form-title h2 {
            font-size: 28px;
            color: #1e293b;
            font-weight: 700;
        }
        
        .form-title p {
            color: #64748b;
            margin-top: 10px;
            font-size: 16px;
        }
        
        /* Styles des champs de formulaire */
        .input-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .input-label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
            font-size: 16px;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 42px;
            color: #64748b;
        }
        
        .text-input {
            width: 100%;
            padding: 14px 14px 14px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .text-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        
        .input-error {
            color: #ef4444;
            font-size: 14px;
            margin-top: 8px;
            display: flex;
            align-items: center;
        }
        
        /* Bouton d'inscription */
        .primary-button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            margin-top: 10px;
        }
        
        .primary-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.5);
        }
        
        /* Liens */
        .register-links {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-top: 20px;
        }
        
        .login-link {
            color: #6366f1;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.2s;
            display: flex;
            align-items: center;
        }
        
        .login-link i {
            margin-right: 8px;
        }
        
        .login-link:hover {
            color: #4f46e5;
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 900px) {
            .register-container {
                flex-direction: column;
                max-width: 500px;
            }
            
            .register-image-section {
                display: none;
            }
            
            .register-form-section {
                padding: 30px 25px;
            }
            
            .floating-image {
                display: none;
            }
        }
        
        /* Indicateurs de slide */
        .slide-indicators {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 10px;
            z-index: 20;
        }
        
        .indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .indicator.active {
            background: white;
            transform: scale(1.2);
        }
        
        /* Grille pour les champs groupés */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        @media (min-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
                gap: 20px;
            }
            
            .full-width {
                grid-column: span 2;
            }
        }
    </style>
</head>
<body>
    <!-- Images flottantes -->
    <div class="floating-image">
        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=870&q=80" alt="Maison moderne">
    </div>
    <div class="floating-image">
        <img src="https://images.unsplash.com/photo-1574362848149-11496d93a7c7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=784&q=80" alt="Appartement design">
    </div>
    <div class="floating-image">
        <img src="https://images.unsplash.com/photo-1567767292278-a4f21aa2d36e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=420&q=80" alt="Intérieur élégant">
    </div>
    <div class="floating-image">
        <img src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=580&q=80" alt="Espace de vie">
    </div>

    <div class="register-container">
        <div class="register-form-section">
            <div class="logo">
                <h1>IMMO</h1>
            </div>
            
            <div class="form-title">
                <h2>Créez votre compte</h2>
                <p>Rejoignez notre communauté et accédez à des propriétés exclusives</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-grid">
                    <!-- Name -->
                    <div class="input-group">
                        <x-input-label for="name" :value="__('Name')" class="input-label" />
                        <i class="fas fa-user input-icon"></i>
                        <x-text-input id="name" class="text-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Votre nom complet" />
                        <x-input-error :messages="$errors->get('name')" class="input-error" />
                    </div>

                    <!-- Email Address -->
                    <div class="input-group">
                        <x-input-label for="email" :value="__('Email')" class="input-label" />
                        <i class="fas fa-envelope input-icon"></i>
                        <x-text-input id="email" class="text-input" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="votre@email.com" />
                        <x-input-error :messages="$errors->get('email')" class="input-error" />
                    </div>

                    <!-- Password -->
                    <div class="input-group full-width">
                        <x-input-label for="password" :value="__('Password')" class="input-label" />
                        <i class="fas fa-lock input-icon"></i>
                        <x-text-input id="password" class="text-input"
                                type="password"
                                name="password"
                                required autocomplete="new-password" placeholder="Votre mot de passe" />
                        <x-input-error :messages="$errors->get('password')" class="input-error" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="input-group full-width">
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="input-label" />
                        <i class="fas fa-lock input-icon"></i>
                        <x-text-input id="password_confirmation" class="text-input"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" placeholder="Confirmez votre mot de passe" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="input-error" />
                    </div>
                </div>

                <button type="submit" class="primary-button">
                    <i class="fas fa-user-plus"></i> {{ __('Register') }}
                </button>

                <div class="register-links">
                    <a class="login-link" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt"></i> {{ __('Already registered?') }}
                    </a>
                </div>
            </form>
        </div>

        <div class="register-image-section">
            <div class="image-slider">
                <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=853&q=80')"></div>
                <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1600566753052-d7f2e4f2f6c6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=870&q=80')"></div>
                <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1600585154526-990dced4db0d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=870&q=80')"></div>
            </div>
            <div class="overlay">
                <h2>Rejoignez notre communauté</h2>
                <p>Accédez à des milliers de biens immobiliers exclusifs et trouvez la perle rare</p>
            </div>
            <div class="slide-indicators">
                <div class="indicator active"></div>
                <div class="indicator"></div>
                <div class="indicator"></div>
            </div>
        </div>
    </div>

    <script>
        // Script pour le slider d'images
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            const indicators = document.querySelectorAll('.indicator');
            let currentSlide = 0;
            
            function showSlide(n) {
                slides.forEach(slide => slide.classList.remove('active'));
                indicators.forEach(indicator => indicator.classList.remove('active'));
                
                currentSlide = (n + slides.length) % slides.length;
                
                slides[currentSlide].classList.add('active');
                indicators[currentSlide].classList.add('active');
            }
            
            function nextSlide() {
                showSlide(currentSlide + 1);
            }
            
            // Changement automatique toutes les 5 secondes
            setInterval(nextSlide, 5000);
            
            // Ajout des événements de clic sur les indicateurs
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    showSlide(index);
                });
            });
        });
    </script>
</body>
</html>