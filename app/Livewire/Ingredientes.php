<?php

namespace App\Livewire;

use App\Models\Ingrediente;
use Livewire\Component;
use Livewire\WithPagination;

class Ingredientes extends Component
{
    use WithPagination;

    // PROPS públicas (importante para que Livewire las hidrate)
    public $search = '';
    public $modalOpen = false;

    public $ingredienteId = null; // <- clave para EDITAR
    public $codigo_ingrediente;
    public $nombre_ingrediente;
    public $tipo_ingrediente;

    protected $rules = [
        'codigo_ingrediente' => 'required|string|max:50',
        'nombre_ingrediente' => 'required|string|max:255',
        'tipo_ingrediente'   => 'nullable|string|max:100',
    ];

    protected $paginationTheme = 'tailwind';

    public function render()
    {
        $ingredientes = Ingrediente::query()
            ->when(
                $this->search,
                fn($q) =>
                $q->where('codigo_ingrediente', 'like', "%{$this->search}%")
                    ->orWhere('nombre_ingrediente', 'like', "%{$this->search}%")
                    ->orWhere('tipo_ingrediente', 'like', "%{$this->search}%")
            )
            ->latest()
            ->paginate(10);

        return view('livewire.ingredientes', compact('ingredientes'));
    }

    /* ---------- Crear ---------- */
    public function openModal()
    {
        $this->resetValidation();
        $this->resetForm(); // limpia campos
        $this->modalOpen = true;
    }

    /* ---------- Editar ---------- */
    public function edit(int $id)
    {
        $this->resetValidation();

        $i = Ingrediente::findOrFail($id);

        // Cargar datos en props para que el modal muestre los valores
        $this->ingredienteId      = $i->id;
        $this->codigo_ingrediente = $i->codigo_ingrediente;
        $this->nombre_ingrediente = $i->nombre_ingrediente;
        $this->tipo_ingrediente   = $i->tipo_ingrediente;

        $this->modalOpen = true;
    }

    /* ---------- Guardar (crear/actualizar) ---------- */
    public function save()
    {
        $data = $this->validate();

        if ($this->ingredienteId) {
            // ACTUALIZAR
            $i = Ingrediente::findOrFail($this->ingredienteId);
            $i->update($data);
            session()->flash('ok', 'Ingrediente actualizado.');
        } else {
            // CREAR
            Ingrediente::create($data);
            session()->flash('ok', 'Ingrediente creado.');
        }

        $this->modalOpen = false;
        $this->resetForm();
        $this->resetPage(); // opcional: vuelve a la 1ra página si estabas en otra
    }

    /* ---------- Eliminar ---------- */
    public function delete(int $id)
    {
        Ingrediente::findOrFail($id)->delete();
        session()->flash('ok', 'Ingrediente eliminado.');
    }

    /* ---------- Util ---------- */
    private function resetForm()
    {
        $this->ingredienteId = null;
        $this->codigo_ingrediente = '';
        $this->nombre_ingrediente = '';
        $this->tipo_ingrediente = '';
    }

    // Props para modal de lectura
    public $viewModalOpen = false;
    public $view = [
        'codigo_ingrediente' => '',
        'nombre_ingrediente' => '',
        'tipo_ingrediente'   => '',
    ];

    public function show(int $id): void
    {
        $i = Ingrediente::findOrFail($id);

        $this->view = [
            'codigo_ingrediente' => $i->codigo_ingrediente,
            'nombre_ingrediente' => $i->nombre_ingrediente,
            'tipo_ingrediente'   => $i->tipo_ingrediente ?? '—',
        ];

        $this->viewModalOpen = true;
    }
}
