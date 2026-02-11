@extends('layouts/main_user')

@php
    use App\Http\Controllers\DeliverController;
    use App\Http\Controllers\Calculator;
    $calculator =  new Calculator();
    $delivercontroller =  new DeliverController();                                           
@endphp
@section('content')
  
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">

                <div class="page-body">
                   
                    <div class="row">
                        <!-- card1 start -->
                        <div class="col-md-6 col-xl-3">
                            <div class="card widget-card-1">
                                <div class="card-block-small">
                                    <i class="icofont icofont-info bg-c-blue card1-icon"></i>
                                    <span class="text-c-blue f-w-600">Livraisons du jours</span>
                                    @php
                                        $v = $calculator->AmountMyDeliInProgress();
                                    @endphp
                                    <h4>{{$v}}</h4>
                                    <div>
                                        <span class="f-left m-t-10 text-muted">
                                            <a href="ondaydeli"><i class="text-c-pink f-16 icofont icofont-calendar m-r-10">
                                            </i>Détails</a>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- card1 end -->
                        <!-- card1 start -->
                        <div class="col-md-6 col-xl-3">
                            <div class="card widget-card-1">
                                <div class="card-block-small">
                                    <i class="icofont icofont-ui-home bg-c-pink card1-icon"></i>
                                    <span class="text-c-pink f-w-600">Livraisons En Cours</span>
                                    @php
                                        $v = $calculator->CountMyDeliInProgress();
                                    @endphp
                                    <h4>{{$v}}</h4>
                                    <div>
                                        <span class="f-left m-t-10 text-muted">
                                            <a href="mydeliveries"><i class="text-c-blue f-16 icofont icofont-warning m-r-10">
                                            </i>Détails</a>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- card1 end -->
               
                        
                        <!-- Email Sent End -->
                        <!-- Data widget start -->
                        <div class="col-md-12 col-xl-6">

                            <div class="card project-task">
                                <div class="card-header">
                                    <div class="card-header-left ">
                                        <h5>Livraisons en cours</h5>
                                    </div>
                                    <div class="card-header-right">
                                        <ul class="list-unstyled card-option">
                                            <li><i class="icofont icofont-simple-left "></i></li>
                                            <li><i class="icofont icofont-maximize full-card"></i></li>
                                            <li><i class="icofont icofont-minus minimize-card"></i></li>
                                            <li><i class="icofont icofont-refresh reload-card"></i></li>
                                            <li><i class="icofont icofont-error close-card"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-block p-b-10">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Client</th>
                                                    <th>Date</th>
                                                    <th>Adresse</th>
                                                    <th>Téléphone</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                 @php
                                                    $display = $delivercontroller->MyDelivInProcess();
                                                @endphp
                                                @foreach($display as $display)
                                                    <tr>
                                                        <td>
                                                            <div class="task-contain">
                                                                <p class="d-inline-block m-l-20">{{$display->nom}}</p>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <p class="d-inline-block m-r-20">
                                                                @php echo date('d/m/Y',strtotime($display->date_deliv));@endphp
                                                            </p>
                                                            
                                                        </td>
                                                        <td>
                                                            <p class="d-inline-block m-r-20">{{$display->address_deliv}}</p>
                                                        </td>
                                                        <td>
                                                            <p class="d-inline-block m-r-20">{{$display->tel_destinataire}}</p>
                                                            
                                                        </td>
                                                    </tr>
                                                
                                                @endforeach
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                    <div>
                                        <span class="f-left m-t-10 text-muted">
                                            <a href="mydeliveries"><i class="text-c-blue f-16 icofont icofont-eye m-r-10"></i>voir plus</a>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    
                    <div class="row">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-8">
                            <div class="card">
                            <div class="card-block">
                            <h4 class="sub-title">Enregistrer une livraison</h4>
                            <form method="POST" action="add_deliv">
                                @csrf
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Date de livraison</label>
                                    <div class="col-sm-10">
                                        <input type="date" class="form-control" required name="date_deliv">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Adresse</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"
                                        placeholder="Ex: Cocody RIVIERA Pharmacie.." name="address_deliv" onkeyup="this.value=this.value.toUpperCase()">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Téléphone</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"
                                        placeholder="Entrer le téléphone du destinataire" name="tel_destinataire">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Montant (fcfa)</label>
                                    <div class="col-sm-10">
                                        <input type="number" class="form-control"
                                        placeholder="5000" name="amount">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Destinataire</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="test" name="test" onchange="EnableFields();">
                                         <option value="1">Ancien</option>
                                        <option value="0">Nouveau</option>
                                       
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Destinataire</label>
                                    <div class="col-sm-10">
                                        <select type="text" class="form-control" id="destinataire" name="destinataire" disabled>
                                         @php
                                            $get = DB::table('customers')->get();
                                         @endphp
                                         @foreach($get as $key => $destinataire)
                                             <option value="{{$destinataire->id}}">{{$destinataire->nom}}</option>
                                         @endforeach
                                        
                                       
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Nom & Prénom(s)</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" disabled id="n" name="nom" onkeyup="this.value=this.value.toUpperCase()">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Téléphone</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" disabled id="t" name="telephone">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Email</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" disabled id="e" name="email">
                                    </div>
                                </div>
                                 <script>
                                    function EnableFields() {
                                        /* ce script permet d'activer les champ si l'utilisateur choisit autre*/
                                        var val = document.getElementById("test").value;
                                        
                                        if( val == 0)
                                        {
                                            document.getElementById("n").removeAttribute("disabled");
                                            document.getElementById("t").removeAttribute("disabled");
                                            document.getElementById("e").removeAttribute("disabled");
                                            document.getElementById("destinataire").setAttribute("disabled", "disabled");
                                        }
                                        else{
                                            document.getElementById("n").setAttribute("disabled", "disabled");
                                            document.getElementById("t").setAttribute("disabled", "disabled");
                                            document.getElementById("e").setAttribute("disabled", "disabled");
                                            document.getElementById("destinataire").removeAttribute("disabled");
                                        }
                                    
                                    }
                                </script>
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
                                        <button type="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">Enregistrer</button>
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