<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_niveau extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_niveau'); // Charger le modèle M_niveau
    }

    // Liste des niveaux
    public function index()
    {
        $data['niveaux'] = $this->M_niveau->getNiveau(); // Récupère tous les niveaux
        $this->load->view('Niveau/index', $data);   // Charge la vue de liste
    }

    public function create()
    {
        $this->load->view('Niveau/create');    //permet de charger une vue appelée create.php à partir du dossier des vues dans CodeIgniter
    }

    public function save()
    {
        // Définir les règles de validation pour le code et libellé
        $this->form_validation->set_rules('codeNiveau', 'Code Niveau', 'required');
        $this->form_validation->set_rules('libelle', 'Libellé', 'required');
        
        // Si la validation passe
        if ($this->form_validation->run()) {
            // Récupérer les données du formulaire
            $data = $this->input->post();
            
            // Supprimer le bouton submit du tableau de données
            unset($data['submit']);
            
            // Charger le modèle et appeler la méthode pour ajouter le niveau
            $this->load->model('M_niveau');
            
            if ($this->M_niveau->addniveau($data)) {
                $this->session->set_flashdata('msg', 'Niveau ajouté avec succès');
            } else {
                $this->session->set_flashdata('msg', 'Échec de l\'ajout du niveau!');
            }
            
            // Redirection vers la page d'index ou une autre page de gestion des niveaux
            return redirect('C_niveau/index');
        } else {
            // Si la validation échoue, afficher la vue de création
            $this->load->view('C_niveau/create');
        }
    }

    public function update($id)
    {
        $this->load->model('M_niveau');
        $niveau = $this->M_niveau->getSingleniveau($id); // Récupérer les données du niveau
        $this->load->view('Niveau/edit', ['niveau' => $niveau]); // Charger la vue de modification
    }

    public function change($id)
    {
        // Règles de validation
        $this->form_validation->set_rules('codeNiveau', 'Code Niveau', 'required');
        $this->form_validation->set_rules('libelle', 'Libellé', 'required');

        if ($this->form_validation->run()) {
            $data = $this->input->post();
            unset($data['submit']); // Supprimer le bouton submit des données

            $this->load->model('M_niveau');
            if ($this->M_niveau->updateNiveau($data, $id)) {
                $this->session->set_flashdata('msg', 'Niveau modifié avec succès');
            } else {
                $this->session->set_flashdata('msg', 'Échec de la modification du niveau');
            }

            return redirect('C_niveau/index'); // Rediriger vers l'index des niveaux
        } else {
            $this->update($id); // Recharger la vue en cas d'erreur de validation
        }
    }

    public function delete($id)
    {
        // $this->load->model('M_niveau'); // Charger le modèle M_niveau
        
        // Appeler la méthode deleteNiveau() du modèle en passant l'ID du niveau à supprimer
        if ($this->M_niveau->deleteNiveau($id)) {
            // Message de succès
            $this->session->set_flashdata('msg', 'Niveau supprimé avec succès.');
        } else {
            // Message d'échec
            $this->session->set_flashdata('msg', 'Échec de la suppression du niveau.');
        }

        // Redirection vers la liste des niveaux
        return redirect('C_niveau/index');
    }

    
}
