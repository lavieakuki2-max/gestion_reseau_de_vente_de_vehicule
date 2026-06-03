<div class="relative w-full max-w-lg mx-auto" x-data="{ open: false }">
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        <input 
            wire:model.live.debounce.300ms="query" 
            @focus="open = true"
            @click.away="open = false"
            type="text" 
            class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-gray-50 placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-150 ease-in-out" 
            placeholder="Recherche globale (Véhicules, Clients, Locations...)"
        >
    </div>

    @if(!empty($results) && ($results['vehicles']->count() > 0 || $results['rentals']->count() > 0 || $results['customers']->count() > 0))
        <div x-show="open" class="absolute z-50 mt-1 w-full bg-white shadow-xl rounded-md border border-gray-100 overflow-hidden" style="display: none;">
            
            @if($results['vehicles']->count() > 0)
                <div class="px-4 py-2 bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">Véhicules</div>
                @foreach($results['vehicles'] as $vehicle)
                    <a href="{{ route('vehicles', ['search' => $vehicle->immatriculation]) }}" class="block px-4 py-2 hover:bg-blue-50 transition border-b border-gray-50 last:border-0">
                        <div class="text-sm font-semibold text-gray-800">{{ $vehicle->marque }} {{ $vehicle->modele }}</div>
                        <div class="text-xs text-gray-500">Immat: {{ $vehicle->immatriculation }} | Statut: {{ $vehicle->statut }}</div>
                    </a>
                @endforeach
            @endif

            @if($results['rentals']->count() > 0)
                <div class="px-4 py-2 bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100 border-t border-gray-100">Locations</div>
                @foreach($results['rentals'] as $rental)
                    <a href="{{ route('rentals') }}" class="block px-4 py-2 hover:bg-blue-50 transition border-b border-gray-50 last:border-0">
                        <div class="text-sm font-semibold text-gray-800">{{ $rental->customer->nom }} - {{ $rental->vehicle->modele }}</div>
                        <div class="text-xs text-gray-500">Statut: {{ $rental->statut }} | Total: {{ number_format($rental->prix_total, 0) }}$</div>
                    </a>
                @endforeach
            @endif

            @if($results['customers']->count() > 0)
                <div class="px-4 py-2 bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100 border-t border-gray-100">Clients</div>
                @foreach($results['customers'] as $customer)
                    <a href="{{ route('rentals') }}" class="block px-4 py-2 hover:bg-blue-50 transition border-b border-gray-50 last:border-0">
                        <div class="text-sm font-semibold text-gray-800">{{ $customer->prenom }} {{ $customer->nom }}</div>
                        <div class="text-xs text-gray-500">Tél: {{ $customer->telephone }}</div>
                    </a>
                @endforeach
            @endif

        </div>
    @elseif($query != '' && strlen($query) >= 2)
        <div x-show="open" class="absolute z-50 mt-1 w-full bg-white shadow-lg rounded-md border border-gray-100 p-4 text-center text-sm text-gray-500" style="display: none;">
            Aucun résultat pour "{{ $query }}"
        </div>
    @endif
</div>
