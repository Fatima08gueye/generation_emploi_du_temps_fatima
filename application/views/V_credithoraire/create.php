<?php include_once FCPATH.'application/views/layout.php'; ?>


<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Ajouter un Crédit Horaire</h2>

    <form method="post" action="<?= site_url('credithoraire/create'); ?>">

        <div class="form-group">
            <label for="tauxHoraire" class="form-label mt-4">Taux Horaire</label>
            <div class="col-md-5">
                <?php echo form_input(['name' => 'tauxHoraire','type' => 'text', 'placeholder' => 'Taux Horaire', 'class' => 'form-control']); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('tauxHoraire', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>
        <div class="form-group">
            <div class="col-md-10 col-md-offset-2">
                <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                <?php echo anchor('C_credithoraire/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
            </div>
        </div>
    </form>
</div>

</body>
</html>
