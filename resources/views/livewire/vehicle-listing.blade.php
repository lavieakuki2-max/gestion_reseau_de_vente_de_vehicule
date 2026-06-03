<div>
    <!-- Search Area -->
    <div class="search-container">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h1 class="text-white text-xl md:text-2xl font-bold mb-4">Location, vente et réservation de véhicules - Tout au même endroit</h1>
            
            <!-- Search Form -->
            <div class="search-box relative">
                <div class="relative w-1/2">
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Que recherchez-vous ? (ex: Toyota RAV4)" class="search-input w-full border-r border-gray-200">
                    @if($search)
                        <button wire:click="$set('search', '')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    @endif
                </div>
                <select wire:model.live="category" class="search-input w-1/4 border-r border-gray-200 bg-white text-gray-600">
                    <option value="">Toutes catégories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->nom }}</option>
                    @endforeach
                </select>
                <input wire:model.live="location" type="text" placeholder="Localisation (ex: Bunia)" class="search-input w-1/4">
                <button type="button" wire:click="$refresh" class="search-btn">
                    <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Rechercher
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-6">
        
        <!-- Category Filters / Conditions -->
        <div class="cat-links">
            <button wire:click="resetFilters" class="cat-link {{ $condition === '' && $category === '' && $search === '' ? 'active' : '' }}">Tous</button>
            <button wire:click="setCondition('neuf')" class="cat-link {{ $condition === 'neuf' ? 'active' : '' }}">🚗 Véhicules Neufs</button>
            <button wire:click="setCondition('occasion')" class="cat-link {{ $condition === 'occasion' ? 'active' : '' }}">🚘 Véhicules d'Occasion</button>
            @foreach($categories as $cat)
                <button wire:click="setCategory('{{ $cat->id }}')" class="cat-link {{ $category == $cat->id ? 'active' : '' }}">{{ $cat->nom }}</button>
            @endforeach
        </div>

        <div class="flex justify-between items-center mb-4 border-b pb-2">
            <h2 class="text-xl font-bold text-gray-800">
                @if($search) Résultats pour "{{ $search }}" @else Dernières annonces @endif
            </h2>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <label for="orderBy" class="text-sm text-gray-500">Trier par :</label>
                    <select wire:model.live="orderBy" id="orderBy" class="text-sm border-gray-300 rounded-md py-1">
                        <option value="latest">Plus récents</option>
                        <option value="price_asc">Prix croissant</option>
                        <option value="price_desc">Prix décroissant</option>
                    </select>
                </div>
                <div class="text-sm text-gray-500">{{ $vehicles->total() }} véhicules trouvés</div>
            </div>
        </div>

        <!-- Ads Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse ($vehicles as $vehicle)
                <a href="{{ route('vehicle.show', $vehicle) }}" class="ad-card" wire:key="vehicle-{{ $vehicle->id }}">
                    <!-- Image -->
                    <div class="ad-image-wrapper">
                        @php
                            $firstImage = null;
                            if (!empty($vehicle->images) && is_array($vehicle->images)) {
                                $firstImage = $vehicle->images[0];
                            } elseif ($vehicle->image_principale) {
                                $firstImage = $vehicle->image_principale;
                            }
                        @endphp
                        
                        @if($firstImage)
                            <img src="{{ $firstImage }}" alt="{{ $vehicle->marque }}" class="ad-image">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-200">Sans image</div>
                        @endif
                        <div class="ad-price">{{ number_format($vehicle->prix_location, 0) }}$ / jour</div>
                    </div>
                    
                    <!-- Content -->
                    <div class="ad-content">
                        <div class="ad-category">[ {{ $vehicle->category->nom ?? 'Véhicule' }} ]</div>
                        <h3 class="ad-title">
                            {{ $vehicle->marque }} {{ $vehicle->modele }} À LOUER OU VENDRE
                        </h3>
                        <p class="ad-desc">
                            Véhicule {{ $vehicle->est_neuf ? 'neuf' : 'd\'occasion' }}, année {{ $vehicle->annee }}, disponible immédiatement. Prix d'achat: {{ number_format($vehicle->prix_vente, 0, ',', ' ') }}$...
                        </p>
                        
                        <div class="ad-footer">
                            <span class="font-semibold text-gray-800">📍 Bunia</span>
                            <span>{{ $vehicle->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-12 text-center text-gray-500 bg-white border border-gray-200 rounded">
                    Aucune annonce ne correspond à vos critères.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $vehicles->links() }}
        </div>
    </main>
</div>
