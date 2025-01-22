<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_cours extends CI_Model {

    public function get_all() {
        $this->db->select('cours.*, discipline.libelle as discipline, salle.libelleSalle as salle, professeur.nomProfesseur as professeur, classe.nomClasse as classe');
        $this->db->from('cours');
        $this->db->join('discipline', 'cours.idDiscipline = discipline.idDiscipline');
        $this->db->join('salle', 'cours.idSalle = salle.idSalle');
        $this->db->join('professeur', 'cours.idProfesseur = professeur.idProfesseur');
        $this->db->join('classe', 'cours.idClasse = classe.idClasse');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_by_id($idCours) {
        $query = $this->db->get_where('cours', array('idCours' => $idCours));
        return $query->row();
    }

    public function insert($data) {
        return $this->db->insert('cours', $data);
    }

    public function update($idCours, $data) {
        $this->db->where('idCours', $idCours);
        return $this->db->update('cours', $data);
    }

    public function delete($idCours) {
        $this->db->where('idCours', $idCours);
        return $this->db->delete('cours');
    }
   
   //Methode pour recuperer les cours 


public function get_cours_by_discipline_and_classe($idDiscipline, $idNiveau,$idSerie) {
    $this->db->select('*');
    $this->db->from('cours');
    $this->db->join('classe', 'cours.idClasse = classe.idClasse', 'inner');
    $this->db->where('cours.idDiscipline', $idDiscipline);
    $this->db->where('classe.idNiveau', $idNiveau);
    $this->db->where('classe.idSerie', $idSerie);
    $query = $this->db->get();
    return $query->result(); // Renvoie la liste des cours sous forme d'objets
}

}
