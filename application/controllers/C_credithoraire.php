<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_credithoraire extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_credithoraire');
    }

    public function index() {
        $data['credits'] = $this->M_credithoraire->get_all_credithoraire();
        $this->load->view('V_credithoraire/index', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'tauxHoraire' => $this->input->post('tauxHoraire'). ':00:00'
            );
          
            $this->M_credithoraire->insert($data);
            redirect('C_credithoraire');
        } else {
            $this->load->view('V_credithoraire/create');
        }
    }

    public function edit($idCredit) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'tauxHoraire' => $this->input->post('tauxHoraire'). ':00:00'
            );
      
            $this->M_credithoraire->update($idCredit, $data);
            redirect('C_credithoraire');
        } else {
            $data['credit'] = $this->M_credithoraire->get_by_id($idCredit);
            $this->load->view('V_credithoraire/edit', $data);
        }
    }

    public function delete($idCredit) {
        $this->M_credithoraire->delete($idCredit);
        redirect('C_credithoraire');
    }
}
