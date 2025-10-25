<?php include_once APPPATH . 'views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <?php echo form_open('C_generation/save', ['class' => 'form-horizontal']); ?>
    <fieldset>
        <legend>Ajouter un Planning</legend>

        <!-- Formulaire avec un message d'erreur ou de succès -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?php echo $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <!-- Sélection du Jour -->
        <div class="form-group">
            <label for="jour_planning" class="form-label mt-4">Jour</label>
            <div class="col-md-5">
                <select name="jour_planning" id="jour_planning" class="form-control">
                    <option value="">-- Sélectionner un Jour --</option>
                    <option value="Lundi">Lundi</option>
                    <option value="Mardi">Mardi</option>
                    <option value="Mercredi">Mercredi</option>
                    <option value="Jeudi">Jeudi</option>
                    <option value="Vendredi">Vendredi</option>
                    <option value="Samedi">Samedi</option>
                </select>
            </div>
        </div>

        <!-- Sélection de l'Heure de début -->
        <div class="form-group">
            <label for="heure_debut" class="form-label mt-4">Heure de Début</label>
            <div class="col-md-5">
                <?php echo form_input(['type' => 'time', 'name' => 'heure_debut', 'id' => 'heure_debut', 'class' => 'form-control']); ?>
            </div>
        </div>

        <!-- Sélection de l'Heure de fin -->
        <div class="form-group">
            <label for="heure_fin" class="form-label mt-4">Heure de Fin</label>
            <div class="col-md-5">
                <?php echo form_input(['type' => 'time', 'name' => 'heure_fin', 'id' => 'heure_fin', 'class' => 'form-control']); ?>
            </div>
        </div>

        <!-- Sélection de la Discipline -->
       <div class="form-group">
            <label for="idDiscipline" class="form-label mt-4">Discipline</label>
            <div class="col-md-5">
            <select id="idDiscipline" name="idDiscipline" class="form-control" onchange="this.form.submit()">
                <option value="">-- Choisir une discipline --</option>
                <?php foreach ($disciplines as $d): ?>
                <option value="<?= $d->idDiscipline ?>"><?= $d->codeDiscipline ?></option>
                <?php endforeach; ?>
            </select>


            </div>
        </div>



            
        <!-- <div class="form-group">
            <label for="idProfesseur" class="form-label mt-4">Professeur</label>
            <div class="col-md-5">
            <select id="idProfesseur" name="idProfesseur" class="form-control" disabled>
                <option value="">-- Choisir un professeur --</option>
            <?php foreach ($professeurs as $p): ?>
                <option value="<?= $p->idProfesseur ?>" class="<?= $p->idDiscipline ?>">
                <?= $p->nomProfesseur . ' ' . $p->prenomProfesseur ?>                </option>
            <?php endforeach; ?>
            </select>


            </div>
        </div> -->

        <div class="form-group">
            <label for="professeurNom" class="form-label mt-4">Professeur</label>
            <div class="col-md-5">
                <input type="text" id="professeurNom" name="nomProfesseur" class="form-control" readonly placeholder="Le professeur sera affiché ici" value="<?= isset($professeur) ? $professeur->nomProfesseur : '' ?>">
                <input type="hidden" name="idProfesseur" id="idProfesseur" value="<?= isset($professeur) ? $professeur->idProfesseur : '' ?>">
            </div>
        </div>



        <!-- Sélection de la Classe -->
        <div class="form-group">
            <label for="idClasse" class="form-label mt-4">Classe</label>
            <div class="col-md-5">
                <select name="idClasse" id="idClasse" class="form-control" onchange="this.form.submit()">
                    <option value="">-- Sélectionner une Classe --</option>
                    <?php foreach ($classes as $classe): ?>
                        <option value="<?= $classe->idClasse; ?>"><?= $classe->nomClasse; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Sélection de la Salle -->
        <div class="form-group">
            <label for="idSalle" class="form-label mt-4">Salle</label>
            <div class="col-md-5">
                <select name="idSalle" id="idSalle" class="form-control">
                    <option value="">-- Sélectionner une Salle --</option>
                    <?php foreach ($salles as $salle): ?>
                        <option value="<?= $salle->idSalle; ?>"><?= $salle->libelleSalle; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Boutons de soumission -->
        <div class="form-group mt-4">
            <div class="col-md-10 col-md-offset-2">
                <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                <?php echo anchor('C_generation/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
            </div>
        </div>

    </fieldset>
    <?php echo form_close(); ?>
</div>

<!-- Intégration de jQuery et du plugin Chained -->
<script src="<?= base_url('assets/js/jquery-3.7.1.min.js'); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-chained/1.0.1/jquery.chained.min.js"></script>

<!-- <script>
    $(document).ready(function () {
        $('#idDiscipline').on('change', function () {
            var idDiscipline = $(this).val();

            if (idDiscipline !== '') {
                // Activer la liste
                $('#idProfesseur').prop('disabled', false);

                // Charger les professeurs via AJAX
                $.ajax({
                    url: '<?= site_url("C_generation/get_professeurs_par_discipline") ?>',
                        type: 'POST',
                    data: { idDiscipline: idDiscipline },
                    success: function (response) {
                        $('#idProfesseur').html('<option value="">-- Choisir un professeur --</option>' + response);
                    },
                    error: function () {
                        alert('Erreur lors du chargement des professeurs.');
                    }
                });
            } else {
                // Réinitialiser et désactiver le select
                $('#idProfesseur').html('<option value="">-- Choisir un professeur --</option>');
                $('#idProfesseur').prop('disabled', true);
            }
        });
    });
</script> -->

<script>
$(document).ready(function () {
    $('#idDiscipline').on('change', function () {
        var idDiscipline = $(this).val();
        var idClasse = $('#idClasse').val(); // il faut que tu aies aussi l'idClasse dans un champ select ou hidden

        if (idDiscipline !== '' && idClasse !== '') {
            $.ajax({
                url: '<?= site_url("C_generation/get_professeur_par_classe_discipline") ?>',
                type: 'POST',
                data: { idDiscipline: idDiscipline, idClasse: idClasse },
                success: function (response) {
                    // La réponse doit être un JSON avec idProfesseur et nomProfesseur
                    try {
                        var data = JSON.parse(response);
                        if (data.idProfesseur) {
                            $('#professeurNom').val(data.nomProfesseur);
                            $('#idProfesseur').val(data.idProfesseur);
                        } else {
                            $('#professeurNom').val('Aucun professeur assigné');
                            $('#idProfesseur').val('');
                        }
                    } catch (e) {
                        alert('Erreur dans la réponse du serveur.');
                    }
                },
                error: function () {
                    alert('Erreur lors du chargement du professeur.');
                }
            });
        } else {
            $('#professeurNom').val('');
            $('#idProfesseur').val('');
        }
    });
});
</script>

<!-- <script>
    $(document).ready(function () {
        // Quand classe ou discipline change, on essaie de récupérer le prof
        $('#idClasse, #idDiscipline').on('change', function () {
            var idClasse = $('#idClasse').val();
            var idDiscipline = $('#idDiscipline').val();

            if (idClasse !== '' && idDiscipline !== '') {
                $.ajax({
                    url: '<?= site_url("C_generation/get_professeur_par_classe_discipline") ?>',
                    type: 'POST',
                    data: { idClasse: idClasse, idDiscipline: idDiscipline },
                    dataType: 'json',
                    success: function (data) {
                        if (data && data.nomProfesseur) {
                            $('#professeurNom').val(data.nomProfesseur);
                            $('#idProfesseur').val(data.idProfesseur);
                        } else {
                            $('#professeurNom').val('Aucun professeur assigné');
                            $('#idProfesseur').val('');
                        }
                    },
                    error: function () {
                        $('#professeurNom').val('Erreur lors du chargement');
                        $('#idProfesseur').val('');
                    }
                });
            } else {
                $('#professeurNom').val('Le professeur sera affiché ici');
                $('#idProfesseur').val('');
            }
        });
    });
</script> -->







