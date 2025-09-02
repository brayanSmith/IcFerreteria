<?php

namespace App\Livewire;
use App\Models\MateriaPrima;
use App\Models\UnidadMedida;

use Livewire\Component;

class MateriaPrimaCrud extends Component
{
    public $materias;
    public $nombre, $descripcion, $unidad_medida_id, $costo, $codigo;
    public $materia_id;
    public $isOpen = false;

    public function render()
    {
        $this->materias = MateriaPrima::with('unidadMedida')->get();
        $unidadMedidas = UnidadMedida::all();
        return view('livewire.materia-prima-crud', compact( 'unidadMedidas'));
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    protected $listeners = [
    'open-materia-prima-modal' => 'openModalEdit',
];

public function openModalEdit($payload)
{
    $materia = MateriaPrima::findOrFail($payload['materia']);
    $this->materia_id = $materia->id;
    $this->nombre = $materia->nombre;
    $this->descripcion = $materia->descripcion;
    $this->unidad_medida_id = $materia->unidad_medida_id;
    $this->costo = $materia->costo;
    $this->codigo = $materia->codigo;
    // Aquí abres el modal si usas una variable de control
}

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields(){
        $this->nombre = '';
        $this->descripcion = '';
        $this->unidad_medida_id = '';
        $this->costo = '';
        $this->codigo = '';
        $this->materia_id = '';
    }

    public function store()
    {
        $this->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:500',
            'unidad_medida_id' => 'required|exists:unidades_medida,id',
            'costo' => 'required|numeric|min:0',
            'codigo' => 'nullable|string|max:50|unique:materias_primas,codigo,'.$this->materia_id,
        ]);

        MateriaPrima::updateOrCreate(['id' => $this->materia_id], [
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'unidad_medida_id' => $this->unidad_medida_id,
            'costo' => $this->costo,
            'codigo' => $this->codigo,
        ]);

        session()->flash('message',
            $this->materia_id ? 'Materia Prima actualizada exitosamente.' : 'Materia Prima creada exitosamente.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
         $materia = MateriaPrima::findOrFail($id);
        $this->materia_id = $materia->id;
        $this->nombre = $materia->nombre;
        $this->descripcion = $materia->descripcion;
        $this->unidad_medida_id = $materia->unidad_medida_id;
        $this->costo = $materia->costo;
        $this->codigo = $materia->codigo;
        //$this->openModal(); // Método que abre el modal
         $this->dispatch('open-modal', name: 'materia-prima-modal');
    }

    public function delete($id)
    {
        MateriaPrima::find($id)->delete();
        session()->flash('message', 'Materia Prima eliminada exitosamente.');
    }

}
