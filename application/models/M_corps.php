<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_corps extends CI_Model {

    public function get_all_corps() {
        $this->db->select('corps.*, credithoraire.tauxHoraire');
        $this->db->from('corps');
        $this->db->join('credithoraire', 'corps.idCredit = credithoraire.idCredit', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_by_id($idCorps) {
        $this->db->select('corps.*, credithoraire.tauxHoraire');
        $this->db->from('corps');
        $this->db->join('credithoraire', 'corps.idCredit = credithoraire.idCredit', 'left');
        $this->db->where('idCorps', $idCorps);
        $query = $this->db->get();
        return $query->row();
    }

    public function insert($data) {
        return $this->db->insert('corps', $data);
    }

    public function update($idCorps, $data) {
        $this->db->where('idCorps', $idCorps);
        return $this->db->update('corps', $data);
    }

    public function delete($idCorps) {
        $this->db->where('idCorps', $idCorps);
        return $this->db->delete('corps');
    }

    public function get_credits() {
        $query = $this->db->get('credithoraire');
        return $query->result();
    }
}
