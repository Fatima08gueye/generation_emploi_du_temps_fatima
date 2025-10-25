<?php

class M_creneauxhoraires extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getCreneaux()
    {
        // Récupérer tous les créneaux horaires de la table "creneauxhoraires" dans la base de données
        $creneaux = $this->db->get('creneauxhoraires');
        // Vérifie si des résultats sont trouvés
        if ($creneaux->num_rows() > 0) {
            return $creneaux->result(); // Retourner les résultats sous forme d'objets
        }
        return []; // Retourner un tableau vide si aucun résultat trouvé
    }

    public function addCreneaux($data)
    {
        // Cette méthode va insérer les données dans la table 'creneauxhoraires'
        return $this->db->insert('creneauxhoraires', $data);  // Si l'insertion réussit, elle retourne TRUE, sinon FALSE
    }

    public function getSingleCreneaux($id)
    {
        // Cette méthode récupère un créneau horaire en fonction de son id
        $creneau = $this->db->get_where('creneauxhoraires', ['idCreneau' => $id]);
        if ($creneau->num_rows() > 0) {
            return $creneau->row();  // Retourne la première ligne du résultat
        }
        return null;  // Si aucun créneau n'est trouvé
    }

    public function updateCreneaux($data, $id)
    {
        // Ajouter une condition WHERE pour cibler l'enregistrement avec l'ID spécifié
        return $this->db->where('idCreneau', $id)
                        ->update('creneauxhoraires', $data); // Exécuter la mise à jour sur la table 'creneauxhoraires'
    }

    public function deleteCreneaux($id)
    {
        // Supprimer l'entrée où l'ID correspond dans la table creneauxhoraires
        return $this->db->delete('creneauxhoraires', ['idCreneau' => $id]);
    }

    // public function get_creneaux_disponibles($idClasse)
    // {
    //     // 1. Récupérer tous les créneaux horaires
    //     $this->db->select('*');
    //     $this->db->from('creneauxhoraires');
    //     $all_creneaux = $this->db->get()->result_array();
    
    //     // 2. Récupérer les créneaux déjà occupés pour cette classe dans la table 'planning'
    //     // Utiliser une jointure sur la table 'planning' et 'creneauxhoraires' pour obtenir les créneaux déjà utilisés
    //     $this->db->select('ch.idCreneau, ch.heuredebut, ch.heurefin, ch.jour');
    //     $this->db->from('planning p');
    //     $this->db->join('creneauxhoraires ch', 'p.jours = ch.jour AND p.heure_debut = ch.heuredebut AND p.heure_fin = ch.heurefin');
    //     $this->db->where('p.idClasse', $idClasse);
    //     $occupied_slots = $this->db->get()->result_array();
    
    //     // 3. Convertir les créneaux occupés en clés pour un accès rapide
    //     $occupied_keys = [];
    //     foreach ($occupied_slots as $slot) {
    //         $occupied_keys[$slot['jour']][$slot['heuredebut'] . '-' . $slot['heurefin']] = true;
    //     }
    
    //     // 4. Filtrer les créneaux disponibles
    //     $available_slots = [];
    //     foreach ($all_creneaux as $creneau) {
    //         $key = $creneau['heuredebut'] . '-' . $creneau['heurefin'];
    //         if (!isset($occupied_keys[$creneau['jour']][$key])) {
    //             $available_slots[] = $creneau; // Ajouter le créneau s'il n'est pas occupé
    //         }
    //     }
    
    //     // 5. Retourner les créneaux disponibles
    //     return $available_slots;
    // }
    
}
