<?php include_once APPPATH . 'views/layout.php'; ?>

<div class="container mt-4 shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Modifier un Crédit Horaire</h2>

    <form method="post" action="<?= site_url('credithoraire/edit/' . $credit->idCredit); ?>">
        <div class="form-group">
            <label for="tauxHoraire" class="form-label mt-4">Taux Horaire</label>
            <div class="col-lg-5">
                <?php
                echo form_input([
                    'name' => 'tauxHoraire',
                    'type' => 'number',
                    'min' => '21',
                    'max' => '25',
                    'value' => set_value('tauxHoraire', $credit->tauxHoraire),
                    'placeholder' => 'Taux Horaire',
                    'class' => 'form-control'
                ]);
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('tauxHoraire', '<div class="text-danger">', '</div>'); ?>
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
                echo anchor('C_credithoraire', 'Retour', ['class' => 'btn btn-outline-primary']);
                ?>
            </div>
        </div>
    </form>
</div