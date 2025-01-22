<?php include_once FCPATH.'application/views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">

    <h1>Ajouter une Discipline</h1>

    <form action="<?php echo site_url('C_discipline/store'); ?>" method="post">

        <div class="form-group">
            <label for="codeDiscipline" class="form-label mt-4">Code Discipline</label>
            <div class="col-md-5">
                <?php echo form_input(['name' => 'codeDiscipline', 'placeholder' => 'codeDiscipline', 'class' => 'form-control']); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('codeDiscipline', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div> 

        <div class="form-group">
            <label for="libelle" class="form-label mt-4">Libellé</label>
            <div class="col-md-5">
                <?php echo form_input(['name' => 'libelle', 'placeholder' => 'libelle', 'class' => 'form-control']); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('libelle', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div> 

        <div class="form-group">
            <div class="col-md-10 col-md-offset-2">
                <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                <?php echo anchor('C_discipline/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
            </div>
        </div>
    </form>
</div>
