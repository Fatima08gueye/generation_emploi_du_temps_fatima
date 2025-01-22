<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_generation extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_ponderation');
        $this->load->model('M_Classes');
    }

    public function generer_by_niveau()
    {
        $data['niveaux'] = $this->M_ponderation->get_niveaux_ordered_by_ponderation();

        // Pour chaque niveau, on récupère ses classes.
        foreach ($data['niveaux'] as $niveau) {
            $niveau->classes = $this->M_Classes->get_classes_by_niveau($niveau->idNiveau);
        }

        // Charge la vue 'emploi_du_temps_par_niveau' avec les données récupérées.
        $this->load->view('Planning/affichage_par_niveau', $data);
    }
}
