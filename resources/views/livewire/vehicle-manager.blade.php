<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Gestion des Véhicules') }}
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
                <h3 class="text-lg font-bold text-gray-800">Liste des Véhicules</h3>
                <button wire:click="create" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Ajouter un Véhicule
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Véhicule</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Immatriculation</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Statut</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Prix Loc.</th>
                            <th class="py-2 px-4 border-b border-gray-200 bg-gray-50 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicles as $vehicle)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">{{ $vehicle->id }}</td>
                            <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">
                                <div class="font-bold">{{ $vehicle->marque }} {{ $vehicle->modele }}</div>
                                <div class="text-xs text-gray-500">{{ $vehicle->category->nom ?? 'N/A' }} • {{ $vehicle->annee }}</div>
                            </td>
                            <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">{{ $vehicle->immatriculation }}</td>
                            <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($vehicle->statut === 'disponible') bg-green-100 text-green-800 
                                    @elseif($vehicle->statut === 'loue') bg-blue-100 text-blue-800 
                                    @elseif($vehicle->statut === 'maintenance') bg-red-100 text-red-800 
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($vehicle->statut) }}
                                </span>
                            </td>
                            <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">{{ number_format($vehicle->prix_location, 0) }}$</td>
                            <td class="py-2 px-4 border-b border-gray-200 text-center text-sm">
                                <button wire:click="edit({{ $vehicle->id }})" class="text-blue-600 hover:text-blue-900 mx-1">Éditer</button>
                                <button wire:click="delete({{ $vehicle->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer ce véhicule ?" class="text-red-600 hover:text-red-900 mx-1">Supprimer</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                {{ $vehicles->links() }}
            </div>

            <!-- Modal Component -->
            @if($isModalOpen)
            <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <!-- Background overlay -->
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

                    <!-- Modal panel -->
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    
                    <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                        <form wire:submit.prevent="store">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                                    {{ $vehicle_id ? 'Modifier le Véhicule' : 'Ajouter un Véhicule' }}
                                </h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="mb-2">
                                        <label for="marque" class="block text-sm font-medium text-gray-700">Marque</label>
                                        <input type="text" wire:model="marque" id="marque" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                        @error('marque') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="modele" class="block text-sm font-medium text-gray-700">Modèle</label>
                                        <input type="text" wire:model="modele" id="modele" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                        @error('modele') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="category_id" class="block text-sm font-medium text-gray-700">Catégorie</label>
                                        <select wire:model="category_id" id="category_id" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                            <option value="">Sélectionnez...</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->nom }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="annee" class="block text-sm font-medium text-gray-700">Année</label>
                                        <input type="number" wire:model="annee" id="annee" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                        @error('annee') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="immatriculation" class="block text-sm font-medium text-gray-700">Immatriculation</label>
                                        <input type="text" wire:model="immatriculation" id="immatriculation" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                        @error('immatriculation') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="prix_location" class="block text-sm font-medium text-gray-700">Prix Location (/jour)</label>
                                        <input type="number" step="0.01" wire:model="prix_location" id="prix_location" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                        @error('prix_location') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="prix_vente" class="block text-sm font-medium text-gray-700">Prix Vente (optionnel)</label>
                                        <input type="number" step="0.01" wire:model="prix_vente" id="prix_vente" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                    </div>
                                    <div class="mb-2">
                                        <label for="statut" class="block text-sm font-medium text-gray-700">Statut</label>
                                        <select wire:model="statut" id="statut" class="mt-1 border-gray-300 rounded-md shadow-sm w-full">
                                            <option value="disponible">Disponible</option>
                                            <option value="loue">Loué</option>
                                            <option value="vendu">Vendu</option>
                                            <option value="maintenance">En Maintenance</option>
                                        </select>
                                    </div>
                                    <div class="mb-2 col-span-2">
                                        <label for="new_images" class="block text-sm font-medium text-gray-700">Photos du véhicule (jusqu'à 5)</label>
                                        <input type="file" wire:model="new_images" id="new_images" multiple accept="image/*" class="mt-1 border-gray-300 rounded-md shadow-sm w-full py-2">
                                        
                                        @if($new_images)
                                            <div class="mt-2 text-sm text-green-600">{{ count($new_images) }} image(s) prête(s) à être téléchargée(s).</div>
                                        @endif
                                        
                                        @if(!empty($existing_images))
                                            <div class="mt-2 text-sm text-gray-500">
                                                Galerie actuelle : 
                                                <div class="flex gap-2 mt-2">
                                                    @foreach($existing_images as $img)
                                                        <img src="{{ $img }}" class="h-16 w-16 object-cover rounded shadow-sm border border-gray-200">
                                                    @endforeach
                                                </div>
                                            </div>
                                        @elseif($image_principale)
                                            <div class="mt-2 text-sm text-gray-500">Image principale : <img src="{{ $image_principale }}" class="h-16 mt-1 rounded"></div>
                                        @endif

                                        @error('new_images') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                        @error('new_images.*') <span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                        
                                        <!-- Keep hidden input for existing image URL/path if any -->
                                        <input type="hidden" wire:model="image_principale">
                                    </div>
                                    <div class="mb-2 col-span-2 flex items-center">
                                        <input type="checkbox" wire:model="est_neuf" id="est_neuf" class="border-gray-300 rounded text-blue-600 shadow-sm">
                                        <label for="est_neuf" class="ml-2 block text-sm text-gray-900">Véhicule Neuf</label>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                                    Enregistrer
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
