@extends('layouts/main')

@php
    use App\Http\Controllers\DeliverController;
    use App\Http\Controllers\Calculator;
    $delivercontroller =  new DeliverController();   
    $calculator = new Calculator();                                        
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
                                    <span class="text-c-blue f-w-600">Livraisons du jours (F CFA)</span>
                                    @php
                                        $liv_jour = $calculator->DelivDayAmount();
                                    @endphp
                                    <h4>{{$liv_jour}}</h4>
                                    <div>
                                        <span class="f-left m-t-10 text-muted">
                                            <i class="text-c-pink f-16 icofont icofont-calendar m-r-10"></i><a>Plus de détails</a>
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
                                        $liv_en_cour = $calculator->CountInProgressDeliv();
                                    @endphp
                                    <h4>{{$liv_en_cour}}</h4>
                                   
                                    <div>
                                        <span class="f-left m-t-10 text-muted">
                                            <i class="text-c-blue f-16 icofont icofont-warning m-r-10"></i>Dernières 24 heures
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
                                    <i class="icofont icofont-warning-alt bg-c-green card1-icon"></i>
                                    <span class="text-c-green f-w-600">Utilisateurs</span>
                                    @php
                                        $total_user = $calculator->CountUser();
                                    @endphp
                                    <h4>{{$total_user}}</h4>
                                    <div>
                                        <span class="f-left m-t-10 text-muted">
                                            <i class="text-c-green f-16 icofont icofont-tag m-r-10"></i>information du (date-heure)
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
                                    <i class="icofont icofont-users bg-c-yellow card1-icon"></i>
                                    <span class="text-c-yellow f-w-600">Clients</span>
                                    @php
                                        $total_customer = $calculator->CountCustomer();
                                    @endphp
                                    <h4>{{$total_customer}}</h4>
                                    <div>
                                        <span class="f-left m-t-10 text-muted">
                                            <i class="text-c-yellow f-16 icofont icofont-refresh m-r-10"></i>information du (date-heure)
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
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>

                <div id="styleSelector">

                </div>
            </div>
        </div>
    </div>
                      
@endsection