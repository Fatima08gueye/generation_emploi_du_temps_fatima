<?php

class M_niveau extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getNiveau()
    {
        // Récupérer tous les articles de la table "niveau" dans la base de données
        $niveau = $this->db->get('niveau');
        // Vérifie si des résultats sont trouvés
        if ($niveau->num_rows() > 0) {
            return $niveau->result(); // Retourner les résultats sous forme d'objets
        }
        return []; // Retourner un tableau vide si aucun résultat trouvé
    }

    public function addniveau($data)
    {
        // Cette méthode va insérer les données dans la table 'niveau'
        return $this->db->insert('niveau', $data);  // Si l'insertion réussit, elle retourne TRUE, sinon FALSE
    }

    public function getSingleniveau($id)
    {
        // Cette méthode récupère un niveau en fonction de son idNiveau
        $niveau = $this->db->get_where('niveau', ['idNiveau' => $id]);
        if ($niveau->num_rows() > 0) {
            return $niveau->row();  // Retourne la première ligne du résultat
        }
        return null;  // Si aucun niveau n'est trouvé
    }

    public function updateNiveau($data, $id)
    {
        // Ajouter une condition WHERE pour cibler l'enregistrement avec l'ID spécifié
        return $this->db->where('idNiveau', $id)
            ->update('niveau', $data); // Exécuter la mise à jour sur la table 'niveau'
    }

    public function deleteNiveau($id)
    {
        // Supprimer l'entrée où l'ID correspond dans la table niveau
        return $this->db->delete('niveau', ['idNiveau' => $id]);
    }
    public function get_niveau_by_id($id)
    {
        $query = $this->db->get_where('niveau', ['idNiveau' => $id]);
        return $query->row(); // ou ->row_array() selon ton besoin
    }
}
