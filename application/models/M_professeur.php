<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_professeur extends CI_Model {

    public function get_all_professeurs() {
        $this->db->select('professeur.*, corps.libelle as corps_libelle');
        $this->db->from('professeur');
        $this->db->join('corps', 'professeur.idCorps = corps.idCorps', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_by_id($idProfesseur) {
        $this->db->select('professeur.*, corps.libelle as corps_libelle');
        $this->db->from('professeur');
        $this->db->join('corps', 'professeur.idCorps = corps.idCorps', 'left');
        $this->db->where('idProfesseur', $idProfesseur);
        $query = $this->db->get();
        return $query->row();
    }

    public function insert($data) {
        return $this->db->insert('professeur', $data);
    }

    public function update($idProfesseur, $data) {
        $this->db->where('idProfesseur', $idProfesseur);
        return $this->db->update('professeur', $data);
    }

    public function delete($idProfesseur) {
        $this->db->where('idProfesseur', $idProfesseur);
        return $this->db->delete('professeur');
    }

    public function get_corps() {
        $query = $this->db->get('corps');
        return $query->result();
    }
}