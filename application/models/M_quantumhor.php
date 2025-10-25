<?php

class M_quantumhor extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Récupérer tous les quantumhoraires avec jointures
     public function getAllQuantumhor()
    {
        $this->db->select('quantumhor.*, niveau.libelle as niveau, serie.libelle as serie, discipline.libelle as discipline');
        $this->db->from('quantumhor');
        $this->db->join('niveau', 'quantumhor.idNiveau = niveau.idNiveau', 'left');
        $this->db->join('serie', 'quantumhor.idSerie = serie.idSerie', 'left');
        $this->db->join('discipline', 'quantumhor.idDiscipline = discipline.idDiscipline', 'left');
        $this->db->order_by('niveau.libelle,serie.libelle, discipline.libelle', 'DESC');
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return [];
        }
    }


    // Ajouter un nouveau quantumhoraire
    public function addQuantumhor($data)
    {
        if ($this->db->insert('quantumhor', $data)) {
            return true;
        } else {
            log_message('error', 'Erreur lors de l\'insertion dans la table quantumhor : '.$this->db->last_query());

            return false;
        }
    }

    // Récupérer un quantumhoraire par ID
    public function getSingleQuantumhor($id)
    {
        $this->db->select('quantumhor.*, niveau.libelle as niveau, serie.libelle as serie, discipline.libelle as discipline');
        $this->db->from('quantumhor');
        $this->db->join('niveau', 'quantumhor.idNiveau = niveau.idNiveau', 'left');
        $this->db->join('serie', 'quantumhor.idSerie = serie.idSerie', 'left');
        $this->db->join('discipline', 'quantumhor.idDiscipline = discipline.idDiscipline', 'left');
        $this->db->where('quantumhor.idQuantum', $id);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return null;
        }
    }

    // Mettre à jour un quantumhoraire
    public function updateQuantumhor($id, $data)
    {
        $this->db->where('idQuantum', $id);

        return $this->db->update('quantumhor', $data);
    }

    // Supprimer un quantumhoraire
    public function deleteQuantumhor($id)
    {
        return $this->db->delete('quantumhor', ['idQuantum' =>$id]);
}
// Quantumhor_model.php
public function get_quantum_par_niveau_serie_discipline($idNiveau, $idSerie, $idDiscipline) {
    $this->db->select('nbheuresTotal');
    $this->db->from('quantumhor');
    $this->db->where('idNiveau', $idNiveau);
    $this->db->where('idSerie', $idSerie);
    $this->db->where('idDiscipline', $idDiscipline);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
        return $query->row()->nbheuresTotal;
    }
    return null;
}

}