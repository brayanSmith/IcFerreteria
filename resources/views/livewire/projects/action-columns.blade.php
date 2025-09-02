<div class="py-2 px-4 border-b">
    <flux:button variant="primary" size="sm" color="amber" wire:click="edit({{ $row->id }})" class="px-2 py-1" icon="pencil-square">
    Editar
</flux:button>

    <flux:button variant="danger" size="sm" wire:click="delete({{ $row->id }})" class="px-2 py-1" icon="trash">
    </flux:button>

    <flux:button wire:click="viewDetails({{ $row->id }})" class="px-2 py-1" icon="eye">
        Ver Detalles
    </flux:button>

</div>
