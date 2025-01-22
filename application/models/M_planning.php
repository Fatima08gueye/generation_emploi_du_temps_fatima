<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_planning extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_planning()
    {
        // Sélectionner les colonnes nécessaires, y compris les informations des clés étrangères
        $this->db->select('planning.id_planning_horaire,planning.jour_planning,planning.heure_debut,planning.heure_fin,
        discipline.codeDiscipline,professeur.nomProfesseur,classe.codeClasse,salle.libelleSalle');
        $this->db->from('planning');

        // Jointures avec les tables associées
        $this->db->join('discipline', 'planning.idDiscipline = discipline.idDiscipline', 'left');
        $this->db->join('professeur', 'planning.idProfesseur = professeur.idProfesseur', 'left');
        $this->db->join('classe', 'planning.idClasse = classe.idClasse', 'left');
        $this->db->join('salle', 'planning.idSalle = salle.idSalle', 'left');

        // Exécuter la requête
        $query = $this->db->get();

        // Retourner le résultat sous forme de tableau
        return $query->result_array();
    }

    // public function get_classes_by_niveau($niveau) {
    //     // Vérifier que le paramètre n'est pas vide
    //     if (empty($niveau)) {
    //         return [];
    //     }
    // }
    // public function generation_par_niveau() {

    // }
}
