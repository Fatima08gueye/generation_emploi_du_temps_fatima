<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_creneauxhoraires extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_creneauxhoraires'); // Charger le modèle M_creneauxhoraires
    }

    // Liste des créneaux horaires
    public function index()
    {
        $data['creneaux'] = $this->M_creneauxhoraires->getCreneaux(); // Récupère tous les créneaux horaires
        $this->load->view('CreneauxHoraires/index', $data);   // Charge la vue de liste
    }

    public function create()
    {
        $this->load->view('CreneauxHoraires/create');    // Permet de charger une vue appelée create.php à partir du dossier des vues dans CodeIgniter
    }

    public function save()
    {
        // Définir les règles de validation pour heureDebut, heureFin et jour
        $this->form_validation->set_rules('heureDebut', 'Heure de début', 'required');
        $this->form_validation->set_rules('heureFin', 'Heure de fin', 'required');
        $this->form_validation->set_rules('jour', 'Jour', 'required');
        
        // Si la validation passe
        if ($this->form_validation->run()) {
            // Récupérer les données du formulaire
            $data = $this->input->post();
            
            // Supprimer le bouton submit du tableau de données
            unset($data['submit']);
            
            // Charger le modèle et appeler la méthode pour ajouter le créneau
            $this->load->model('M_creneauxhoraires');
            
            if ($this->M_creneauxhoraires->addCreneaux($data)) {
                $this->session->set_flashdata('msg', 'Créneau ajouté avec succès');
            } else {
                $this->session->set_flashdata('msg', 'Échec de l\'ajout du créneau!');
            }
            
            // Redirection vers la page d'index ou une autre page de gestion des créneaux horaires
            return redirect('C_creneauxhoraires/index');
        } else {
            // Si la validation échoue, afficher la vue de création
            $this->load->view('CreneauxHoraires/create');
        }
    }

    public function update($id)
    {
        $this->load->model('M_creneauxhoraires');
        $creneau = $this->M_creneauxhoraires->getSingleCreneaux($id); // Récupérer les données du créneau
        $this->load->view('CreneauxHoraires/edit', ['creneau' => $creneau]); // Charger la vue de modification
    }

    public function change($id)
    {
        // Règles de validation
        $this->form_validation->set_rules('heureDebut', 'Heure de début', 'required');
        $this->form_validation->set_rules('heureFin', 'Heure de fin', 'required');
        $this->form_validation->set_rules('jour', 'Jour', 'required');

        if ($this->form_validation->run()) {
            $data = $this->input->post();
            unset($data['submit']); // Supprimer le bouton submit des données

            $this->load->model('M_creneauxhoraires');
            if ($this->M_creneauxhoraires->updateCreneaux($data, $id)) {
                $this->session->set_flashdata('msg', 'Créneau modifié avec succès');
            } else {
                $this->session->set_flashdata('msg', 'Échec de la modification du créneau');
            }

            return redirect('C_creneauxhoraires/index'); // Rediriger vers l'index des créneaux horaires
        } else {
            $this->update($id); // Recharger la vue en cas d'erreur de validation
        }
    }

    public function delete($id)
    {
        // Appeler la méthode deleteCreneaux() du modèle en passant l'ID du créneau à supprimer
        if ($this->M_creneauxhoraires->deleteCreneaux($id)) {
            // Message de succès
            $this->session->set_flashdata('msg', 'Créneau supprimé avec succès.');
        } else {
            // Message d'échec
            $this->session->set_flashdata('msg', 'Échec de la suppression du créneau.');
        }

        // Redirection vers la liste des créneaux horaires
        return redirect('C_creneauxhoraires/index');
    }
}
