<?php

class C_discipline extends CI_Controller {

public function __construct() {
    parent::__construct();
    $this->load->model('M_discipline');  // Charger le modèle
}

// Afficher la liste des disciplines
public function index() {
    $data['disciplines'] = $this->M_discipline->get_all_disciplines();  // Récupérer toutes les disciplines
    $this->load->view('V_discipline/index', $data);  // Charger la vue 'index'
}

// Afficher le formulaire pour ajouter une nouvelle discipline
public function create() {
    $this->load->view('V_discipline/create');  // Charger la vue 'create'
}

// Enregistrer une nouvelle discipline
public function store() {
    // Récupérer les données du formulaire
    $data = array(
        'codeDiscipline' => $this->input->post('codeDiscipline'),
        'libelle' => $this->input->post('libelle')
    );
    $this->M_discipline->insert($data);  // Ajouter la discipline au modèle
    redirect('C_discipline/index');  // Rediriger vers la page des disciplines
}

// Afficher le formulaire d'édition d'une discipline
public function edit($id) {
    $data['discipline'] = $this->M_discipline->get_by_id($id);  // Récupérer la discipline à éditer
    $this->load->view('V_discipline/edit', $data);  // Charger la vue 'edit'
}

// Mettre à jour une discipline
public function update($id) {
    // Récupérer les données du formulaire
    $data = array(
        'codeDiscipline' => $this->input->post('codeDiscipline'),
        'libelle' => $this->input->post('libelle')
    );
    $this->M_discipline->update($id, $data);  // Mettre à jour la discipline
    redirect('C_discipline/index');  // Rediriger vers la page des disciplines
}

// Supprimer une discipline
public function delete($id) {
    $this->M_discipline->delete($id);  // Supprimer la discipline
    redirect('C_discipline/index');  // Rediriger vers la page des disciplines
}
}
