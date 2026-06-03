<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Centre de Notifications') }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Vos notifications</h3>
                    <button wire:click="markAllAsRead" class="text-sm text-blue-600 hover:underline">Tout marquer comme lu</button>
                </div>

                <div class="space-y-4">
                    @forelse($notifications as $notification)
                        <div class="p-4 rounded-lg border {{ $notification->read_at ? 'bg-gray-50 border-gray-100' : 'bg-blue-50 border-blue-100' }} flex justify-between items-center">
                            <div class="flex items-start gap-4">
                                <div class="p-2 rounded-full {{ $notification->data['type'] == 'location' ? 'bg-blue-100 text-blue-600' : ($notification->data['type'] == 'alerte_fin' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600') }}">
                                    @if($notification->data['type'] == 'location')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    @elseif($notification->data['type'] == 'alerte_fin')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $notification->data['message'] }}</p>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Client: <span class="font-medium">{{ $notification->data['client_nom'] }}</span> | 
                                        Véhicule: <span class="font-medium">{{ $notification->data['vehicule'] }}</span>
                                    </p>
                                    <p class="text-xs text-gray-500 mt-2">{{ $notification->created_at->translatedFormat('d F Y à H:i') }} ({{ $notification->created_at->diffForHumans() }})</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <button wire:click="readAndRedirect('{{ $notification->id }}', '{{ $notification->data['url'] }}')" class="inline-flex items-center px-3 py-1 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none transition ease-in-out duration-150">
                                    Voir
                                </button>
                                @if(!$notification->read_at)
                                    <button wire:click="markAsRead('{{ $notification->id }}')" class="text-gray-400 hover:text-gray-600" title="Marquer comme lu">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </button>
                                @endif
                                <button wire:click="deleteNotification('{{ $notification->id }}')" class="text-red-400 hover:text-red-600" title="Supprimer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune notification</h3>
                            <p class="mt-1 text-sm text-gray-500">Vous n'avez pas encore reçu de demande.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
