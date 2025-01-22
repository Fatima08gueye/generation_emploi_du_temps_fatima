<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_priorite extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_priorite');
        $this->load->model('M_niveau');
        $this->load->model('M_serie');
        $this->load->model('M_discipline');
    }

    public function index()
    {
        $data['priorite'] = $this->M_priorite->getAllPriorite();
        $this->load->view('Priorite/index', $data);
    }

    public function create()
    {
        $data['niveaux'] = $this->M_niveau->getNiveau();
        $data['series'] = $this->M_serie->getAllSeries();
        $data['disciplines'] = $this->M_discipline->get_all_disciplines();
        $this->load->view('Priorite/create', $data);
    }

    public function save()
    {
        $data = [
            'coefficient' => $this->input->post('coefficient'),
            'idNiveau' => $this->input->post('idNiveau'),
            'idSerie' => $this->input->post('idSerie'),
            'idDiscipline' => $this->input->post('idDiscipline'),
        ];

        // Insertion des données
        if ($this->M_priorite->addPriorite($data)) {
            $this->session->set_flashdata('success', 'Priorite ajouté avec succès.');
        } else {
            $this->session->set_flashdata('error', 'Erreur lors de l\'ajout de la Priorite.');
        }

        redirect('C_priorite/index');
    }

    public function update($id)
    {
        $data['priorite'] = $this->M_priorite->getSinglePriorite($id);
        $data['niveaux'] = $this->M_niveau->getNiveau();
        $data['series'] = $this->M_serie->getAllSeries();
        $data['disciplines'] = $this->M_discipline->get_all_disciplines();

        if (!$data['priorite']) {
            $this->session->set_flashdata('error', 'Priorite non trouvé.');
            redirect('C_priorite/index');
        }

        $this->load->view('Priorite/edit', $data);
    }

    public function change($id)
    {
           
        // Données à mettre à jour dans la base
        $data = [
            // 'nbheuresTotal' => $nbheuresTotal,
            'coefficient' =>$this->input-> post('coefficient'),
            'idNiveau' => $this->input->post('idNiveau'),
            'idSerie' => $this->input->post('idSerie'),
            'idDiscipline' => $this->input->post('idDiscipline'),
        ];
        // var_dump($data);
        // die ;
        // Mise à jour des données
        if ($this->M_priorite->updatePriorite($id, $data)) {
            $this->session->set_flashdata('success', 'Priorite mis à jour avec succès.');
        } else {
            $this->session->set_flashdata('error', 'Erreur lors de la mise à jour de la Priorite.');
        }

        redirect('C_priorite/index');
    }

    public function delete($id)
    {
        if ($this->M_priorite->deletePriorite($id)) {
            $this->session->set_flashdata('success', 'Priorite supprimé avec succès.');
        } else {
            $this->session->set_flashdata('error', 'Erreur lors de la suppression de la Priorite.');
        }

        redirect('C_priorite/index');
    }
}
