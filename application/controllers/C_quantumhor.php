<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_quantumhor extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_quantumhor');
        $this->load->model('M_niveau');
        $this->load->model('M_serie');
        $this->load->model('M_discipline');
    }

    public function index()
    {
        $data['quantumhor'] = $this->M_quantumhor->getAllQuantumhor();
        $this->load->view('Quantumhor/index', $data);
    }

    public function create()
    {
        $data['niveaux'] = $this->M_niveau->getNiveau();
        $data['series'] = $this->M_serie->getAllSeries();
        $data['disciplines'] = $this->M_discipline->get_all_disciplines();
        $this->load->view('Quantumhor/create', $data);
    }

    public function save()
    {
        $data = [
            'nbheuresTotal' => $this->input->post('nbheuresTotal'),
            'idNiveau' => $this->input->post('idNiveau'),
            'idSerie' => $this->input->post('idSerie'),
            'idDiscipline' => $this->input->post('idDiscipline'),
          

        ];

        // Insertion des données
        if ($this->M_quantumhor->addQuantumhor($data)) {
            $this->session->set_flashdata('success', 'Quantumhoraire ajouté avec succès.');
        } else {
            $this->session->set_flashdata('error', 'Erreur lors de l\'ajout du quantumhoraire.');
        }

        redirect('C_quantumhor/index');
    }

    public function update($id)
    {
        $data['quantumhor'] = $this->M_quantumhor->getSingleQuantumhor($id);
        $data['niveaux'] = $this->M_niveau->getNiveau();
        $data['series'] = $this->M_serie->getAllSeries();
        $data['disciplines'] = $this->M_discipline->get_all_disciplines();

        if (!$data['quantumhor']) {
            $this->session->set_flashdata('error', 'Quantumhoraire non trouvé.');
            redirect('C_quantumhor/index');
        }

        $this->load->view('Quantumhor/edit', $data);
    }

    public function change($id)
    {
           
        // Données à mettre à jour dans la base
        $data = [
            // 'nbheuresTotal' => $nbheuresTotal,
            'nbheuresTotal' =>$this->input-> post('nbheuresTotal'),
            'idNiveau' => $this->input->post('idNiveau'),
            'idSerie' => $this->input->post('idSerie'),
            'idDiscipline' => $this->input->post('idDiscipline'),
           

        ];
        // var_dump($data);
        // die ;
        // Mise à jour des données
        if ($this->M_quantumhor->updateQuantumhor($id, $data)) {
            $this->session->set_flashdata('success', 'Quantumhoraire mis à jour avec succès.');
        } else {
            $this->session->set_flashdata('error', 'Erreur lors de la mise à jour du quantumhoraire.');
        }

        redirect('C_quantumhor/index');
    }

    public function delete($id)
    {
        if ($this->M_quantumhor->deleteQuantumhor($id)) {
            $this->session->set_flashdata('success', 'Quantumhoraire supprimé avec succès.');
        } else {
            $this->session->set_flashdata('error', 'Erreur lors de la suppression du quantumhoraire.');
        }

        redirect('C_quantumhor/index');
    }
}
