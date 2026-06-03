<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AutoDrive - Annonces de véhicules</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { 
            font-family: 'Open Sans', Arial, sans-serif; 
            background-color: #f1f3f5; 
            color: #333;
        }
        
        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .logo-text {
            color: #d32f2f; /* Rouge vif classique pour les petites annonces */
            font-size: 24px;
            font-weight: 800;
            text-transform: uppercase;
        }
        
        .search-container {
            background-color: #1976d2; /* Bleu classique */
            padding: 20px 0;
        }

        .search-box {
            display: flex;
            background: white;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .search-input {
            border: none;
            padding: 12px 16px;
            flex-grow: 1;
            outline: none;
        }

        .search-btn {
            background-color: #f57c00; /* Orange classique CTA */
            color: white;
            border: none;
            padding: 0 24px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .cat-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        .cat-link {
            background: white;
            border: 1px solid #ccc;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            color: #444;
            text-decoration: none;
            font-weight: 600;
        }
        .cat-link:hover, .cat-link.active {
            background: #e3f2fd;
            border-color: #1976d2;
            color: #1976d2;
        }

        .ad-card {
            background: white;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid #ddd;
            transition: box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
        }
        .ad-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .ad-image-wrapper {
            position: relative;
            width: 100%;
            height: 180px;
            background-color: #eee;
        }
        .ad-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .ad-price {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .ad-content {
            padding: 12px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .ad-category {
            font-size: 11px;
            color: #1976d2;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        
        .ad-title {
            font-size: 14px;
            font-weight: 700;
            color: #1976d2;
            margin-bottom: 6px;
            text-transform: uppercase;
            line-height: 1.3;
        }
        .ad-card:hover .ad-title {
            text-decoration: underline;
        }
        
        .ad-desc {
            font-size: 13px;
            color: #555;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .ad-footer {
            margin-top: auto;
            font-size: 12px;
            color: #777;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="top-navbar">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="/" class="logo-text hidden sm:block">{{ \App\Models\Setting::get('site_name', 'AUTODRIVE') }}</a>
                <a href="/" class="logo-text sm:hidden text-lg">AD</a>
            </div>
            
            <nav class="flex gap-4 items-center text-sm font-semibold">
                <a href="#" class="hidden md:block text-gray-600 hover:text-blue-600">Accueil</a>
                
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-blue-600 bg-blue-50 px-3 py-1 rounded">Tableau de bord</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600">Connexion</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-1.5 rounded-md hover:bg-blue-700 transition duration-150">Créer un compte</a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    @livewire('vehicle-listing')

        <!-- App Download Section -->
        <div class="mt-12 bg-white border border-gray-200 rounded p-6 flex flex-col md:flex-row items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Accédez à toutes les annonces depuis votre smartphone.</h3>
                <p class="text-gray-600 text-sm mt-1">Plus rapide, plus pratique !</p>
            </div>
            <a href="#" class="mt-4 md:mt-0">
                <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" class="h-12">
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 py-10 mt-12">
        <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h4 class="text-white font-bold mb-4">Liens rapides</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">Accueil</a></li>
                    <li><a href="#" class="hover:text-white">Assistance</a></li>
                    <li><a href="#" class="hover:text-white">Règles de confidentialité</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Contact</h4>
                <ul class="space-y-2 text-sm">
                    <li>Email: info@autodrive.com</li>
                    <li>Téléphone: +243 800 000 000</li>
                    <li><a href="{{ route('login') }}" class="hover:text-white">admin</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Télécharger l'app</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">Télécharger sur Google Play</a></li>
                    <li><a href="#" class="hover:text-white">Télécharger sur App Store</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-6xl mx-auto px-4 mt-8 pt-4 border-t border-gray-700 text-sm text-center text-gray-500">
            © {{ date('Y') }} AutoDrive. Tous droits réservés.
        </div>
    </footer>

</body>
</html>
