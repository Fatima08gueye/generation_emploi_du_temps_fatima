<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_discipline extends CI_Model {

    public function get_all_disciplines() {
        $query = $this->db->get('discipline');
        return $query->result();
    }


    public function get_by_id($idDiscipline) {


$query = $this->db->get_where('discipline', array('idDiscipline' => $idDiscipline));
        return $query->row();
    }

    public function insert($data) {
        return $this->db->insert('discipline', $data);
    }

    public function update($idDiscipline, $data) {
        $this->db->where('idDiscipline', $idDiscipline);
        return $this->db->update('discipline', $data);
    }

    public function delete($idDiscipline) {
        $this->db->where('idDiscipline', $idDiscipline);
        return $this->db->delete('discipline');
    }
}