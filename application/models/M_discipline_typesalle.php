<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_discipline_typesalle extends CI_Model {

    // Récupérer toutes les associations
    public function getAll() {
        $this->db->select('dts.id, d.codeDiscipline, ts.libelle as typeSalle');
        $this->db->from('discipline_typesalle dts');
        $this->db->join('typesalle ts', 'dts.idtypeSalle = ts.idtypeSalle', 'left');
        $this->db->join('discipline d', 'dts.idDiscipline = d.idDiscipline', 'left');
        return $this->db->get()->result();
    }

      public function getById($id) {
        return $this->db->get_where('discipline_typesalle', ['id' => $id])->row();
    }

    // Ajouter une association
    public function add($data) {
        $insertData = [
            'idDiscipline' => $data['idDiscipline'],
            'idtypeSalle'  => $data['idtypeSalle']
        ];
        return $this->db->insert('discipline_typesalle', $insertData);
    }
    
    public function update($id, $data) {
    return $this->db->where('id', $id)->update('discipline_typesalle', $data);
}


    // Supprimer une association
    public function delete($id) {
        return $this->db->where('id', $id)->delete('discipline_typesalle');
    }
}
