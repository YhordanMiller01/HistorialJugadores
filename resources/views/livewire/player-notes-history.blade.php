<div class="space-y-6">
    {{-- Add Note Form (only visible if user has permission) --}}
    @if($this->canCreateNote)
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Agregar Nueva Nota</h3>
                <form wire:submit="saveNote">
                    <div class="mb-4">
                        <label for="noteContent" class="block text-sm font-medium text-gray-700 mb-2">
                            Contenido de la Nota
                        </label>
                        <textarea
                            id="noteContent"
                            wire:model="noteContent"
                            rows="4"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('noteContent') border-red-500 @enderror"
                            placeholder="Escribe una observación sobre el jugador..."
                            maxlength="{{ $this->maxNoteLength }}"
                        ></textarea>
                        <div class="mt-2 flex justify-between items-center">
                            <p class="text-sm text-gray-500">
                                {{ strlen($noteContent) }} / {{ $this->maxNoteLength }}
                            </p>
                            @error('noteContent')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button 
                            type="submit" 
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-50"
                            wire:loading.attr="disabled"
                        >
                            <span wire:loading.remove wire:target="saveNote">Guardar Nota</span>
                            <span wire:loading wire:target="saveNote" class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Guardando...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Notes Table with Rappasoft --}}
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Historial de Notas</h3>
            <livewire:player-notes-table :player="$player" />
        </div>
    </div>

    {{-- Success Toast Notification --}}
    @script
    <script>
        $wire.on('note-saved', () => {
            const toast = document.getElementById('success-toast');
            if (toast) {
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 3000);
            }
        });
    </script>
    @endscript
    
    <div id="success-toast" class="hidden fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2 transition-all duration-300">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
        </svg>
        <span>Nota guardada exitosamente</span>
    </div>
</div>
