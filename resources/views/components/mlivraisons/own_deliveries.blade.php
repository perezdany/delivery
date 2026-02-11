<div class="main-body">
    <div class="page-wrapper">
        <!-- Page-header start -->
        <div class="page-header card">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="page-header-title">
                       <i class="btn btn-primary ti ti-plus" wire:click="addmodal" ></i>
                        <div class="d-inline">
                            <a href="mydeliveries"><h4>Mes Livraisons<span class="ti-loop" ></span></h4></a>
                          
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                   
                </div>
            </div>
            <div class="align-items-end">
                <br> Filtrer par:
               <form class="row">
                        
                    <div class="col-md-6 col-xl-3 form-group">
                        <select type="text" class="form-control" wire:model.live.debounce.250ms="desti">
                            @php
                            $get = DB::table('customers')->get();
                            @endphp
                            <option>--Clients--</option>
                            @foreach($get as $key => $destinataire)
                                <option value="{{$destinataire->id}}">{{$destinataire->nom}}</option>
                            @endforeach
                        </select>
                    </div>
                   
                    <div class="col-md-6 col-xl-3 form-group">
                        <input type="date" class="form-control" wire:model.live.debounce.250ms="date_filter">
                    </div>
                    <div class="col-md-6 col-xl-3 form-group">
                        <select type="text" class="form-control" wire:model.live.debounce.250ms="etat">
                            <option value="0">En cours</option>
                            <option value="1">Validé</option>
                        </select>
                    </div>
                
                    
                </form>
                
            </div>

            <div class="align-items-end">
                <br> Filtrer par période:
                <form class="row">
                        
                    <div class="col-md-6 col-xl-3 form-group">
                        <input type="date" class="form-control" wire:model.live.debounce.250ms="first_date">
                    </div>
                    <div class="col-md-6 col-xl-3 form-group">
                        <input type="date" class="form-control" wire:model.live.debounce.250ms="last_date">
                    </div>
                    <div class="col-md-6 col-xl-3 form-group">
                        <input type="text" class="form-control" placeholder="Recherher"
                         wire:model.live.debounce.250ms="search">
                    </div>
                    
                </form>
                
            </div>
        </div>

        <!-- Page-body start -->
        <!-- Hover table card start -->
        <div class="card">
            <div class="card-header">
                <h5>Base de données</h5>
                @php
                    //dd($livraisons)
                @endphp
                <div class="card-header-right">    <ul class="list-unstyled card-option">        <li><i class="icofont icofont-simple-left "></i></li>        <li><i class="icofont icofont-maximize full-card"></i></li>        <li><i class="icofont icofont-minus minimize-card"></i></li>        <!--<li><i class="icofont icofont-refresh reload-card"></i></li>-->        <li><i class="icofont icofont-error close-card"></i></li>    </ul></div>
            </div>
            <div class="card-block table-border-style">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date de livraison</th>
                                <th>Adresse</th>
                                <th>Tél. Destinataire</th>
                                <th>Montant</th>
                                <th>État</th>
                                <th>Client</th>
                              
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($livraisons as $livraison)
                                <tr>
                                    <th>@php echo date('d/m/Y',strtotime($livraison->date_deliv));@endphp</th>
                                    <td>{{$livraison->address_deliv}}</td>
                                    <td>{{$livraison->tel_destinataire}}</td>
                                    <td>{{$livraison->amount}}</td>
                                    <td>
                                        @if($livraison->state == 0)
                                            <span class="bg-warning">En cours</span>
                                        @else
                                            <span class="bg-success">Effectuée</span>
                                        @endif                                    
                                    </td>
                                    <td>{{$livraison->nom}}</td>
                                    
                                    <td>
                                        <!-- Button trigger modal -->
                                        <button type="button" class="btn btn-primary" 
                                        data-toggle="modal" wire:click="editmodal({{$livraison->id}})" 
                                        >
                                        <span class="icofont icofont-edit"></span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr colspan="8">
                                    <div class="alert alert-info alert-dismissible">
                                        
                                        <h4><i class="icon fa fa-ban"></i> Oups!</h4>
                                        Aucune donnée trouvée
                                    </div>
                                </tr>
                        @endforelse
                           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Hover table card end -->
        <!-- Page-header end -->
    </div>
                                     
    <!-- Page-body end -->

 
</div>