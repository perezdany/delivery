@extends('layouts/main')

@php
    use App\Http\Controllers\UserController;
    
    $usercontroller =  new UserController();       
    use App\Models\User;
    use App\Models\Admin;                                  
@endphp
@section('content')
  
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">

                <div class="page-body">
            
                    <div class="row">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-8">
                            <div class="card">
                                <div class="card-block">
                                    <h4 class="sub-title">Mes informations personnelles</h4>
                                    <form method="POST" action="change_info_admin">
                                        @csrf
                                        @php
                                            $user = $usercontroller->UserProfile();
                                            //dd($user);
                                        @endphp
                                        @foreach($user as $key => $user)
                                            <input type="text" value={{$user->id}} style="display:none" name="user_id">
                                            <div class="form-group row">
                                                <label class="col-sm-4 col-form-label">Nom d'utilisateur(login)</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" 
                                                    required name="login" value="{{$user->login}}">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-sm-4 col-form-label">Email</label>
                                                <div class="col-sm-8">
                                                    <input type="email" class="form-control"
                                                    placeholder="Ex: example@email.com" name="email" value="{{$user->email}}">
                                                </div>
                                            </div>
                                            @php
                                                $user_count = User::where('id', auth()->user()->id)
                                                ->where('login', auth()->user()->login)->count();
                                                $admin_count = Admin::where('id', auth()->user()->id)
                                                ->where('login', auth()->user()->login)->count();
                                            @endphp
                                            @if($user_count != 0)
                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label">Téléphone</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control"
                                                        placeholder="Ex:0125689923"
                                                        name="user_tel" value="{{$user->user_tel}}">
                                                    </div>
                                                </div>
                                            @else @endif
                                            @php
                                                $user_count = User::where('id', auth()->user()->id)
                                                ->where('login', auth()->user()->login)->count();
                                                $admin_count = Admin::where('id', auth()->user()->id)
                                                ->where('login', auth()->user()->login)->count();
                                            @endphp
                                            @if($user_count != 0)
                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label">Nom & Prénom(s)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control"
                                                        placeholder="Ex: KOFFI DAN" name="user_nom_prenoms" value="{{$user->user_nom_prenoms}}">
                                                    </div>
                                                </div>
                                            @else
                                              <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label">Nom & Prénom(s)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control"
                                                        placeholder="Ex: KOFFI DAN" name="nom_prenoms" value="{{$user->nom_prenoms}}">
                                                    </div>
                                                </div>
                                            @endif  
                                          
                                            <div class="form-group row">
                                                <label class="col-sm-4 col-form-label">Mot de passe</label>
                                                <div class="col-sm-8">
                                                    <input type="password" class="form-control" name="pwd" id="pwd1">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-sm-4 col-form-label">Confirmer le mot de passe</label>
                                                <div class="col-sm-8">
                                                    <input type="password" class="form-control" 
                                                    onkeyup="verifyPassword();" name="pwd2" id="pwd2">
                                                </div>
                                            </div>
                                            <div class="col-md-12 form-group" id="match"></div>
                                            <script>
                                                function verifyPassword()
                                                {
                                                    var msg; 
                                                    var str = document.getElementById("pwd1").value; 
                                                    var button = document.getElementById("bt")

                                                    var text1 = document.getElementById('pwd1').value;
                                                    var text2 = document.getElementById('pwd2').value;
                                                    
                                                    
                                                    if((text1 == text2))
                                                    {  
                                                        
                                                        var theText = "<p style='color:green'>Correspond.</p>"; 
                                                        button.removeAttribute("disabled");
                                                        document.getElementById("match").innerHTML= theText; 
                                                        
                                                    }
                                                    else
                                                    {
                                                        
                                                        var theText = "<p style='color:red'>Ne correspond pas.</p>";
                                                        document.getElementById("match").innerHTML= theText;
                                                        button.setAttribute("disabled", "true");
                                                    }
                                                }
                                                
                                            </script>
                                        @endforeach
                                        
                                        <!--<div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Round Input</label>
                                            <div class="col-sm-10">
                                                <input type="text"
                                                class="form-control form-control-round"
                                                placeholder=".form-control-round">
                                            </div>
                                        </div>-->
                                        <div class="row m-t-30">
                                            <div class="col-md-8"></div>
                                            <div class="col-md-4">
                                                <button type="submit" id="bt" class="btn btn-primary btn-md btn-round text-center "
                                                >Valider</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2"></div>
                    </div>
                </div>
                <div id="styleSelector">

                </div>
            </div>
        </div>
    </div>
                      
@endsection