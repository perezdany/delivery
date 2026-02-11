<?php

use Livewire\Component;

use App\Models\Admin;

use Illuminate\Support\Facades\Hash;

use Livewire\WithPagination;

new class extends Component
{
    //
    use WithPagination; //POUR LA PAGINATION
    protected $paginationTheme = "bootstrap";

    public $orderField = 'created_at';
    public $orderDirection = 'DESC';

    public $editAdmin= [];
    public $editHasChanged;
    public $editOldValues = [];
    public $etat = "";
    public $search = "";
    public $login, $email, $nom ;
   //public = "";

    public function editmodal(Admin $admin)
    {
        //dd('ici'); 
        $this->editAdmin = $admin->toArray();

        $this->editOldValues = $this->editAdmin; //Mettre les valeurs ancienne dedans

        $this->dispatch('editmodal');
    }

    public function addmodal()
    {
        $this->dispatch('addmodal');
    }

    public function close()
    {
        $this->reset();
    }

    public function updateAdmin()
    {
        //dd($this->test_client);
        $affected = DB::table('admins')
        ->where('id', $this->editAdmin['id'])
        ->update([
            'login' => $this->editAdmin['login'],
            'email' => $this->editAdmin['email'],
            'nom_prenoms' => $this->editAdmin['nom_prenoms'],
            
        ]);
        //session()->flash('success', 'Modification effectuée');
        $this->dispatch('showAddSuccessMessage');
        $this->dispatch('closeUpdateModal');
    }

    public function Add()
    {
       //dd($this->nom_prenoms." ".$this->login." ".$this->email);
        $user_password = Hash::make("12345678");
        $create = Admin::create([
            'login' => $this->login,
            'password' => $user_password,
            'email' => $this->email,
            'nom_prenoms' => $this->nom,
            'active' => 1, 
        ]);
        //session()->flash('success', 'Modification effectuée');
        $this->dispatch('showAddUserSuccessMessage');
        $this->dispatch('closeAddModal');
    }


    public function render()
    {
        $adminQuery = Admin::query();

        if($this->etat != "")
        {
            $adminQuery->where("active", $this->etat);
        }


        if($this->search != "")
        {
            $adminQuery->where("login", "LIKE", "%".$this->search."%")
            ->orwhere("email", "LIKE", "%".$this->search."%")
            ->orwhere("nom_prenoms", "LIKE", "%".$this->search."%");
           
        }
        
        return view('components.administrateurs.index', 
         ['administrateurs' => $adminQuery->orderBy($this->orderField, $this->orderDirection)->paginate(5)]);

    }
};
?>

