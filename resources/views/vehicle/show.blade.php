<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $vehicle->marque }} {{ $vehicle->modele }} - AutoDrive</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    
    <style>
        body { font-family: 'Open Sans', Arial, sans-serif; background-color: #f1f3f5; }
        .top-navbar { background-color: #ffffff; border-bottom: 1px solid #ddd; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .logo-text { color: #d32f2f; font-size: 24px; font-weight: 800; text-transform: uppercase; }
        .gallery-main { width: 100%; height: 400px; object-fit: cover; background-color: #eee; border-radius: 4px; cursor: pointer; }
        .gallery-thumb { width: 80px; height: 60px; object-fit: cover; border-radius: 4px; cursor: pointer; border: 2px solid transparent; }
        .gallery-thumb:hover { border-color: #1976d2; opacity: 0.8; }
        .gallery-thumb.active { border-color: #d32f2f; }
        .details-box { background: white; border: 1px solid #ddd; border-radius: 4px; padding: 20px; }
        .price-tag { background: #e3f2fd; color: #1976d2; padding: 8px 16px; border-radius: 4px; font-weight: bold; font-size: 18px; display: inline-block; }
    </style>
    
    <script>
        function changeMainImage(src, thumbElement) {
            document.getElementById('mainImage').src = src;
            // Remove active class from all thumbs
            let thumbs = document.getElementsByClassName('gallery-thumb');
            for(let i=0; i<thumbs.length; i++) {
                thumbs[i].classList.remove('active');
            }
            // Add active class to clicked thumb
            thumbElement.classList.add('active');
        }
    </script>
</head>
<body class="text-gray-800 antialiased flex flex-col min-h-screen">

    <!-- Header -->
    <header class="top-navbar">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="/" class="logo-text">{{ \App\Models\Setting::get('site_name', 'AUTODRIVE') }}</a>
            <nav class="flex gap-4 items-center text-sm font-semibold">
                <a href="/" class="text-gray-600 hover:text-blue-600">Retour aux annonces</a>
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-blue-600 bg-blue-50 px-3 py-1 rounded">Mon compte</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600">Connexion</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-1.5 rounded-md hover:bg-blue-700 transition duration-150">Créer un compte</a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-8 w-full flex-grow">
        
        <div class="mb-4">
            <a href="/" class="text-blue-600 hover:underline text-sm">&larr; Retour aux résultats</a>
        </div>

        <div class="flex flex-col md:flex-row gap-6">
            
            <!-- Left Column: Gallery & Description -->
            <div class="md:w-2/3">
                <div class="details-box mb-6">
                    <!-- Title -->
                    <h1 class="text-2xl font-bold text-gray-900 mb-2 uppercase">{{ $vehicle->marque }} {{ $vehicle->modele }} - {{ $vehicle->annee }}</h1>
                    <div class="text-sm text-gray-500 mb-4">📍 Bunia • Publié aujourd'hui</div>

                    <!-- Gallery -->
                    <div class="mb-4">
                        @php
                            $images = $vehicle->images ?? [];
                            if (empty($images) && $vehicle->image_principale) {
                                $images = [$vehicle->image_principale];
                            }
                        @endphp
                        
                        @if(count($images) > 0)
                            <!-- Main Image -->
                            <img id="mainImage" src="{{ $images[0] }}" alt="{{ $vehicle->marque }}" class="gallery-main mb-3">
                            
                            <!-- Thumbnails -->
                            @if(count($images) > 1)
                                <div class="flex gap-2 overflow-x-auto pb-2">
                                    @foreach($images as $index => $img)
                                        <img src="{{ $img }}" alt="Miniature {{ $index + 1 }}" 
                                             class="gallery-thumb {{ $index === 0 ? 'active' : '' }}" 
                                             onclick="changeMainImage('{{ $img }}', this)">
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="gallery-main flex items-center justify-center text-gray-400 bg-gray-100">
                                Aucune photo disponible
                            </div>
                        @endif
                    </div>
                </div>

                <div class="details-box">
                    <h2 class="text-lg font-bold border-b pb-2 mb-4">Description</h2>
                    <p class="text-gray-700 whitespace-pre-line leading-relaxed">
                        Véhicule de type {{ $vehicle->category->nom ?? 'Auto' }}, marque {{ $vehicle->marque }}, modèle {{ $vehicle->modele }}.
                        Année de fabrication : {{ $vehicle->annee }}.
                        État : {{ $vehicle->est_neuf ? 'Neuf' : 'Occasion' }}.
                        Immatriculation : {{ $vehicle->immatriculation }}.
                        
                        Ce véhicule est actuellement {{ $vehicle->statut }} et prêt pour vous. N'hésitez pas à nous contacter pour plus de détails ou pour réserver.
                    </p>
                </div>
            </div>

            <!-- Right Column: Price & Action -->
            <div class="md:w-1/3">
                <div class="details-box sticky top-6">
                    <div class="mb-6">
                        <span class="text-xs text-gray-500 uppercase font-bold block mb-1">Prix de location</span>
                        <div class="price-tag">{{ number_format($vehicle->prix_location, 0) }}$ / jour</div>
                    </div>
                    
                    @if($vehicle->prix_vente)
                    <div class="mb-6">
                        <span class="text-xs text-gray-500 uppercase font-bold block mb-1">Prix de vente</span>
                        <div class="text-xl font-bold text-gray-800">{{ number_format($vehicle->prix_vente, 0, ',', ' ') }}$</div>
                    </div>
                    @endif

                        <a href="tel:+243813621415" class="block text-center bg-blue-600 text-white font-bold py-2 rounded hover:bg-blue-700 w-full mb-2">
                            📞 Appeler
                        </a>
                        @php
                            $whatsappNumber = str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '243813621415'));
                            $whatsappMessage = urlencode("Bonjour " . \App\Models\Setting::get('site_name', 'AutoDrive') . ", je suis intéressé par le véhicule : " . $vehicle->marque . " " . $vehicle->modele . " (Réf: AD-" . $vehicle->id . "). Est-il toujours disponible ?");
                        @endphp
                        <a href="https://wa.me/{{ $whatsappNumber }}?text={{ $whatsappMessage }}" target="_blank" class="block text-center bg-green-500 text-white font-bold py-2 rounded hover:bg-green-600 w-full transition duration-150 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.445 0 .081 5.363.079 11.969c0 2.112.551 4.173 1.597 6.011L0 24l6.193-1.623c1.776.968 3.771 1.478 5.803 1.478h.005c6.605 0 11.97-5.364 11.972-11.971a11.861 11.861 0 00-3.52-8.452"/></svg>
                            WhatsApp
                        </a>
                    </div>

                    <!-- Composant Livewire pour le formulaire d'action -->
                    <livewire:vehicle-action :vehicle="$vehicle" />

                    <div class="text-xs text-gray-500 mt-6">
                        <p class="mb-1"><strong>Référence :</strong> AD-{{ $vehicle->id }}</p>
                        <p>Signaler l'annonce</p>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Section Avis Clients -->
        <div class="mt-8">
            @livewire('vehicle-review', ['vehicle' => $vehicle])
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 py-8 mt-auto">
        <div class="max-w-6xl mx-auto px-4 text-center text-sm">
            © {{ date('Y') }} AutoDrive. Tous droits réservés.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
