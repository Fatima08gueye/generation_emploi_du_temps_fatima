<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_typesalle extends CI_Model {

    // Récupérer tous les types de salle
    public function getAllTypes() {
        $query = $this->db->get('typesalle'); // sélectionne toutes les lignes de la table typesalle.
        return $query->result();
    }

    // Récupérer un type de salle par ID
    public function getById($id) {
        return $this->db->get_where('typesalle', ['idtypeSalle' => $id])->row();
    }

    // Ajouter un nouveau type de salle
    public function add($data) {
        return $this->db->insert('typesalle', $data);
    }

    // Mettre à jour un type de salle
    public function update($id, $data) {
        return $this->db->where('idtypeSalle', $id)
                        ->update('typesalle', $data);
    }

    // Supprimer un type de salle
    public function delete($id) {
        return $this->db->where('idtypeSalle', $id)
                        ->delete('typesalle');
    }
}
