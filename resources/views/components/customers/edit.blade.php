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
                    <form wire:submit="updateCustomer">
                        @csrf
                        
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">nom</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control"
                                placeholder="KOFFI DAN"
                                    wire:model="editCustomer.nom" onkeyup="this.value=this.value.toUpperCase()">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Téléphone</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control"
                                placeholder="Entrer le téléphone (ex: 078945621)" 
                                name="telephone" wire:model="editCustomer.telephone">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Email</label>
                            <div class="col-sm-8">
                                <input type="email" class="form-control"
                                placeholder="ex: example@example.com" 
                                name="email" wire:model="editCustomer.email">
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