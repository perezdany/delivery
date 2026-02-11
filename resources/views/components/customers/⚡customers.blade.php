<?php

use Livewire\Component;

use App\Models\Customer;
use App\Models\Client_user;

use Livewire\WithPagination;


new class extends Component
{
    //
    use WithPagination; //POUR LA PAGINATION
    protected $paginationTheme = "bootstrap";

    public $orderField = 'created_at';
    public $orderDirection = 'DESC';

    public $editCustomer = [];
    public $editHasChanged;
    public $editOldValues = [];

    public $user = "";
    public $date_filter = "";
    public $search = "";
    public $nom, $email, $telephone;

    public function addmodal()
    {
        $this->dispatch('addmodal');
    }

    public function Add()
    {
        $create = Customer::create(
            [ 
                'nom' => $this->nom,
                'email' => $this->email,
                'telephone' => $this->telephone,
                'id_user' => auth()->user()->id,
            ]
        );
        //session()->flash('success', 'Enregistrement effectué');
        $this->dispatch('showAddSuccessMessage');
        $this->dispatch('closeAddModal');
    }

    public function editmodal(Customer $customer)
    {
        //dd('ici'); 
        $this->editCustomer = $customer->toArray();

        $this->editOldValues = $this->editCustomer; //Mettre les valeurs ancienne dedans

        $this->dispatch('editmodal');
    }


    public function updateCustomer()
    {
        $affected = DB::table('customers')
        ->where('id', $this->editCustomer['id'])
        ->update([
            'nom' => $this->editCustomer['nom'],
            'email' =>  $this->editCustomer['email'],
            'telephone' => $this->editCustomer['telephone'],
            
        ]);
        //session()->flash('success', 'Modification effectuée');
        $this->dispatch('showAddSuccessMessage');
        $this->dispatch('closeUpdateModal');
    }

    public function render()
    {
        $clientQuery = Client_user::query();
        /*
        if($this->desti != "")
        {
            $clientQuery->where("id_customer", $this->desti);
        }*/

        if($this->user != "")
        {
            $clientQuery->where("id_user", $this->user);
        }
        
        if($this->date_filter != "")
        {
            $clientQuery->where("date_deliv", $this->user_filter);
        }
/*
         if($this->etat != "")
        {
            $clientQuery->where("state", $this->etat);
        }

        if($this->first_date != "" AND $this->last_date != "")
        {
            //dd($this->first_date."   ".$this->last_date);
            $clientQuery->where("date_deliv", ">=", $this->first_date)->where("date_deliv", "=<", $this->last_date);
        } */

        if($this->search != "")
        {
            $clientQuery->where("nom", "LIKE", "%".$this->search."%")
            ->orwhere("email", "LIKE", "%".$this->search."%")
            ->orwhere("telephone", "LIKE", "%".$this->search."%");
        }
       
        return view('components.customers.index', 
         ['clients' => $clientQuery->orderBy($this->orderField, $this->orderDirection)->paginate(5)]);

    }
};
?>
