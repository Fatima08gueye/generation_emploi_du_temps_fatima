<?php
class M_priorite extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Récupérer tous les quantumhoraires avec jointures
    public function getAllPriorite()
{
    $this->db->select('priorite.*, niveau.libelle as niveau, serie.libelle as serie, discipline.libelle as discipline');
    $this->db->from('priorite');
    $this->db->join('niveau', 'priorite.idNiveau = niveau.idNiveau', 'left');
    $this->db->join('serie', 'priorite.idSerie = serie.idSerie', 'left');
    $this->db->join('discipline', 'priorite.idDiscipline = discipline.idDiscipline', 'left');

    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        return $query->result();
    } else {
        return [];
    }
}


    // Ajouter un nouveau quantumhoraire
    public function addPriorite($data)
    {
        if ($this->db->insert('priorite', $data)) {
            return true;
        } else {
            log_message('error', 'Erreur lors de l\'insertion dans la table priorite : ' . $this->db->last_query());
            return false;
        }
    }

    // Récupérer une priorite par ID
    public function getSinglePriorite($id)
{
    $this->db->select('priorite.*, niveau.libelle as niveau, serie.libelle as serie, discipline.libelle as discipline');
    $this->db->from('priorite');
    $this->db->join('niveau', 'priorite.idNiveau = niveau.idNiveau', 'left');
    $this->db->join('serie', 'priorite.idSerie = serie.idSerie', 'left');
    $this->db->join('discipline', 'priorite.idDiscipline = discipline.idDiscipline', 'left');
    $this->db->where('priorite.idPriorite', $id);

    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        return $query->row();
    } else {
        return null;
    }
}


    // Mettre à jour une priorite
    public function updatePriorite($id, $data)
    {
        $this->db->where('idPriorite', $id);
        return $this->db->update('priorite', $data);
    }

    // Supprimer une Priorite
    public function deletePriorite($id)
    {
        return $this->db->delete('priorite', ['idPriorite' => $id]);
    }
}
?>
