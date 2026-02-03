<?php

use Livewire\Component;

use App\Models\Livraison_client;
use App\Models\Delivrery;


use Livewire\WithPagination;

new class extends Component
{
    //
    use WithPagination; //POUR LA PAGINATION
    protected $paginationTheme = "bootstrap";

    public $orderField = 'created_at';
    public $orderDirection = 'DESC';

    public function render()
    {
        $livraisonQuery = Livraison_client::query();

        return view('components.mlivraisons.index',  ['livraisons' => $livraisonQuery
        ->where('id_user', auth()->user()->id)->orderBy($this->orderField, $this->orderDirection)->paginate(10)]);

    }

};
?>

