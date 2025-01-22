<?php include_once APPPATH.'views/layout.php'; ?>
<div class="container mt-4 shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Modifier un Professeur</h2>
    <?php echo form_open("C_professeur/edit/{$professeur->idProfesseur}", ['class' => 'form-horizontal']); ?>
    <fieldset>
        <legend>Formulaire de Modification</legend>

        <!-- Nom -->
        <div class="form-group">
            <label for="nomProfesseur" class="form-label mt-4">Nom</label>
            <div class="col-lg-5">
                <?php 
                echo form_input([
                    'name' => 'nomProfesseur',
                    'value' => set_value('nomProfesseur', $professeur->nomProfesseur),
                    'placeholder' => 'Nom du Professeur',
                    'class' => 'form-control',
                    'required' => 'required'
                ]); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('nomProfesseur', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Prénom -->
        <div class="form-group">
            <label for="prenomProfesseur" class="form-label mt-4">Prénom</label>
            <div class="col-lg-5">
                <?php 
                echo form_input([
                    'name' => 'prenomProfesseur',
                    'value' => set_value('prenomProfesseur', $professeur->prenomProfesseur),
                    'placeholder' => 'Prénom du Professeur',
                    'class' => 'form-control',
                    'required' => 'required'
                ]); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('prenomProfesseur', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label mt-4">Email</label>
            <div class="col-lg-5">
                <?php 
                echo form_input([
                    'name' => 'email',
                    'type' => 'email',
                    'value' => set_value('email', $professeur->email),
                    'placeholder' => 'Email',
                    'class' => 'form-control',
                    'required' => 'required'
                ]); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('email', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Email Pro -->
        <div class="form-group">
            <label for="emailPro" class="form-label mt-4">Email Pro</label>
            <div class="col-lg-5">
                <?php 
                echo form_input([
                    'name' => 'emailPro',
                    'type' => 'email',
                    'value' => set_value('emailPro', $professeur->emailPro),
                    'placeholder' => 'Email Professionnel',
                    'class' => 'form-control',
                    'required' => 'required'
                ]); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('emailPro', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Corps Professoral -->
        <div class="form-group">
            <label for="idCorps" class="form-label mt-4">Corps Professoral</label>
            <div class="col-lg-5">
                <select name="idCorps" class="form-control" required>
                    <option value="">-- Sélectionnez un Corps Professoral --</option>
                    <?php foreach ($corps as $corps_item): ?>
                        <option value="<?= $corps_item->idCorps; ?>" <?= set_select('idCorps', $corps_item->idCorps, $corps_item->idCorps == $professeur->idCorps); ?>>
                            <?= $corps_item->libelle; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('idCorps', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- IEN -->
        <div class="form-group">
            <label for="IEN" class="form-label mt-4">IEN</label>
            <div class="col-lg-5">
                <?php 
                echo form_input([
                    'name' => 'IEN',
                    'value' => set_value('IEN', $professeur->IEN),
                    'placeholder' => 'IEN',
                    'class' => 'form-control',
                    'required' => 'required'
                ]); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('IEN', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Boutons -->
        <div class="form-group mt-4">
            <div class="col-lg-10">
                <?php 
                echo form_submit([
                    'name' => 'submit',
                    'value' => 'Modifier',
                    'class' => 'btn btn-primary'
                ]); 
                ?>
                <?php 
                echo anchor('C_professeur', 'Retour', ['class' => 'btn btn-outline-primary']); 
                ?>
            </div>
        </div>
    </fieldset>
    <?php echo form_close(); ?>
</div>
