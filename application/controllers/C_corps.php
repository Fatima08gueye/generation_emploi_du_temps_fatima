<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_corps extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_corps');
    }

    public function index() {
        $data['corps'] = $this->M_corps->get_all_corps();
        $this->load->view('V_corps/index', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'libelle' => $this->input->post('libelle'),
                'code' => $this->input->post('code'),
                'idCredit' => $this->input->post('idCredit')
            );
            $this->M_corps->insert($data);
            redirect('C_corps');
        } else {
            $data['credits'] = $this->M_corps->get_credits();
            $this->load->view('V_corps/create', $data);
        }
    }

    public function edit($idCorps) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'libelle' => $this->input->post('libelle'),
                'code' => $this->input->post('code'),
                'idCredit' => $this->input->post('idCredit')
            );
            $this->M_corps->update($idCorps, $data);
            redirect('C_corps');
        } else {
            $data['corps'] = $this->M_corps->get_by_id($idCorps);
            $data['credits'] = $this->M_corps->get_credits();
            $this->load->view('V_corps/edit', $data);
        }
    }

    public function delete($idCorps) {
        $this->M_corps->delete($idCorps);
        redirect('C_corps');
    }
}
