<!-- Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" 
    role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modification</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="card-block">
                            <form wire:submit="updateDelivery">
                                @csrf
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Date de livraison</label>
                                    <div class="col-sm-8">
                                        <input type="date" class="form-control" 
                                        required wire:model="editDelivery.date_deliv" >
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Adresse</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control"
                                        placeholder="Ex: Cocody RIVIERA Pharmacie.."
                                         wire:model="editDelivery.address_deliv" onkeyup="this.value=this.value.toUpperCase()">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Téléphone</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control"
                                        placeholder="Entrer le téléphone du destinataire" 
                                        name="tel_destinataire" wire:model="editDelivery.tel_destinataire">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Montant (fcfa)</label>
                                    <div class="col-sm-8">
                                        <input type="number" class="form-control"
                                        placeholder="5000" name="amount" wire:model="editDelivery.amount">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Destinataire</label>
                                    <div class="col-sm-8">
                                        <select id="testedit" class="form-control" wire:model="test_client"
                                         onchange="EnableFieldsE();">
                                         <option value="1">Ancien</option>
                                        <option value="0">Nouveau</option>
                                       
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Destinataire</label>
                                    <div class="col-sm-8">
                                        <select type="text" class="form-control" id="destinataire" 
                                         wire:model="editDelivery.id_customer" >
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
                                <label class="col-sm-4 col-form-label">Nom & Prénom(s)</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" disabled 
                                        wire:model="nom" id="n" name="nom" onkeyup="this.value=this.value.toUpperCase()">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Téléphone</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" 
                                        wire:model="telephone" disabled id="t" name="telephone">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Email</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" 
                                        wire:model="email" disabled id="e" name="email">
                                    </div>
                                </div>
                                 <script>
                                    function EnableFieldsE() {
                                        /* ce script permet d'activer les champ si l'utilisateur choisit autre*/
                                        var val = document.getElementById("testedit").value;
                                        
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