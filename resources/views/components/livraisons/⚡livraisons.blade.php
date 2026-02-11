<?php

use Livewire\Component;

use App\Models\Livraison_client;
use App\Models\Delivery;
use App\Models\Customer;

//use DB;
use Livewire\WithPagination;

new class extends Component
{
    //
    use WithPagination; //POUR LA PAGINATION
    protected $paginationTheme = "bootstrap";

    public $orderField = 'created_at';
    public $orderDirection = 'DESC';

    public $editDelivery = [];
    public $editHasChanged;
    public $editOldValues = [];

    public $nom, $email, $telephone; 
    public $test_client = "";
    public $desti = "";
    public $user_filter = "";
    public $date_filter = "";
    public $first_date = "";
    public $last_date = "";
    public $search = "";
    public $etat = "";

    public function editmodal(Delivery $delivery)
    {
        //dd('ici'); 
        $this->editDelivery = $delivery->toArray();

        $this->editOldValues = $this->editDelivery; //Mettre les valeurs ancienne dedans

        $this->dispatch('editmodal');
    }

    public function close()
    {
        $this->reset();
    }

    public function updateDelivery()
    {
        //dd($this->test_client);
        if($this->test_client != "")
        {
            //dd('la');
            if($this->test_client == 0)//NOUVEAU CLIENT
            {
                //dd('b');
                $customer = Customer::create(
                    [
                        'nom' => $this->nom, 'email' => $this->email, 'telephone' => $this->telephone,
                        'id_user' => auth()->user()->id,
                    ]
                );

                $affected = DB::table('deliveries')
                ->where('id', $this->editDelivery['id'])
                ->update([
                    'id_customer' => $customer->id,
                    'date_deliv' => $this->editDelivery['date_deliv'],
                    'address_deliv' => $this->editDelivery['address_deliv'],
                    'tel_destinataire' => $this->editDelivery['tel_destinataire'],
                    'amount' => $this->editDelivery['amount'],
                ]);
            }
            else
            {
              //dd('v');
                $affected = DB::table('deliveries')
                ->where('id', $this->editDelivery['id'])
                ->update([
                    //'id_customer' => $this->editDelivery['id_customer'],
                    'date_deliv' => $this->editDelivery['date_deliv'],
                    'address_deliv' => $this->editDelivery['address_deliv'],
                    'tel_destinataire' => $this->editDelivery['tel_destinataire'],
                    'amount' => $this->editDelivery['amount'],
                ]);
            }
           
        }
        else
        {
            //dd('g');
           $affected = DB::table('deliveries')
            ->where('id', $this->editDelivery['id'])
            ->update([
                'id_customer' => $this->editDelivery['id_customer'],
                'date_deliv' => $this->editDelivery['date_deliv'],
                'address_deliv' => $this->editDelivery['address_deliv'],
                'tel_destinataire' => $this->editDelivery['tel_destinataire'],
                'amount' => $this->editDelivery['amount'],
            ]);
        }
       
        //session()->flash('success', 'Modification effectuée');
        $this->dispatch('showAddSuccessMessage');
        $this->dispatch('closeUpdateModal');
    }


    public function render()
    {
        $livraisonQuery = Livraison_client::query();

        if($this->desti != "")
        {
            $livraisonQuery->where("id_customer", $this->desti);
        }

        if($this->user_filter != "")
        {
            $livraisonQuery->where("id_user", $this->user_filter);
        }

        if($this->date_filter != "")
        {
            $livraisonQuery->where("date_deliv", $this->user_filter);
        }

         if($this->etat != "")
        {
            $livraisonQuery->where("state", $this->etat);
        }

        if($this->first_date != "" AND $this->last_date != "")
        {
            //dd($this->first_date."   ".$this->last_date);
            $livraisonQuery->where("date_deliv", ">=", $this->first_date)->where("date_deliv", "=<", $this->last_date);
        }

        if($this->search != "")
        {
            $livraisonQuery->where("address_deliv", "LIKE", "%".$this->search."%")
            ->orwhere("tel_destinataire", "LIKE", "%".$this->search."%")
            ->orwhere("amount", "LIKE", "%".$this->search."%")
            ->orwhere("user_nom_prenoms", "LIKE", "%".$this->search."%")
            ->orwhere("nom", "LIKE", "%".$this->search."%")
            ->orwhere("email", "LIKE", "%".$this->search."%")
            ->orwhere("telephone", "LIKE", "%".$this->search."%");
        }

        return view('components.livraisons.index', 
         ['livraisons' => $livraisonQuery->orderBy($this->orderField, $this->orderDirection)->paginate(5)]);

    }

};
?>

