<?php include_once APPPATH.'views/layout.php';?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Ajouter un Professeur</h2>

    <form method="post" action="<?= site_url('C_professeur/create'); ?>">

        <div class="form-group">
                <label for="nomProfesseur" class="form-label mt-4">Nom</label>
                <div class="col-md-5">
                    <?php echo form_input(['name' => 'nomProfesseur', 'placeholder' => 'Nom du Professeur', 'class' => 'form-control']); ?>
                </div>
                <div class="col-md-5">
                <?php echo form_error('nomProfesseur', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div> 

        <div class="form-group">
                <label for="prenomProfesseur" class="form-label mt-4">Prénom</label>
                <div class="col-md-5">
                    <?php echo form_input(['name' => 'prenomProfesseur', 'placeholder' => 'Prenom du Professeur', 'class' => 'form-control']); ?>
                </div>
                <div class="col-md-5">
                <?php echo form_error('prenomProfesseur', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>  

        <div class="form-group">
            <label for="email" class="form-label mt-4">Email</label>
            <div class="col-md-5">
                <?php echo form_input(['name' => 'email','type' => 'email', 'placeholder' => 'Email du Professeur', 'class' => 'form-control']); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('email', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div> 

        <div class="form-group">
            <label for="emailPro" class="form-label mt-4">Email Pro</label>
            <div class="col-md-5">
                <?php echo form_input(['name' => 'emailPro','type' => 'email', 'placeholder' => 'EmailPro du Professeur', 'class' => 'form-control']); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('emailPro', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>    

        <div class="form-group">
            <label for="idCorps" class="form-label mt-4">Corps Professoral</label>
            <div class="col-md-5">
                <select name="idCorps" class="form-control">
                    <option value="">-- Sélectionner un Corps Professoral --</option>
                    <?php if (!empty($corps)): ?>
                        <?php foreach ($corps as $corp): ?>
                            <option value="<?= $corp->idCorps ?>"><?= $corp->libelle?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Aucun Corps Professoral disponible</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="IEN" class="form-label mt-4">IEN</label>
            <div class="col-md-5">
                <?php echo form_input(['name' => 'IEN','type' => 'text', 'placeholder' => 'IEN du Professeur', 'class' => 'form-control']); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('IEN', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>  

        <div class="form-group">
            <div class="col-md-10 col-md-offset-2">
                <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                <?php echo anchor('C_professeur/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
            </div>
        </div>
    </form>
</div>

</body>
</html>
