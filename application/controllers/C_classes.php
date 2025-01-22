<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_classes extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_classes');
        $this->load->model('M_niveau');
        $this->load->model('M_salle');
        $this->load->model('M_serie');
    }

    public function index()
    {
        $data['classes'] = $this->M_classes->getClasses();
        $this->load->view('Classes/index', $data);
    }

    public function create()
    {
        $data['niveaux'] = $this->M_niveau->getNiveau();
        $data['salles'] = $this->M_salle->getAllSalles();
        $data['series'] = $this->M_serie->getAllSeries();
        $this->load->view('Classes/create', $data);
    }

    public function save()
    {
        // Données à insérer dans la base
        $data = [
        'nomClasse' => $this->input->post('nomClasse'),
        'idNiveau' => $this->input->post('idNiveau'),
        'idSalle' => $this->input->post('idSalle'),
        'idSerie' => $this->input->post('idSerie'),
    ];

        // Insertion des données
        if ($this->M_classes->addClass($data)) {
            $this->session->set_flashdata('success', 'Classe ajoutée avec succès.');
        } else {
            $this->session->set_flashdata('error', 'Erreur lors de l\'ajout de la classe.');
        }

        redirect('C_classes/index');
    }

    public function update($id)
    {
        $data['classes'] = $this->M_classes->getSingleClass($id);
        $data['niveaux'] = $this->M_niveau->getNiveau();
        $data['salles'] = $this->M_salle->getAllSalles();
        $data['series'] = $this->M_serie->getAllSeries();

        if (!$data['classes']) {
            $this->session->set_flashdata('error', 'Classe non trouvée.');
            redirect('C_classes/index');
        }

        $this->load->view('Classes/edit', $data);
    }

    public function change($id)
    {
        // Données à mettre à jour dans la base
        $data = [
            'nomClasse' => $this->input->post('nomClasse'),
            'idNiveau' => $this->input->post('idNiveau'),
            'idSalle' => $this->input->post('idSalle'),
            'idSerie' => $this->input->post('idSerie'),
        ];

        // Mise à jour des données
        if ($this->M_classes->updateClass($id, $data)) {
            $this->session->set_flashdata('success', 'Classe mise à jour avec succès.');
        } else {
            $this->session->set_flashdata('error', 'Erreur lors de la mise à jour de la classe.');
        }

        redirect('C_classes/index');
    }

    public function delete($id)
    {
        if ($this->M_classes->deleteClass($id)) {
            $this->session->set_flashdata('success', 'Classe supprimée avec succès.');
        } else {
            $this->session->set_flashdata('error', 'Erreur lors de la suppression de la classe.');
        }

        redirect('C_classes/index');
    }
}
