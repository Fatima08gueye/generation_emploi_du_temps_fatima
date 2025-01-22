<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_cours extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_cours');
        $this->load->model('M_discipline');
        $this->load->model('M_salle');
        $this->load->model('M_professeur');
        $this->load->model('M_classes');
    }

    public function index() {
        $data['cours'] = $this->M_cours->get_all();
        $this->load->view('Cours/index', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'idDiscipline' => $this->input->post('idDiscipline'),
                'idSalle' => $this->input->post('idSalle'),
                'idProfesseur' => $this->input->post('idProfesseur'),
                'idClasse' => $this->input->post('idClasse')
            );
            $this->M_cours->insert($data);
            redirect('C_cours');
        } else {
            $data['disciplines'] = $this->M_discipline->get_all_disciplines();
            $data['salles'] = $this->M_salle->getAllSalles();
            $data['professeurs'] = $this->M_professeur->get_all_professeurs();
            $data['classes'] = $this->M_classes->getClasses();
            $this->load->view('Cours/create', $data);
        }
    }

    public function edit($idCours) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'idDiscipline' => $this->input->post('idDiscipline'),
                'idSalle' => $this->input->post('idSalle'),
                'idProfesseur' => $this->input->post('idProfesseur'),
                'idClasse' => $this->input->post('idClasse')
            );
            $this->M_cours->update($idCours, $data);
            redirect('C_cours');
        } else {
            $data['cours'] = $this->M_cours->get_by_id($idCours);
            $data['disciplines'] = $this->M_discipline->get_all_disciplines();
            $data['salles'] = $this->M_salle->getAllSalles();
            $data['professeurs'] = $this->M_professeur->get_all_professeurs();
            $data['classes'] = $this->M_classes->getClasses();
            $this->load->view('Cours/edit', $data);
        }
    }

    public function delete($idCours) {
        $this->M_cours->delete($idCours);
        redirect('C_cours');
    }
}
