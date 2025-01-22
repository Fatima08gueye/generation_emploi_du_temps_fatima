<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_salle extends CI_Model
{
    // Récupérer toutes les salles
    public function getAllSalles()
    {
        // Récupérer toutes les salles de la table 'salle'
        $query = $this->db->get('salle');
        
        // Vérifie si des résultats sont trouvés
        if ($query->num_rows() > 0) {
            return $query->result();  // Retourne les résultats sous forme d'objets
        } else {
            return [];  // Retourne un tableau vide si aucun résultat trouvé
        }
    }

    // Ajouter une nouvelle salle
    public function addSalle($data)
    {
        return $this->db->insert('salle', $data);
    }

    // Récupérer une salle par son ID
    public function getSinglesalle($id)
    {
        $salle = $this->db->get_where('salle', ['idSalle' => $id]);
        if ($salle->num_rows() > 0) {
            return $salle->row(); // Retourne un seul enregistrement
        }
        return null;
    }

    // Mettre à jour une salle existante
    public function updateSalle($data, $id)
    {
        return $this->db->where('idSalle', $id)
                    ->update('salle', $data);
    }

    // Supprimer une salle
    public function deleteSalle($id)
    {
        return $this->db->delete('salle', ['idSalle' => $id]);
    }
}
