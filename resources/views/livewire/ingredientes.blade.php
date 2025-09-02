<div class="space-y-4">
    {{-- Buscador + nuevo --}}
    <div class="flex items-center justify-between">
        <flux:input wire:model.debounce.500ms="search" placeholder="Buscar ingrediente..." leading="magnifying-glass"
            class="w-full max-w-md" />

        <flux:button color="blue" icon="plus" wire:click="openModal">
            Nuevo ingrediente
        </flux:button>
    </div>

    {{-- Mensaje --}}
    @if (session('ok'))
        <flux:callout icon="check-circle" color="green">
            {{ session('ok') }}
        </flux:callout>
    @endif

    {{-- Tabla --}}
    <div class="overflow-x-auto bg-white dark:bg-neutral-900 rounded-xl shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-neutral-50 dark:bg-neutral-800">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Código</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Tipo</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ingredientes as $i)
                    <tr class="border-b border-neutral-100 dark:border-neutral-800" wire:key="ing-{{ $i->id }}">
                        <td class="p-3">{{ $i->id }}</td>
                        <td class="p-3">{{ $i->codigo_ingrediente }}</td>
                        <td class="p-3">{{ $i->nombre_ingrediente }}</td>
                        <td class="p-3">{{ $i->tipo_ingrediente ?? '—' }}</td>
                        <td class="p-3 flex gap-2">
                            <flux:button size="sm" color="amber" icon="pencil-square"
                                wire:click="edit({{ $i->id }})">
                                Editar
                            </flux:button>

                            <flux:button size="sm" color="red" icon="trash"
                                x-on:click.prevent="confirm('¿Eliminar?') || $event.stopImmediatePropagation()"
                                wire:click="delete({{ $i->id }})">
                                Eliminar
                            </flux:button>
                            <flux:button size="sm" color="neutral" icon="eye"
                                wire:click="show({{ $i->id }})">
                                Ver
                            </flux:button>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-neutral-500">Sin resultados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <livewire:ingredientes-table />

    <div>
        {{ $ingredientes->links() }}
    </div>

    {{-- Modal --}}
    <flux:modal wire:model="modalOpen" separator>
        <flux:heading class="text-lg font-semibold">
            {{ $ingredienteId ? 'Editar ingrediente' : 'Nuevo ingrediente' }}
        </flux:heading>

        <div class="space-y-4 mt-3">
            <flux:field for="codigo_ingrediente" required>
                <flux:input label="Codigo" id="codigo_ingrediente" wire:model.defer="codigo_ingrediente" />
                @error('codigo_ingrediente')
                    <flux:text color="red" size="sm">{{ $message }}</flux:text>
                @enderror
            </flux:field>

            <flux:field for="nombre_ingrediente" required>
                <flux:input label="Nombre" id="nombre_ingrediente" wire:model.defer="nombre_ingrediente" />
                @error('nombre_ingrediente')
                    <flux:text color="red" size="sm">{{ $message }}</flux:text>
                @enderror
            </flux:field>

            <flux:field for="tipo_ingrediente">
                <flux:input label="Tipo" id="tipo_ingrediente" wire:model.defer="tipo_ingrediente" />
                @error('tipo_ingrediente')
                    <flux:text color="red" size="sm">{{ $message }}</flux:text>
                @enderror
            </flux:field>
        </div>

        <div class="mt-4 flex justify-end gap-2">
            <flux:button color="neutral" wire:click="$set('modalOpen', false)">
                Cancelar
            </flux:button>
            <flux:button color="blue" icon="check" wire:click="save">
                Guardar
            </flux:button>
        </div>
    </flux:modal>

    {{-- Modal ver --}}
    <flux:modal wire:model="viewModalOpen" separator>
        <flux:heading class="text-lg font-semibold">
            Detalle del ingrediente
        </flux:heading>

        <div class="space-y-4 mt-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <flux:label>Código</flux:label>
                    <flux:text>{{ $view['codigo_ingrediente'] }}</flux:text>
                </div>

                <div class="space-y-1">
                    <flux:label>Nombre</flux:label>
                    <flux:text>{{ $view['nombre_ingrediente'] }}</flux:text>
                </div>

                <div class="space-y-1 sm:col-span-2">
                    <flux:label>Tipo</flux:label>
                    <flux:text>{{ $view['tipo_ingrediente'] }}</flux:text>
                </div>
            </div>
        </div>

        <div class="mt-4 flex justify-end">
            <flux:button color="blue" wire:click="$set('viewModalOpen', false)">
                Cerrar
            </flux:button>
        </div>
    </flux:modal>

</div>
