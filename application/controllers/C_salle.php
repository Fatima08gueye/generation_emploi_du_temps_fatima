<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_salle extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_salle');       // Modèle pour les salles
        $this->load->model('M_typesalle');   // Modèle pour les types de salle
        $this->load->library('form_validation');
    }

    // Liste de toutes les salles
    public function index()
    {
        $data['salles'] = $this->M_salle->getAllSalles();
        $this->load->view('Salle/index', $data);
    }

    // Formulaire pour créer une nouvelle salle
    public function create()
    {
        $data['typesalles'] = $this->M_typesalle->getAll();
        $this->load->view('Salle/create', $data);
    }

    // Enregistrer une nouvelle salle
    public function save()
    {
        $this->form_validation->set_rules('libelleSalle', 'Libelle Salle', 'required');
        $this->form_validation->set_rules('idTypeSalle', 'Type Salle', 'required');

        if ($this->form_validation->run()) {
            $data = $this->input->post();
            unset($data['submit']);
            if ($this->M_salle->addSalle($data)) {
                $this->session->set_flashdata('msg', 'Salle ajoutée avec succès.');
            } else {
                $this->session->set_flashdata('msg', 'Échec de l\'ajout de la salle.');
            }
            redirect('C_salle/index');
        } else {
            $data['typesalles'] = $this->M_typesalle->getAll();
            $this->load->view('Salle/create', $data);
        }
    }

    // Formulaire pour modifier une salle
    public function update($id)
    {
        $data['salle'] = $this->M_salle->getSingleSalle($id);
        $data['typesalles'] = $this->M_typesalle->getAlltypes();
        $this->load->view('Salle/edit', $data);
    }

    // Modifier une salle existante
    public function change($id)
    {
        $this->form_validation->set_rules('libelleSalle', 'Libelle Salle', 'required');
        $this->form_validation->set_rules('idtypeSalle', 'Type Salle', 'required');

        if ($this->form_validation->run()) {
            $data = $this->input->post();
            unset($data['submit']);

            if ($this->M_salle->updateSalle($data, $id)) {
                $this->session->set_flashdata('msg', 'Salle modifiée avec succès.');
            } else {
                $this->session->set_flashdata('msg', 'Échec de la modification de la salle.');
            }
            redirect('C_salle/index');
        } else {
            $this->update($id); // Recharge la vue en cas d'erreur de validation
        }
    }

    // Supprimer une salle
    public function delete($id)
    {
        if ($this->M_salle->deleteSalle($id)) {
            $this->session->set_flashdata('msg', 'Salle supprimée avec succès.');
        } else {
            $this->session->set_flashdata('msg', 'Échec de la suppression de la salle.');
        }
        redirect('C_salle/index');
    }
}
