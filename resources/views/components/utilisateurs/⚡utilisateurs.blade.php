<?php

use Livewire\Component;

use App\Models\User_admin;
use App\Models\User;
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

    public $editUser= [];
    public $editHasChanged;
    public $editOldValues = [];

    public $etat = "";
    public $search = "";
    public $user_filter = "";
    public $login, $email, $user_tel, $user_nom_prenoms;

    public function editmodal(User $user)
    {
        //dd('ici'); 
        $this->editUser = $user->toArray();

        $this->editOldValues = $this->editUser; //Mettre les valeurs ancienne dedans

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

    public function updateUser()
    {
        //dd($this->test_client);
        $affected = DB::table('users')
        ->where('id', $this->editUser['id'])
        ->update([
            'login' => $this->editUser['login'],
            'email' => $this->editUser['email'],
            'user_tel' => $this->editUser['user_tel'],
            'user_nom_prenoms' => $this->editUser['user_nom_prenoms'],
            
        ]);
        //session()->flash('success', 'Modification effectuée');
        $this->dispatch('showAddSuccessMessage');
        $this->dispatch('closeUpdateModal');
    }

    public function Add()
    {
        $user_password = Hash::make("12345678");
        $create = User::create([

            'login' => $this->login,
            'email' => $this->email,
            'password' => $user_password,
            'user_tel' => $this->user_tel,
            'user_nom_prenoms' => $this->user_nom_prenoms,
            'active' => 1,
            'id_admin' => auth()->user()->id,
            
        ]);
        //session()->flash('success', 'Modification effectuée');
        $this->dispatch('showAddUserSuccessMessage');
        $this->dispatch('closeAddModal');
    }


    public function render()
    {
        $utilisateurQuery = User_admin::query();


        if($this->user_filter != "")
        {
            $utilisateurQuery->where("id_admin", $this->user_filter);
        }

        if($this->etat != "")
        {
            $utilisateurQuery->where("active", $this->etat);
        }


        if($this->search != "")
        {
            $utilisateurQuery->where("login", "LIKE", "%".$this->search."%")
            ->orwhere("email", "LIKE", "%".$this->search."%")
            ->orwhere("user_nom_prenoms", "LIKE", "%".$this->search."%")
            ->orwhere("user_tel", "LIKE", "%".$this->search."%")
            ->orwhere("nom_prenoms", "LIKE", "%".$this->search."%");
        }

        return view('components.utilisateurs.index', 
         ['utilisateurs' => $utilisateurQuery->orderBy($this->orderField, $this->orderDirection)->paginate(5)]);

    }
};
?>
