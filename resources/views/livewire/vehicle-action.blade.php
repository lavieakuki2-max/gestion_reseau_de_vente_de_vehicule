<div class="bg-gray-50 p-6 rounded-lg border border-gray-200 shadow-sm mt-4">
    <h3 class="font-bold text-gray-900 mb-4 text-lg border-b pb-2">Passer à l'action</h3>

    @if($successMessage)
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <span class="block sm:inline">{{ $successMessage }}</span>
        </div>
    @elseif($errorMessage)
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <span class="block sm:inline">{{ $errorMessage }}</span>
        </div>
    @endif

    @if(!$successMessage)
        <!-- Tabs -->
        <div class="flex border-b mb-4">
            <button wire:click="setMode('louer')" class="py-2 px-4 font-semibold text-sm {{ $mode === 'louer' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                Louer
            </button>
            @if($vehicle->prix_vente)
            <button wire:click="setMode('acheter')" class="py-2 px-4 font-semibold text-sm {{ $mode === 'acheter' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                Acheter
            </button>
            @endif
        </div>

        <form wire:submit.prevent="submit">
            <!-- Personal Info -->
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Prénom *</label>
                    <input type="text" wire:model="prenom" class="w-full border-gray-300 rounded px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('prenom') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nom *</label>
                    <input type="text" wire:model="nom" class="w-full border-gray-300 rounded px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('nom') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="block text-xs font-bold text-gray-700 mb-1">Téléphone *</label>
                <input type="tel" wire:model="telephone" placeholder="Ex: +243..." class="w-full border-gray-300 rounded px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                @error('telephone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="block text-xs font-bold text-gray-700 mb-1">Email (pour le suivi)</label>
                <input type="email" wire:model="email" class="w-full border-gray-300 rounded px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Rental Dates -->
            @if($mode === 'louer')
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Du *</label>
                        <input type="date" wire:model.live="date_debut" class="w-full border-gray-300 rounded px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        @error('date_debut') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Au *</label>
                        <input type="date" wire:model.live="date_fin" class="w-full border-gray-300 rounded px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        @error('date_fin') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                @if($date_debut && $date_fin && $date_debut <= $date_fin)
                    @php
                        $start = \Carbon\Carbon::parse($date_debut);
                        $end = \Carbon\Carbon::parse($date_fin);
                        $days = $start->diffInDays($end) ?: 1;
                    @endphp
                    <div class="bg-blue-50 p-3 rounded mb-4 text-sm text-blue-800 font-semibold flex justify-between">
                        <span>Estimation ({{ $days }} jour{{ $days > 1 ? 's' : '' }})</span>
                        <span>{{ number_format($days * $vehicle->prix_location, 0) }}$</span>
                    </div>
                @endif
            @endif

            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-4 rounded shadow transition-colors flex justify-center items-center gap-2">
                <svg wire:loading wire:target="submit" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ $mode === 'louer' ? 'Demander une réservation' : 'Demander à acheter' }}
            </button>
            <p class="text-xs text-center text-gray-500 mt-2">Aucun paiement requis à cette étape.</p>
        </form>
    @endif
</div>
