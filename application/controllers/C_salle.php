<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_salle extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_salle'); // Charger le modèle M_salle
    }

    // Afficher la liste des salles
    public function index()
    {
        $data['salles'] = $this->M_salle->getAllSalles(); // Récupère toutes les salles
        $this->load->view('Salle/index', $data);
    }

    // Charger le formulaire pour ajouter une salle
    public function create()
    {
        $this->load->view('Salle/create');
    }

    // Sauvegarder une nouvelle série
    public function save()
    {
        $this->form_validation->set_rules('libelleSalle', 'Libelle Salle', 'required');
        $this->form_validation->set_rules('typeSalle', 'Type Salle', 'required');

        if ($this->form_validation->run()) {
            $data = $this->input->post();
            unset($data['submit']); // Retirer le bouton 'submit' des données
            if ($this->M_salle->addSalle($data)) {
                $this->session->set_flashdata('msg', 'Salle ajoutée avec succès.');
            } else {
                $this->session->set_flashdata('msg', 'Échec de l\'ajout de la salle.');
            }
            return redirect('C_salle/index');
        } else {
            $this->load->view('Salle/create');
        }
    }

    // Charger le formulaire pour modifier une série
    public function update($id)
    {
        $this->load->model('M_salle');
        $salle = $this->M_salle->getSinglesalle($id); // Récupérer les données du salle
        $this->load->view('Salle/edit', ['salle' => $salle]); // Charger la vue de modification
    }

    // Modifier une série existante
    public function change($id)
    {
        // Règles de validation
        $this->form_validation->set_rules('libelleSalle', 'Libelle Salle', 'required');
        $this->form_validation->set_rules('typeSalle', 'Type Salle', 'required');

        if ($this->form_validation->run()) {
            $data = $this->input->post();
            unset($data['submit']); // Supprimer le bouton submit des données

            $this->load->model('M_salle');
            if ($this->M_salle->updateSalle($data, $id)) {
                $this->session->set_flashdata('msg', 'Salle modifiée avec succès.');
            } else {
                $this->session->set_flashdata('msg', 'Échec de la modification de la salle.');
            }

            return redirect('C_salle/index'); // Rediriger vers l'index des niveaux
        } else {
            $this->update($id); // Recharger la vue en cas d'erreur de validation
        }
    }

    // Supprimer une série
    public function delete($id)
    {
        if ($this->M_salle->deleteSalle($id)) {
            $this->session->set_flashdata('msg', 'Salle supprimée avec succès.');
        } else {
            $this->session->set_flashdata('msg', 'Échec de la suppression de la salle.');
        }
        return redirect('C_salle/index');
    }
}
