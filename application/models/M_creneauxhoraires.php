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
}
