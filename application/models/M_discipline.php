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

//   public function get_disciplines_by_priorite($idNiveau, $idSerie)
//   {
//       $this->db->select('d.*, p.coefficient');
//       $this->db->from('discipline d');
//       $this->db->join('priorite p', 'p.idDiscipline = d.idDiscipline');
//       $this->db->where('p.idNiveau', $idNiveau);
//       $this->db->where('p.idSerie', $idSerie);
//       $this->db->order_by('p.coefficient', 'DESC');
//       return $this->db->get()->result();
//   }
  
    // Obtenir les types de salle associés à une discipline
    public function get_types_salle_by_discipline($idDiscipline) {
        $this->db->select('d.idDiscipline, d.libelle as discipline, ts.idtypeSalle, ts.libelle as typeSalle');
        $this->db->from('discipline_typesalle dt');
        $this->db->join('discipline d', 'dt.idDiscipline = d.idDiscipline');
        $this->db->join('typesalle ts', 'dt.idtypeSalle = ts.idtypeSalle');
        $this->db->where('d.idDiscipline', $idDiscipline);
        return $this->db->get()->result();
    }

    // Obtenir les salles disponibles pour une discipline
    public function get_salles_by_discipline($idDiscipline) {
        $this->db->select('d.libelle as discipline, s.idSalle, s.libelleSalle, ts.libelle as typeSalle');
        $this->db->from('discipline_typesalle dt');
        $this->db->join('discipline d', 'dt.idDiscipline = d.idDiscipline');
        $this->db->join('typesalle ts', 'dt.idtypeSalle = ts.idtypeSalle');
        $this->db->join('salle s', 's.idtypeSalle = ts.idtypeSalle');
        $this->db->where('d.idDiscipline', $idDiscipline);
        return $this->db->get()->result();
    }
}
    
