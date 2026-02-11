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
                    <form wire:submit="updateUser">
                        @csrf
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Nom d'utilisateur(login)</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" 
                                required wire:model="editUser.login" >
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Email</label>
                            <div class="col-sm-8">
                                <input type="email" class="form-control"
                                placeholder="Ex: example@email.com"
                                    wire:model="editUser.email">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Téléphone</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control"
                                placeholder="Ex:0125689923"
                                name="tel_destinataire" wire:model="editUser.user_tel">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Nom & Prénom(s)</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control"
                                placeholder="Ex: KOFFI DAN" name="amount" wire:model="editUser.user_nom_prenoms"/>
                            </div>
                        </div>
                        
                        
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