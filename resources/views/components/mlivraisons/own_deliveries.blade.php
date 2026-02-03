<div class="main-body">
    <div class="page-wrapper">
        <!-- Page-header start -->
        <div class="page-header card">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="page-header-title">
                        <i class="icofont icofont-table bg-c-blue"></i>
                        <div class="d-inline">
                            <h4>Mes Livraisons</h4>
                          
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

                        <input type="text" class="form-control" placeholder="test">
                    </div>
                    <div class="col-md-6 col-xl-3 form-group">

                        <input type="text" class="form-control" placeholder="test">
                    </div>
                    <div class="col-md-6 col-xl-3 form-group">

                        <input type="text" class="form-control" placeholder="test">
                    </div>
                    <div class="col-md-6 col-xl-3 form-group">

                        <input type="text" class="form-control" placeholder="test">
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
                                    <td>{{$livraison->nom_prenoms}}</td>
                                    <td>
                                        <!-- Button trigger modal -->
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                                        <span class="icofont icofont-edit"></span>
                                        </button>

                                        <!-- Modal -->
                                        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                ...
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="button" class="btn btn-primary">Save changes</button>
                                            </div>
                                            </div>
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