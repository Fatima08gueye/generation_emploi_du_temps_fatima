<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_professeur extends CI_Model
{
    /**
     *  Récupère tous les professeurs avec leur corps
     */
    public function get_all_professeurs()
    {
        return $this->db->select('professeur.*, corps.libelle as corps_libelle')
            ->from('professeur')
            ->join('corps', 'professeur.idCorps = corps.idCorps', 'left')
            ->get()
            ->result();
    }

    /**
     *  Récupère un professeur par son ID
     */
    public function get_by_id($idProfesseur)
    {
        return $this->db->select('professeur.*, corps.libelle as corps_libelle')
            ->from('professeur')
            ->join('corps', 'professeur.idCorps = corps.idCorps', 'left')
            ->where('idProfesseur', $idProfesseur)
            ->get()
            ->row();
    }

    /**
     *  Ajoute un nouveau professeur
     */
    public function insert($data)
    {
        return $this->db->insert('professeur', $data);
    }

    /**
     *  Met à jour un professeur
     */
    public function update($idProfesseur, $data)
    {
        return $this->db->where('idProfesseur', $idProfesseur)
            ->update('professeur', $data);
    }

    /**
     *  Supprime un professeur
     */
    public function delete($idProfesseur)
    {
        return $this->db->where('idProfesseur', $idProfesseur)
            ->delete('professeur');
    }

    /**
     *  Récupère tous les corps de professeurs
     */
    public function get_corps()
    {
        return $this->db->get('corps')->result();
    }

    /**
     *  Récupère les professeurs disponibles sur un créneau donné
     */
  
    /**
     *  Vérifie si un professeur est occupé sur un créneau donné
     * @param int $idProfesseur - ID du professeur
     * @param string $jour - Jour du créneau (ex: "Lundi")
     * @param string $heure_debut - Heure de début (ex: "08:00:00")
     * @param string $heure_fin - Heure de fin (ex: "10:00:00")
     * @return bool - true s'il est occupé, false sinon
     */
    // public function check_professeur_occupe($idProfesseur, $jour, $heure_debut, $heure_fin)
    // {
    //     $this->db->from('planning');
    //     $this->db->where('idProfesseur', $idProfesseur);
    //     $this->db->where('jour_planning', $jour);
    //     $this->db->group_start(); // ( ... )
    //         $this->db->where('heure_debut <=', $heure_debut);
    //         $this->db->where('heure_fin >', $heure_debut);
    //     $this->db->or_group_start(); // OR ( ... )
    //         $this->db->where('heure_debut <', $heure_fin);
    //         $this->db->where('heure_fin >=', $heure_fin);
    //     $this->db->or_group_start(); // OR ( ... )
    //         $this->db->where('heure_debut >=', $heure_debut);
    //         $this->db->where('heure_fin <=', $heure_fin);
    //     $this->db->group_end();

    //      echo "<pre>";
    // var_dump($result);
    // echo "</pre>";


    //     return $this->db->count_all_results() > 0;
    // }

    /**
     *  Récupère les professeurs enseignant une discipline spécifique
     */
  
    /**
     * Vérifie si un professeur enseigne une discipline spécifique
     */
    // public function check_discipline_by_professeur($idProfesseur, $idDiscipline)
    // {
    //     return $this->db->from('planning')
    //         ->where('idProfesseur', $idProfesseur)
    //         ->where('idDiscipline', $idDiscipline)
    //         ->count_all_results() > 0;
    // }

    /**
     *  Récupère l'emploi du temps d'un professeur
      */
    // public function get_occupation_professeur($idProfesseur)
    // {
    //     return $this->db->select('pl.jour_planning, pl.heure_debut, pl.heure_fin, d.codeDiscipline, c.nomClasse')
    //         ->from('planning pl')
    //         ->join('discipline d', 'pl.idDiscipline = d.idDiscipline', 'inner')
    //         ->join('classe c', 'pl.idClasse = c.idClasse', 'inner')
    //         ->where('pl.idProfesseur', $idProfesseur)
    //         ->get()
    //         ->result();
    // }
    public function get_credit_horaire_max($idProf) {
        $this->db->select('c.tauxHoraire');
        $this->db->from('professeur p');
        $this->db->join('corps cr', 'cr.idCorps = p.idCorps');
        $this->db->join('credit c', 'c.idCredit = cr.idCredit');
        $this->db->where('p.idProfesseur', $idProf);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
            // Convertir HH:MM:SS en minutes
            list($h, $m, $s) = explode(':', $row->tauxHoraire);
            return ($h * 60) + $m + round($s / 60);
        }
        return 0;
    }
    
    
    
    // // ✅ Récupérer le taux horaire max pour un professeur donné
    public function get_credit_max_professeur($idProfesseur) {
        $this->db->select('TIME_TO_SEC(credithoraire.tauxHoraire) / 3600 AS credit_heures');
        $this->db->from('professeur');
        $this->db->join('corps', 'corps.idCorps = professeur.idCorps');
        $this->db->join('credithoraire', 'credithoraire.idCredit = corps.idCredit');
        $this->db->where('professeur.idProfesseur', $idProfesseur);
        $query = $this->db->get();
        return $query->row()->credit_heures ?? 0;
    }
    
}
