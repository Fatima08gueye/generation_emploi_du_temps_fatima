<?php

class C_professeur extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_professeur');
    }

    public function index()
    {
        $data['professeurs'] = $this->M_professeur->get_all_professeurs();
        $this->load->view('V_professeur/index', $data);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nomProfesseur' => $this->input->post('nomProfesseur'),
                'prenomProfesseur' => $this->input->post('prenomProfesseur'),
                'email' => $this->input->post('email'),
                'emailPro' => $this->input->post('emailPro'),
                'idCorps' => $this->input->post('idCorps'),
                'IEN' => $this->input->post('IEN'),
            ];
            $this->M_professeur->insert($data);
            redirect('C_professeur');
        } else {
            $data['corps'] = $this->M_professeur->get_corps();
            $this->load->view('V_professeur/create', $data);
        }
    }

    public function edit($idProfesseur)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nomProfesseur' => $this->input->post('nomProfesseur'),
                'prenomProfesseur' => $this->input->post('prenomProfesseur'),
                'email' => $this->input->post('email'),
                'emailPro' => $this->input->post('emailPro'),
                'idCorps' => $this->input->post('idCorps'),
                'IEN' => $this->input->post('IEN'),
            ];
            $this->M_professeur->update($idProfesseur, $data);
            redirect('C_professeur');
        } else {
            $data['professeur'] = $this->M_professeur->get_by_id($idProfesseur);
            $data['corps'] = $this->M_professeur->get_corps();
            $this->load->view('V_professeur/edit', $data);
        }
    }

    public function delete($idProfesseur)
    {
        $this->M_professeur->delete($idProfesseur);
        redirect('C_professeur');
    }
}
