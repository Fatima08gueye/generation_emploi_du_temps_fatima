<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_discipline_typesalle extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_discipline_typesalle');
        $this->load->model('M_discipline');
        $this->load->model('M_typesalle');
    }

    // Afficher toutes les associations
    public function index() {
        $data['associations'] = $this->M_discipline_typesalle->getAll();
        $this->load->view('discipline_typesalle/index', $data);
    }

    // Formulaire de création
    public function create() {
        $data['disciplines'] = $this->M_discipline->get_all_disciplines();
        $data['typesalles'] = $this->M_typesalle->getAllTypes();
        $this->load->view('discipline_typesalle/create', $data);
    }

    // Enregistrer une association
    public function save() {
        $this->form_validation->set_rules('idDiscipline', 'Discipline', 'required');
        $this->form_validation->set_rules('idtypeSalle', 'Type de salle', 'required');

        if ($this->form_validation->run()) {
            $data = $this->input->post();
            unset($data['submit']);

            if ($this->M_discipline_typesalle->add($data)) {
                $this->session->set_flashdata('success', 'Association ajoutée avec succès');
            } else {
                $this->session->set_flashdata('error', 'Échec de l\'ajout');
            }

            redirect('C_discipline_typesalle/index');
        } else {
            $this->create();
        }
    }

    // Formulaire de modification
    public function update($id) {
        $data['association'] = $this->M_discipline_typesalle->getById($id);
        $data['disciplines'] = $this->M_discipline->get_all_disciplines();
        $data['typesalles'] = $this->M_typesalle->getAllTypes();
        $this->load->view('discipline_typesalle/edit', $data);
    }

    // Enregistrer les modifications
    public function change($id) {
        $this->form_validation->set_rules('idDiscipline', 'Discipline', 'required');
        $this->form_validation->set_rules('idtypeSalle', 'Type de salle', 'required');

        if ($this->form_validation->run()) {
            $data = $this->input->post();
            unset($data['submit']);

            if ($this->M_discipline_typesalle->update($id, $data)) {
                $this->session->set_flashdata('success', 'Association modifiée avec succès');
            } else {
                $this->session->set_flashdata('error', 'Échec de la modification');
            }

            redirect('C_discipline_typesalle/index');
        } else {
            $this->update($id); // recharger le formulaire
        }
    }

    // Supprimer une association
    public function delete($id) {
        if ($this->M_discipline_typesalle->delete($id)) {
            $this->session->set_flashdata('success', 'Association supprimée avec succès');
        } else {
            $this->session->set_flashdata('error', 'Échec de la suppression');
        }

        redirect('C_discipline_typesalle/index');
    }
}
