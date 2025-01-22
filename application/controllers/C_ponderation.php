<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_ponderation extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_ponderation');
        $this->load->model('M_niveau');
    }

    public function index() {
        $data['ponderations'] = $this->M_ponderation->get_all();
        $this->load->view('V_ponderation/index', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'codePonderation' => $this->input->post('codePonderation'),
                'idNiveau' => $this->input->post('idNiveau')
            );
            $this->M_ponderation->insert($data);
            redirect('C_ponderation');
        } else {
            $data['niveaux'] = $this->M_niveau->getNiveau();
            $this->load->view('V_ponderation/create', $data);
        }
    }

    public function edit($idPonderation) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'codePonderation' => $this->input->post('codePonderation'),
                'idNiveau' => $this->input->post('idNiveau')
            );
            $this->M_ponderation->update($idPonderation, $data);
            redirect('C_ponderation');
        } else {
            $data['ponderation'] = $this->M_ponderation->get_by_id($idPonderation);
            $data['niveaux'] = $this->M_niveau->getNiveau();
            $this->load->view('V_ponderation/edit', $data);
        }
    }

    public function delete($idPonderation) {
        $this->M_ponderation->delete($idPonderation);
        redirect('C_ponderation');
    }
}
