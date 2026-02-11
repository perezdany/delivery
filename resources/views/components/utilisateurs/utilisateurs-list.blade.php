<div class="main-body">
    <div class="page-wrapper">
        <!-- Page-header start -->
        <div class="page-header card">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="page-header-title">
                        <!--<button wclass=" btn btn-primary" ><i class="icofont-add-users"></button>-->
                        <i class="btn btn-primary ti ti-plus" wire:click="addmodal" ></i>
                        <div class="d-inline">
                            <a href="users"><h4>utilisateurs<span class="ti-loop" ></span></h4></a>
                          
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
                        <select type="text" class="form-control" wire:model.live.debounce.250ms="user_filter">
                            @php
                            $get = DB::table('admins')->get();
                            @endphp
                            <option value="">--Administrateurs--</option>
                            @foreach($get as $key => $user)
                                <option value="{{$user->id}}">{{$user->nom_prenoms}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6 col-xl-3 form-group">
                        <select type="text" class="form-control" wire:model.live.debounce.250ms="etat">
                             <option value="">--État--</option>
                            <option value="0">Inactif</option>
                            <option value="1">Actif</option>
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-3 form-group">
                        <input type="text" class="form-control" placeholder="Recherher"
                         wire:model.live.debounce.250ms="search">
                    </div>
                    
                </form>
                
            </div>

            <!--<div class="align-items-end">
                <br> Filtrer par période:
                <form class="row">
                        
                    <div class="col-md-6 col-xl-3 form-group">
                        <input type="date" class="form-control" wire:model.live.debounce.250ms="first_date">
                    </div>
                    <div class="col-md-6 col-xl-3 form-group">
                        <input type="date" class="form-control" wire:model.live.debounce.250ms="last_date">
                    </div>
                  
                    
                </form>
                
            </div>-->
        </div>

        <!-- Page-body start -->
        <!-- Hover table card start -->
        <div class="card">
            <div class="card-header">
                <h5>Base de données</h5>
                @php
                    //dd($utilisateurs)
                @endphp
                <div class="card-header-right">    <ul class="list-unstyled card-option">        <li><i class="icofont icofont-simple-left "></i></li>        <li><i class="icofont icofont-maximize full-card"></i></li>        <li><i class="icofont icofont-minus minimize-card"></i></li>        <!--<li><i class="icofont icofont-refresh reload-card"></i></li>-->        <li><i class="icofont icofont-error close-card"></i></li>    </ul></div>
            </div>
            <div class="card-block table-border-style">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nom d'utilisateur</th>
                                <th>Email</th>
                                <th>Nom & Prénom(s)</th>
                                <th>Téléphone</th>
                                <th>Ajouté par:</th>
                                <th>Modifier/Désact./Réinit./Supp.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($utilisateurs as $utilisateur)
                                <tr>
                                    <td>{{$utilisateur->login}}</td>
                                    <td>{{$utilisateur->email}}</td>
                                    <td>{{$utilisateur->user_nom_prenoms}}</td>
                                    <td>{{$utilisateur->user_tel}}</td>
                                    <td>{{$utilisateur->nom_prenoms}}</td>
                                    <td>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                 <!-- Button trigger modal data-target="#exampleModal" -->
                                                <button type="button" class="btn btn-primary" 
                                                data-toggle="modal" wire:click="editmodal({{$utilisateur->id}})" 
                                                >
                                                <span class="icofont icofont-edit"></span>
                                                </button>
                                            </div>
                                            <div class="col-sm-3">
                                                @if($utilisateur->active == 1)
                                                    <!-- Button trigger modal data-target="#exampleModal" -->
                                                    <button type="button" class="btn btn-danger" 
                                                    data-toggle="modal" data-target="#disable{{$utilisateur->id}}" 
                                                    >
                                                    <span class="icofont icofont-toggle-off"></span>
                                                    </button>
                                                    <div class="modal fade" id="disable{{$utilisateur->id}}"  wire:ignore.self  role="dialog" aria-hidden="true" >
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                            <div class="modal-header">
                                                            <h4 class="modal-title">ATTENTION <!--<ion-icon name="warning-outline" ></ion-icon>--></h4>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <!--begin::Form-->
                                                                <form method="post" action="disableuser">
                                                                    <!--begin::Body-->
                                                                    @csrf
                                                                    <label>Voulez vous vraiment désactiver cet utilisateur ?</label>
                                                                    <input type="text" class="form-control" value="{{$utilisateur->id}}" wire-model="id" 
                                                                    name="id" id="{{$utilisateur->id}}" style="display:none;">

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
                                                @else
                                                    <!-- Button trigger modal data-target="#exampleModal" -->
                                                    <button type="button" class="btn btn-success" 
                                                    data-toggle="modal" data-target="#enable{{$utilisateur->id}}" 
                                                    >
                                                    <span class="icofont icofont-toggle-on"></span>
                                                    </button>
                                                    <div class="modal fade" id="enable{{$utilisateur->id}}"  wire:ignore.self  role="dialog" aria-hidden="true" >
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                            <div class="modal-header">
                                                            <h4 class="modal-title">ATTENTION <!--<ion-icon name="warning-outline" ></ion-icon>--></h4>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <!--begin::Form-->
                                                                <form method="post" action="enableuser">
                                                                    <!--begin::Body-->
                                                                    @csrf
                                                                    <label>Voulez vous vraiment activer cet utilisateur ?</label>
                                                                    <input type="text" class="form-control" value="{{$utilisateur->id}}" wire-model="id" 
                                                                    name="id" id="{{$utilisateur->id}}" style="display:none;">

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
                                                @endif
                                                
                                            </div>
                                            <div class="col-sm-3">
                                                <button class="btn btn-info" 
                                                data-toggle="modal" data-target="#reset{{$utilisateur->id}}">
                                                <b><i class="ti ti-loop"></i></b></button>
                                                <div class="modal fade" id="reset{{$utilisateur->id}}"  wire:ignore.self  role="dialog" aria-hidden="true" >
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">ATTENTION <!--<ion-icon name="warning-outline" ></ion-icon>--></h4>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!--begin::Form-->
                                                            <form method="post" action="resetutilisateur">
                                                                <!--begin::Body-->
                                                                @csrf
                                                                <label>Voulez vous vraiment réinitialiser le mot de passe de cet utilisateur ?</label>
                                                                <input type="text" class="form-control" value="{{$utilisateur->id}}" wire-model="id" 
                                                                name="id" id="{{$utilisateur->id}}" style="display:none;">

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
                                            <div class="col-sm-3">
                                                <button class="btn btn-danger" 
                                                data-toggle="modal" data-target="#delete{{$utilisateur->id}}">
                                                <b><i class="ti ti-trash"></i></b></button>
                                                <div class="modal fade" id="delete{{$utilisateur->id}}"  wire:ignore.self  role="dialog" aria-hidden="true" >
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">ATTENTION <!--<ion-icon name="warning-outline" ></ion-icon>--></h4>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!--begin::Form-->
                                                            <form method="post" action="deleteutilisateur">
                                                                <!--begin::Body-->
                                                                @csrf
                                                                <label style="text-align:center; color:red">Voulez vous vraiment supprimer cet utilisateur ?</label>
                                                                <input type="text" class="form-control" value="{{$utilisateur->id}}" wire-model="id" 
                                                                name="id" id="{{$utilisateur->id}}" style="display:none;">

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