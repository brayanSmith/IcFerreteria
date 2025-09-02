<div class="p-6">
    <h2 class="text-xl font-bold mb-4">Materias Primas</h2>

    <flux:modal.trigger name="materia-prima-modal">
        <flux:button>Edit profile</flux:button>
    </flux:modal.trigger>



    <table class="min-w-full bg-white border">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b cursor-pointer" wire:click="sortBy('nombre')">Nombre</th>
                <th class="py-2 px-4 border-b cursor-pointer" wire:click="sortBy('descripcion')">Descripción</th>
                <th class="py-2 px-4 border-b cursor-pointer" wire:click="sortBy('unidad_medida_id')">Unidad de Medida</th>
                <th class="py-2 px-4 border-b cursor-pointer" wire:click="sortBy('costo')">Costo</th>
                <th class="py-2 px-4 border-b cursor-pointer" wire:click="sortBy('codigo')">Código</th>
                <th class="py-2 px-4 border-b">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materias as $materia)
            <tr>
                <td class="py-2 px-4 border-b">{{ $materia->nombre }}</td>
                <td class="py-2 px-4 border-b">{{ $materia->descripcion }}</td>
                <td class="py-2 px-4 border-b">{{ $materia->unidadMedida->nombre ?? 'N/A' }}</td>
                <td class="py-2 px-4 border-b">{{ $materia->costo }}</td>
                <td class="py-2 px-4 border-b">{{ $materia->codigo }}</td>
                <td class="py-2 px-4 border-b">
                    <flux:button variant="primary" size="sm" color="amber" wire:click="edit({{ $materia->id }})" class="px-2 py-1" icon="pencil-square">Editar</flux:button>
                    <flux:button wire:click="dispatch('open-modal', { mode: 'edit', id: {{ $materia->id }} })" class="px-2 py-1" icon="eye">Ver Detalles</flux:button>
                    <flux:button variant="danger" size="sm" wire:click="delete({{ $materia->id }})" class="px-2 py-1" icon="trash">Eliminar</flux:button>

                    <flux:button
    wire:click="$dispatch('open-materia-prima-modal', { mode: 'edit', materia: {{ $materia->id }} })"
    class="cursor-pointer mx-1"
    variant="primary"
    color="amber"
    icon="pencil-square">
    Editar
</flux:button>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <flux:modal name="materia-prima-modal" class="md:w-1/3">
        <div class="p-6">
            <h2 class="text-lg font-bold mb-4">{{ $materia_id ? 'Editar Materia Prima' : 'Agregar Materia Prima' }}</h2>
            <form wire:submit.prevent="store">
                <div class="mb-4">
                    <label class="block text-gray-700">Nombre:</label>
                    <input type="text" wire:model="nombre" class="w-full px-3 py-2 border rounded" />
                    @error('nombre')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Descripción:</label>
                    <input type="text" wire:model="descripcion" class="w-full px-3 py-2 border rounded" />
                    @error('descripcion')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Unidad de Medida:</label>
                    <select wire:model="unidad_medida_id" class="w-full px-3 py-2 border rounded">
                        <option value="">Seleccione una unidad</option>
                        @foreach ($unidadMedidas as $unidad)
                            <option value="{{ $unidad->id }}">{{ $unidad->nombre }}</option>
                        @endforeach
                    </select>
                    @error('unidad_medida_id')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Costo:</label>
                    <input type="number" step="0.01" wire:model="costo" class="w-full px-3 py-2 border rounded" />
                    @error('costo')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Código:</label>
                    <input type="text" wire:model="codigo" class="w-full px-3 py-2 border rounded" />
                    @error('codigo')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex justify-end space-x-4">
                    <flux:button variant="primary" type="submit" class="px-4 py-2">Guardar</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>


</div>
