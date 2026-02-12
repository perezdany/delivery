<div class="main-body">
    <div class="page-wrapper">
        <!-- Page-header start -->
        <div class="page-header card">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="page-header-title">
                        <i class="icofont icofont-table bg-c-blue"></i>
                        <div class="d-inline">
                            <a href="livraisons"><h4>Livraisons<span class="ti-loop" ></span></h4></a>
                          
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
                            @foreach($get as $key => $destinataire)
                                <option value="{{$destinataire->id}}">{{$destinataire->nom}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-3 form-group">
                        <select type="text" class="form-control" wire:model.live.debounce.250ms="user_filter">
                            @php
                            $get = DB::table('users')->get();
                            @endphp
                            @foreach($get as $key => $user)
                                <option value="{{$user->id}}">{{$user->user_nom_prenoms}}</option>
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
                    <table class="table table-hover table-inverse">
                        <thead>
                            <tr>
                                <th>Date de livraison</th>
                                <th>Adresse</th>
                                <th>Tél. Destinataire</th>
                                <th>Montant</th>
                                <th>État</th>
                                <th>Client</th>
                                <th>Par</th>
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
                                    <td>{{$livraison->user_nom_prenoms}}</td>
                                    <td>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                 <!-- Button trigger modal data-target="#exampleModal" -->
                                                <button type="button" class="btn btn-primary" 
                                                data-toggle="modal" wire:click="editmodal({{$livraison->id}})" 
                                                >
                                                <span class="icofont icofont-edit"></span>
                                                </button>
                                            </div>
                                            <div class="col-sm-6">
                                                <button class="btn btn-danger" 
                                                data-toggle="modal" data-target="#delete{{$livraison->id}}">
                                                <b><i class="ti ti-trash"></i></b></button>
                                                <div class="modal fade" id="delete{{$livraison->id}}"  wire:ignore.self  role="dialog" aria-hidden="true" >
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">ATTENTION <!--<ion-icon name="warning-outline" ></ion-icon>--></h4>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!--begin::Form-->
                                                            <form method="post" action="deletelivraison">
                                                                <!--begin::Body-->
                                                                @csrf
                                                                <label style="text-align:center; color:red">Voulez vous vraiment supprimer cette livraision ?</label>
                                                                <input type="text" class="form-control" value="{{$livraison->id}}" wire-model="id" 
                                                                name="id" id="{{$livraison->id}}" style="display:none;">

                                                                <!--end::Body-->
                                                                <!--begin::Footer delete($type->id)  wire:click="confirmDelete(' $type->nom_prenoms ', '$type->id' )"data-toggle="modal" data-target="#delete(user->id)"-->
                                                                <div class=" row modal-footer justify-content-between" style="aling:center">
                                                                
                                                                <button type="button" wire:click="close" class="btn btn-danger btn-lg col-md-3" data-dismiss="modal">NON</button>
                                                        
                                                                <button type="submit"  class="btn btn-success btn-lg col-md-3">OUi</button>
                                                                        
                                                                    
                                                                </div>
                                                                <!--end::Footer-->
                                                            </form>
                                                            <!--end::Form-->
                                                        </div> 
                                                        </div>
                                                        <!-- /.modal-content -->
                                                    </div>
                                                    <!-- /.modal-dialog -->
                                                </div>    
                                                <!-- /.modal -->
                                            
                                            </div>
                                        </div>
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