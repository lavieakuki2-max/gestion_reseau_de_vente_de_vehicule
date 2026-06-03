<div class="mt-12 bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
        <h3 class="text-xl font-bold text-gray-800">Avis des clients</h3>
        <div class="flex items-center gap-2">
            <div class="flex text-yellow-400">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 {{ $i <= $averageRating ? 'fill-current' : 'text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                @endfor
            </div>
            <span class="text-sm font-bold text-gray-700">({{ number_format($averageRating, 1) }}/5)</span>
        </div>
    </div>

    <div class="p-6">
        @auth
            <div class="mb-8 p-4 bg-blue-50 rounded-lg border border-blue-100">
                <h4 class="font-bold text-blue-800 mb-2">Laissez votre avis</h4>
                <form wire:submit.prevent="submitReview">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Votre note</label>
                        <div class="flex gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" wire:click="$set('note', {{ $i }})" class="focus:outline-none transition-transform hover:scale-110">
                                    <svg class="w-8 h-8 {{ $i <= $note ? 'text-yellow-400 fill-current' : 'text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                </button>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Votre commentaire</label>
                        <textarea wire:model="commentaire" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Racontez-nous votre expérience avec ce véhicule..."></textarea>
                        @error('commentaire') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-between items-center">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-150 shadow-md">
                            Publier l'avis
                        </button>
                        @if($successMessage)
                            <span class="text-green-600 text-sm font-medium flex items-center gap-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                {{ $successMessage }}
                            </span>
                        @endif
                    </div>
                </form>
            </div>
        @else
            <div class="mb-8 p-6 text-center bg-gray-50 rounded-lg border border-dashed border-gray-300">
                <p class="text-gray-600 mb-4">Vous avez déjà loué ce véhicule ? Connectez-vous pour partager votre avis !</p>
                <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Se connecter
                </a>
            </div>
        @endauth

        <div class="space-y-6">
            @forelse($reviews as $review)
                <div class="flex gap-4 p-4 rounded-lg hover:bg-gray-50 transition duration-150 border-b border-gray-50 last:border-0">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-lg">
                            {{ substr($review->user->name, 0, 1) }}
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-center mb-1">
                            <h5 class="font-bold text-gray-900">{{ $review->user->name }}</h5>
                            <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex text-yellow-400 mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $review->note ? 'fill-current' : 'text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                            @endfor
                        </div>
                        <p class="text-gray-700 text-sm italic leading-relaxed">
                            "{{ $review->commentaire }}"
                        </p>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    Aucun avis pour le moment. Soyez le premier à donner votre avis !
                </div>
            @endforelse
        </div>
    </div>
</div>
