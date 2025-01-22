<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_credithoraire extends CI_Model {

    public function get_all_credithoraire() {
        $query = $this->db->get('credithoraire');
        return $query->result();
    }

    public function get_by_id($idCredit) {
        $query = $this->db->get_where('credithoraire', array('idCredit' => $idCredit));
        return $query->row();
    }

    public function insert($data) {
        return $this->db->insert('credithoraire', $data);
    }

    public function update($idCredit, $data) {
        $this->db->where('idCredit', $idCredit);
        return $this->db->update('credithoraire', $data);
    }

    public function delete($idCredit) {
        $this->db->where('idCredit', $idCredit);
        return $this->db->delete('credithoraire');
    }

    public function get_credit_by_professeur($idProfesseur) {
        $this->db->select('c.tauxHoraire');
        $this->db->from('professeur p');
        $this->db->join('corps co', 'p.idCorps = co.idCorps');
        $this->db->join('credithoraire c', 'co.idCredit = c.idCredit');
        $this->db->where('p.idProfesseur', $idProfesseur);
        $query = $this->db->get();
        $result = $query->row();
        return $result ? (int)$result->tauxHoraire : 0;
    }
}
