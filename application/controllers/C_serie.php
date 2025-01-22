<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_serie extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_serie'); // Charger le modèle M_serie
    }

    // Afficher la liste des séries
    public function index()
    {
        $data['series'] = $this->M_serie->getAllSeries(); // Récupère toutes les séries
        $this->load->view('Serie/index', $data);
    }

    // Charger le formulaire pour ajouter une série
    public function create()
    {
        $this->load->view('Serie/create');
    }

    // Sauvegarder une nouvelle série
    public function save()
    {
        $this->form_validation->set_rules('codeSerie', 'Code Série', 'required');
        $this->form_validation->set_rules('libelle', 'Libellé', 'required');

        if ($this->form_validation->run()) {
            $data = $this->input->post();
            unset($data['submit']); // Retirer le bouton 'submit' des données
            if ($this->M_serie->addSerie($data)) {
                $this->session->set_flashdata('msg', 'Série ajoutée avec succès.');
            } else {
                $this->session->set_flashdata('msg', 'Échec de l\'ajout de la série.');
            }
            return redirect('C_serie/index');
        } else {
            $this->load->view('Serie/create');
        }
    }

    // Charger le formulaire pour modifier une série
    public function update($id)
    {
        $this->load->model('M_serie');
        $serie = $this->M_serie->getSingleserie($id); // Récupérer les données du niveau
        $this->load->view('Serie/edit', ['serie' => $serie]); // Charger la vue de modification
    }

    // Modifier une série existante
    public function change($id)
    {
        // Règles de validation
        $this->form_validation->set_rules('codeSerie', 'Code Série', 'required');
        $this->form_validation->set_rules('libelle', 'Libellé', 'required');

        if ($this->form_validation->run()) {
            $data = $this->input->post();
            unset($data['submit']); // Supprimer le bouton submit des données

            $this->load->model('M_serie');
            if ($this->M_serie->updateSerie($data, $id)) {
                $this->session->set_flashdata('msg', 'Série modifiée avec succès.');
            } else {
                $this->session->set_flashdata('msg', 'Échec de la modification de la série.');
            }

            return redirect('C_serie/index'); // Rediriger vers l'index des niveaux
        } else {
            $this->update($id); // Recharger la vue en cas d'erreur de validation
        }
    }

    // Supprimer une série
    public function delete($id)
    {
        if ($this->M_serie->deleteSerie($id)) {
            $this->session->set_flashdata('msg', 'Série supprimée avec succès.');
        } else {
            $this->session->set_flashdata('msg', 'Échec de la suppression de la série.');
        }
        return redirect('C_serie/index');
    }
}
