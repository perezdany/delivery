<!-- Modal -->
    <div class="modal fade" id="addModal" tabindex="-1" 
    role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Enregistrer un nouveau</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="card-block">
                    <form wire:submit="Add">
                        @csrf
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Date de livraison</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" required wire:model="date_deliv_add">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Adresse</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control"
                                placeholder="Ex: Cocody RIVIERA Pharmacie.." wire:model="address_deliv_add" 
                                onkeyup="this.value=this.value.toUpperCase()">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Téléphone</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control"
                                placeholder="Entrer le téléphone du destinataire" wire:model="tel_destinataire_add">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Montant (fcfa)</label>
                            <div class="col-sm-10">
                                <input type="number" class="form-control"
                                placeholder="5000" wire:model="amount_add">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Destinataire</label>
                            <div class="col-sm-10">
                                <select class="form-control" id="test_add" wire:model="test_add" onchange="EnableFields();">
                                    <option value="1">Ancien</option>
                                    <option value="0">Nouveau</option>
                                
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Destinataire</label>
                            <div class="col-sm-10">
                                <select type="text" class="form-control" id="destinatairea" wire:model="destinataire_add" disabled>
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
                                <input type="text" class="form-control" disabled id="na" wire:model="nom_add"
                                 onkeyup="this.value=this.value.toUpperCase()">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Téléphone</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" disabled id="ta" wire:model="telephone_add">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" disabled id="ea" wire:model="email_add">
                            </div>
                        </div>
                        <script>
                            function EnableFields() {
                                /* ce script permet d'activer les champ si l'utilisateur choisit autre*/
                                var val = document.getElementById("test_add").value;
                                //alert(val);
                                if( val == 0)
                                {
                                    //alert('ici');
                                    document.getElementById("na").removeAttribute("disabled");
                                    document.getElementById("ta").removeAttribute("disabled");
                                    document.getElementById("ea").removeAttribute("disabled");
                                    document.getElementById("na").setAttribute("enabled", "enabled");
                                    document.getElementById("ta").setAttribute("enabled", "enabled");
                                    document.getElementById("ea").setAttribute("enabled", "enabled");
                                    document.getElementById("destinatairea").setAttribute("disabled", "disabled");
                                }
                                else{
                                    //alert('la');
                                    document.getElementById("na").setAttribute("disabled", "disabled");
                                    document.getElementById("ta").setAttribute("disabled", "disabled");
                                    document.getElementById("ea").setAttribute("disabled", "disabled");
                                    document.getElementById("destinatairea").removeAttribute("disabled");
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
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                            <button type="submit" class="btn btn-success">Valider</button>
                        </div>
                    </form>
                </div>
            </div>
        
            </div>
        </div>
    </div>