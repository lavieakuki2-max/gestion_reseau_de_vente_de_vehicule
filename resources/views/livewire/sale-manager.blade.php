<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Gestion des Ventes') }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            
            @if (session()->has('message'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('message') }}</span>
                </div>
            @endif

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-gray-800">Demandes d'achat</h3>
                <button wire:click="create" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Nouvelle Vente
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Référence</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Véhicule</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Client</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Prix Final</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Statut</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-4 border-b border-gray-200 text-sm font-mono text-gray-700">#VTE-{{ str_pad($sale->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">
                                <div class="font-bold">{{ $sale->vehicle->marque ?? '?' }} {{ $sale->vehicle->modele ?? '?' }}</div>
                                <div class="text-xs text-gray-500">{{ $sale->vehicle->immatriculation ?? '' }}</div>
                            </td>
                            <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">
                                <div class="font-semibold">{{ $sale->customer->nom ?? 'N/A' }} {{ $sale->customer->prenom ?? '' }}</div>
                            </td>
                            <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">
                                <div>{{ \Carbon\Carbon::parse($sale->date_transaction)->format('d/m/Y') }}</div>
                            </td>
                            <td class="py-2 px-4 border-b border-gray-200 text-sm font-bold text-gray-700">{{ number_format($sale->prix_final, 0, ',', ' ') }}$</td>
                            <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($sale->statut === 'payee') bg-green-100 text-green-800 
                                    @elseif($sale->statut === 'confirmee') bg-purple-100 text-purple-800 
                                    @elseif($sale->statut === 'annulee') bg-red-100 text-red-800 
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ str_replace('_', ' ', ucfirst($sale->statut)) }}
                                </span>
                            </td>
                            <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">
                                <div class="flex items-center gap-2">
                                    <button wire:click="edit({{ $sale->id }})" class="text-blue-600 hover:text-blue-900">Gérer</button>
                                    
                                    @if($sale->customer->telephone)
                                        @php
                                            $phone = preg_replace('/[^0-9]/', '', $sale->customer->telephone);
                                            $message = "Bonjour " . $sale->customer->prenom . ", je vous contacte de la part d'AutoDrive concernant votre demande d'achat du véhicule " . $sale->vehicle->marque . " " . $sale->vehicle->modele . ".";
                                        @endphp
                                        <a href="https://wa.me/{{ $phone }}?text={{ urlencode($message) }}" target="_blank" title="Contacter sur WhatsApp" class="text-green-600 hover:text-green-900 bg-green-50 p-1 rounded-full">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.38 0 0 5.38 0 12.031c0 2.645.827 5.119 2.378 7.228l-1.611 5.922 6.035-1.583A11.96 11.96 0 0012.031 24c6.649 0 12.031-5.381 12.031-12.031S18.68 0 12.031 0zm0 22.016c-2.183 0-4.24-.555-6.046-1.536l-.433-.235-3.513.921.942-3.418-.261-.418A9.974 9.974 0 011.984 12.03c0-5.539 4.507-10.046 10.046-10.046s10.047 4.507 10.047 10.046-4.508 10.046-10.046 10.046zm5.518-7.533c-.302-.151-1.792-.885-2.069-.986-.276-.101-.478-.151-.679.151-.201.302-.781.986-.957 1.187-.176.201-.352.226-.654.075-1.666-.827-2.73-1.662-3.791-3.26-.111-.167-.013-.263.136-.411.136-.135.302-.352.453-.528.151-.176.201-.302.302-.503.1-.201.05-.377-.025-.528-.075-.151-.679-1.636-.931-2.239-.245-.589-.494-.509-.679-.519-.176-.009-.377-.011-.578-.011-.201 0-.528.075-.805.377-.276.302-1.056 1.031-1.056 2.515s1.082 2.917 1.233 3.118c.151.201 2.127 3.245 5.152 4.551 2.033.876 2.802.946 3.844.795 1.139-.166 3.504-1.433 3.994-2.822.49-1.389.49-2.58.34-2.822-.152-.242-.553-.393-.855-.544z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-4 px-4 text-center text-gray-500">Aucune vente enregistrée.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                {{ $sales->links() }}
            </div>

            <!-- Modal Component -->
            @if($isModalOpen)
            <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    
                    <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
                        <form wire:submit.prevent="store">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                                    {{ $sale_id ? 'Modifier / Gérer la Vente' : 'Nouvelle Vente' }}
                                </h3>
                                
                                @if($errorMessage)
                                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                        {{ $errorMessage }}
                                    </div>
                                @endif
                                
                                <div class="grid grid-cols-1 gap-4">
                                    @if(!$sale_id)
                                    <div class="mb-2">
                                        <label for="vehicle_id" class="block text-sm font-medium text-gray-700">Véhicule</label>
                                        <select wire:model="vehicle_id" id="vehicle_id" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                            <option value="">Sélectionnez un véhicule disponible...</option>
                                            @foreach($vehicles as $veh)
                                                <option value="{{ $veh->id }}">{{ $veh->marque }} {{ $veh->modele }} ({{ $veh->immatriculation }}) - {{ number_format($veh->prix_vente, 0, ',', ' ') }}$</option>
                                            @endforeach
                                        </select>
                                        @error('vehicle_id') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="customer_id" class="block text-sm font-medium text-gray-700">Client</label>
                                        <select wire:model="customer_id" id="customer_id" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                            <option value="">Sélectionnez un client...</option>
                                            @foreach($customers as $cus)
                                                <option value="{{ $cus->id }}">{{ $cus->nom }} {{ $cus->prenom }}</option>
                                            @endforeach
                                        </select>
                                        @error('customer_id') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                    </div>
                                    @endif

                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="mb-2">
                                            <label for="date_transaction" class="block text-sm font-medium text-gray-700">Date</label>
                                            <input type="date" wire:model="date_transaction" id="date_transaction" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                            @error('date_transaction') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="mb-2">
                                            <label for="prix_final" class="block text-sm font-medium text-gray-700">Prix final ($)</label>
                                            <input type="number" step="0.01" wire:model="prix_final" id="prix_final" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                            @error('prix_final') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <label for="statut" class="block text-sm font-medium text-gray-700">Statut</label>
                                        <select wire:model="statut" id="statut" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                            <option value="en_attente">En attente</option>
                                            <option value="confirmee">Confirmée</option>
                                            <option value="payee">Payée / Conclue</option>
                                            <option value="annulee">Annulée</option>
                                        </select>
                                        <p class="text-xs text-gray-500 mt-1">Passer à Confirmée ou Payée changera le statut du véhicule à "Vendu".</p>
                                    </div>

                                    <div class="mb-2">
                                        <label for="mode_paiement" class="block text-sm font-medium text-gray-700">Mode de paiement (Optionnel)</label>
                                        <select wire:model="mode_paiement" id="mode_paiement" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                            <option value="">Sélectionner...</option>
                                            <option value="cash">Espèces</option>
                                            <option value="virement">Virement Bancaire</option>
                                            <option value="cheque">Chèque</option>
                                            <option value="mobile_money">Mobile Money</option>
                                        </select>
                                    </div>

                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                                    {{ $sale_id ? 'Mettre à jour' : 'Créer la vente' }}
                                </button>
                                <button type="button" wire:click="closeModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                    Annuler
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
