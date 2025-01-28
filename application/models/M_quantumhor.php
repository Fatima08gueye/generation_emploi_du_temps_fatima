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
            log_message('error', 'Erreur lors de l\'insertion dans la table quantumhor : ' . $this->db->last_query());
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
        return $this->db->delete('quantumhor', ['idQuantum' => $id]);
    }
 /**
     * Récupère les quanta horaires pour un niveau et une série.
     *
     * @param int $idNiveau L'ID du niveau
     * @param int $idSerie L'ID de la série
     * @return array Liste des quanta horaires
     */
    public function get_quantum_by_niveau_serie($idNiveau, $idSerie)
    {
        $this->db->select('q.idQuantum, q.nbheuresTotal, d.idDiscipline, d.codeDiscipline as discipline');
        $this->db->from('quantumhor q');
        $this->db->join('discipline d', 'q.idDiscipline = d.idDiscipline');
        $this->db->where('q.idNiveau', $idNiveau);
        $this->db->where('q.idSerie', $idSerie);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        }

        return [];
    }
}
?>
