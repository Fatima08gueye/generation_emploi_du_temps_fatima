<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_serie extends CI_Model
{
    // Récupérer toutes les séries
    public function getAllSeries()
    {
        // Récupérer toutes les séries de la table 'serie'
        $query = $this->db->get('serie');
        
        // Vérifie si des résultats sont trouvés
        if ($query->num_rows() > 0) {
            return $query->result();  // Retourne les résultats sous forme d'objets
        } else {
            return [];  // Retourne un tableau vide si aucun résultat trouvé
        }
    }

    // Ajouter une nouvelle série
    public function addSerie($data)
    {
        return $this->db->insert('serie', $data);
    }

    // Récupérer une série par son ID
    public function getSingleserie($id)
    {
        $serie = $this->db->get_where('serie', ['idSerie' => $id]);
        if ($serie->num_rows() > 0) {
            return $serie->row(); // Retourne un seul enregistrement
        }
        return null;
    }

    // Mettre à jour une série existante
    public function updateSerie($data, $id)
    {
        return $this->db->where('idSerie', $id)
                    ->update('serie', $data);
    }

    // Supprimer une série
    public function deleteSerie($id)
    {
        return $this->db->delete('serie', ['idSerie' => $id]);
    }
}
