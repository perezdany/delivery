<?php

use Livewire\Component;

use App\Models\Livraison_client;
use App\Models\Delivery;
use App\Models\Customer;

use Livewire\WithPagination;

new class extends Component
{
    //
    use WithPagination; //POUR LA PAGINATION
    protected $paginationTheme = "bootstrap";

    public $orderField = 'created_at';
    public $orderDirection = 'DESC';

    public $onday = "";
    public $desti = "";
    public $date_filter = "";
    public $editDelivery = [];
    public $id_customer;
    public $nom, $email, $telephone, $date_deliv, $address_deliv, $tel_destinataire;
    public $date_deliv_add, $address_deliv_add, $tel_destinataire_add, $amount_add,
    $test_add, $destinataire_add, $nom_add, $telephone_add, $email_add;

    public $test_client = "";
    
  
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
        $this->dispatch('showSuccessMessage');
      
        $this->dispatch('closeUpdateModal');
    }

    public function addmodal()
    {
        $this->dispatch('addmodal');
    }

    public function Add()
    {
        /*dd($this->nom_add, $this->date_deliv_add, $this->address_deliv_add, 
        $this->tel_destinataire_add, $this->amount_add,
        $this->test_add, $this->destinataire_add, $this->nom_add, $this->telephone_add, $this->email_add);*/
           if($this->test_add == 0)
        {
            $customer = Customer::create(
                [
                    'nom' => $this->nom_add, 'email' => $this->email_add, 'telephone' => $this->telephone_add,
                    'id_user' => auth()->user()->id,
                ]
            );

            $create = Delivery::create(
                [ 
                    'id_user' => auth()->user()->id, 'id_customer' => $customer->id,
                    'date_deliv' => $this->date_deliv_add, 'address_deliv' => $this->address_deliv_add, 
                    'tel_destinataire' => $this->tel_destinataire_add, 'amount' => $this->amount_add, 'state' => 0, 
                ]
            );
        }
        else
        {
            $create = Delivery::create(
                [ 
                    'id_user' => auth()->user()->id, 'id_customer' => $this->destinataire_add,
                    'date_deliv' => $this->date_deliv_add, 'address_deliv' => $this->address_deliv_add, 
                    'tel_destinataire' => $this->tel_destinataire_add, 'amount' => $this->amount_add, 'state' => 0, 
                ]
            );
        }
       
        $this->dispatch('showAddSuccessMessage');
        $this->dispatch('closeAddModal');
    }


    public function render()
    {
        $livraisonQuery = Livraison_client::query();

        if($this->onday != "")
        {
            //dd($this->onday);
            $livraisonQuery->where('date_deliv', $this->onday);
        }

        if($this->desti != "")
        {
            //dd($this->onday);
            $livraisonQuery->where('id_customer', $this->desti);
        }

        if($this->date_filter != "")
        {
            //dd($this->onday);
            $livraisonQuery->where('date_deliv', $this->date_filter);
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
            ->orwhere("nom", "LIKE", "%".$this->search."%")
            ->orwhere("email", "LIKE", "%".$this->search."%")
            ->orwhere("telephone", "LIKE", "%".$this->search."%");
        }

        return view('components.mlivraisons.index',  ['livraisons' => $livraisonQuery
        ->where('id_user', auth()->user()->id)->orderBy($this->orderField, $this->orderDirection)->paginate(10)]);

    }

};
?>

