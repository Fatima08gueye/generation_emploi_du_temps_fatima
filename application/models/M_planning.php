<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_planning extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_plannings()
    {
        $this->db->select('classes.nomClasse as classe, planning.jours as jour, planning.heure_debut, planning.heure_fin, 
                           disciplines.codeDiscipline as discipline, salles.libelleSalle as salle, professeurs.nomProfesseur as professeur');
        $this->db->from('planning');
        $this->db->join('classes', 'planning.idClasse = classes.idClasse');
        $this->db->join('disciplines', 'planning.idDiscipline = disciplines.idDiscipline');
        $this->db->join('salles', 'planning.idSalle = salles.idSalle');
        $this->db->join('professeurs', 'planning.idProfesseur = professeurs.idProfesseur');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_heures_utilisees($idClasse, $idDiscipline)
{
    $this->db->select('SUM(TIMESTAMPDIFF(HOUR, heure_debut, heure_fin)) as heures_utilisees');
    $this->db->from('planning');
    $this->db->where('idClasse', $idClasse);
    $this->db->where('idDiscipline', $idDiscipline);
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        return (int)$query->row()->heures_utilisees;
    }
    return 0;
}

 // Vérifie la disponibilité d'une classe
 public function is_class_available($idClasse, $jour, $heure_debut, $heure_fin) {
    $this->db->where('idClasse', $idClasse);
    $this->db->where('jour_planning', $jour);
    $this->db->group_start();
    $this->db->where('heure_debut <=', $heure_debut);
    $this->db->where('heure_fin >', $heure_debut);
    $this->db->or_group_start();
    $this->db->where('heure_debut <', $heure_fin);
    $this->db->where('heure_fin >=', $heure_fin);
    $this->db->group_end();
    $this->db->group_end();
    $query = $this->db->get('planning');
    return $query->num_rows() === 0; // TRUE si disponible
}

// Vérifie la disponibilité d'un professeur
public function is_prof_available($idProfesseur, $jour, $heure_debut, $heure_fin) {
    $this->db->where('idProfesseur', $idProfesseur);
    $this->db->where('jour_planning', $jour);
    $this->db->group_start();
    $this->db->where('heure_debut <=', $heure_debut);
    $this->db->where('heure_fin >', $heure_debut);
    $this->db->or_group_start();
    $this->db->where('heure_debut <', $heure_fin);
    $this->db->where('heure_fin >=', $heure_fin);
    $this->db->group_end();
    $this->db->group_end();
    $query = $this->db->get('planning');
    return $query->num_rows() === 0; // TRUE si disponible
}

// Vérifie la disponibilité d'une salle
public function is_room_available($idSalle, $jour, $heure_debut, $heure_fin) {
    $this->db->where('idSalle', $idSalle);
    $this->db->where('jour_planning', $jour);
    $this->db->group_start();
    $this->db->where('heure_debut <=', $heure_debut);
    $this->db->where('heure_fin >', $heure_debut);
    $this->db->or_group_start();
    $this->db->where('heure_debut <', $heure_fin);
    $this->db->where('heure_fin >=', $heure_fin);
    $this->db->group_end();
    $this->db->group_end();
    $query = $this->db->get('planning');
    return $query->num_rows() === 0; // TRUE si disponible
}
}
    