<?php include_once APPPATH.'views/layout.php';?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h1>Modifier la Discipline</h1>
    <form action="<?php echo site_url('C_discipline/update/'.$discipline->idDiscipline); ?>" method="post">

    <div class="form-group">
        <label for="codeDiscipline" class="form-label mt-4">Code du Discipline</label>
        <div class="col-lg-5">
            <?php 
                echo form_input([
                'name' => 'codeDiscipline',
                    'value' => set_value('codeDiscipline', $discipline->codeDiscipline),
                    'placeholder' => 'Code du Discipline',
                    'class' => 'form-control'
                ]); 
            ?>
        </div>
        <div class="col-lg-5">
            <?php echo form_error('codeDiscipline', '<div class="text-danger">', '</div>'); ?>
        </div>
    </div>

    <div class="form-group">
        <label for="libelle" class="form-label mt-4">Libelle</label>
        <div class="col-lg-5">
            <?php 
                echo form_input([
                'name' => 'libelle',
                    'value' => set_value('libelle', $discipline->libelle),
                    'placeholder' => 'libelle ',
                    'class' => 'form-control'
                ]); 
            ?>
        </div>
        <div class="col-lg-5">
            <?php echo form_error('libelle', '<div class="text-danger">', '</div>'); ?>
        </div>
    </div>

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
                echo anchor('C_discipline', 'Retour', ['class' => 'btn btn-outline-primary']); 
                ?>
            </div>
        </div>
    </form>
</div>
