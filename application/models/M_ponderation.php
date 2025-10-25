<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_ponderation extends CI_Model
{

    // Fonction pour obtenir tous les enregistrements de la table pondération
    public function get_all()
    {
        $this->db->select('ponderation.*, niveau.libelle as niveau');
        $this->db->from('ponderation');
        $this->db->join('niveau', 'ponderation.idNiveau = niveau.idNiveau');
        $query = $this->db->get();
        return $query->result();
    }

    // Fonction pour obtenir une pondération par ID
    public function get_by_id($idPonderation)
    {
        $query = $this->db->get_where('ponderation', array('idPonderation' => $idPonderation));
        return $query->row();
    }

    // Fonction pour insérer une nouvelle pondération
    public function insert($data)
    {
        return $this->db->insert('ponderation', $data);
    }

    // Fonction pour mettre à jour une pondération existante
    public function update($idPonderation, $data)
    {
        $this->db->where('idPonderation', $idPonderation);
        return $this->db->update('ponderation', $data);
    }

    // Fonction pour supprimer une pondération
    public function delete($idPonderation)
    {
        $this->db->where('idPonderation', $idPonderation);
        return $this->db->delete('ponderation');
    }

    // Fonction pour obtenir les niveaux ordonnés par pondération décroissante
    public function get_niveaux_ordered_by_ponderation()
    {
        $this->db->select('niveau.idNiveau, niveau.libelle, ponderation.codePonderation');
        $this->db->from('ponderation');
        $this->db->join('niveau', 'ponderation.idNiveau = niveau.idNiveau');
        $this->db->order_by('ponderation.codePonderation', 'DESC'); // Trier par codePonderation décroissant
        // $this->db->where('idNiveau', $idNiveau);
        $query = $this->db->get();

        return $query->result();
    }

    // public function get_niveau_by_id($idNiveau)
    // {
    //     return $this->db->get_where('niveau', ['idNiveau' => $idNiveau])->row();
    // }
}
