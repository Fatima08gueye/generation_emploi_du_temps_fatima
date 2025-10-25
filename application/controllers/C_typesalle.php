<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_typesalle extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_typesalle');
    }

    public function index() {
        $data['typesalles'] = $this->M_typesalle->getAllTypes();
        $this->load->view('V_typesalle/index', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'libelle' => $this->input->post('libelle')
            );
            $this->M_typesalle->add($data);
            redirect('C_typesalle');
        } else {
            $this->load->view('V_typesalle/create');
        }
    }

    public function edit($idTypeSalle) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'libelle' => $this->input->post('libelle')
            );
            $this->M_typesalle->update($idTypeSalle, $data);
            redirect('C_typesalle');
        } else {
            $data['typesalle'] = $this->M_typesalle->getById($idTypeSalle);
            $this->load->view('V_typesalle/edit', $data);
        }
    }

    public function delete($idTypeSalle) {
        $this->M_typesalle->delete($idTypeSalle);
        redirect('C_typesalle');
    }
}
