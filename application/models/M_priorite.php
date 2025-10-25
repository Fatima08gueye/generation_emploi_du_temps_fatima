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
     $this->db->order_by('priorite.idSerie', 'DESC');
     $this->db->order_by('priorite.idNiveau', 'DESC');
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

    // Récupère les disciplines triées par priorité (coefficient), pour un niveau et une série donnés
//     public function get_priorites_by_niveau_serie($idNiveau, $idSeries)
// {
//     $this->db->select('p.coefficient, d.codeDiscipline AS code_discipline, n.codeNiveau AS code_niveau, s.codeSerie AS code_serie');
//     $this->db->from('priorite p');
//     $this->db->join('discipline d', 'p.idDiscipline = d.idDiscipline');
//     $this->db->join('niveau n', 'p.idNiveau = n.idNiveau');
//     $this->db->join('serie s', 'p.idSerie = s.idSerie');
//     $this->db->where('p.idNiveau', $idNiveau);
//     $this->db->where_in('p.idSerie', $idSeries);
//     $this->db->order_by('p.coefficient', 'DESC');
    
//     $query = $this->db->get();
//     return $query->result();  // Retourne les résultats sous forme d'objet
// }


    
}
?>
