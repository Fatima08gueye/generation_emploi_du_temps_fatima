<?php

class M_classes extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Récupérer toutes les classes avec jointures
    public function getClasses()
    {
        $this->db->select('classe.*, niveau.libelle as niveau, salle.libelleSalle as salle, serie.libelle as serie');
        $this->db->from('classe');
        $this->db->join('niveau', 'classe.idNiveau = niveau.idNiveau', 'left');
        $this->db->join('salle', 'classe.idSalle = salle.idSalle', 'left');
        $this->db->join('serie', 'classe.idSerie = serie.idSerie', 'left');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return [];
        }
    }

    // Ajouter une nouvelle classe
    public function addClass($data)
    {
        if ($this->db->insert('classe', $data)) {
            return true;
        } else {
            log_message('error', 'Erreur lors de l\'insertion dans la table classe : '.$this->db->last_query());

            return false;
        }
    }

    // Récupérer une seule classe par ID
    public function getSingleClass($id)
    {
        $this->db->select('classe.*, niveau.libelle as niveau, salle.libelleSalle as salle, serie.libelle as serie');
        $this->db->from('classe');
        $this->db->join('niveau', 'classe.idNiveau = niveau.idNiveau', 'left');
        $this->db->join('salle', 'classe.idSalle = salle.idSalle', 'left');
        $this->db->join('serie', 'classe.idSerie = serie.idSerie', 'left');
        $this->db->where('classe.idClasse', $id);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return null;
        }
    }

    // Mettre à jour une classe
    public function updateClass($id, $data)
    {
        $this->db->where('idClasse', $id);

        return $this->db->update('classe', $data);
    }

    // Supprimer une classe
    public function deleteClass($id)
    {
        return $this->db->delete('classe', ['idClasse' => $id]);
    }

    public function get_classes_by_niveau($idNiveau)
    {
        $this->db->select('idClasse, nomClasse');
        $this->db->where('idNiveau', $idNiveau);
        $query = $this->db->get('classe');

        return $query->result();
    }

    // public function get_classes_by_niveau_serie($idNiveau)
    // {
    //     $this->db->select('*');
    //     $this->db->from('classe');
    //     $this->db->where('idNiveau', $idNiveau);
    //     $query = $this->db->get();

    //     return $query->result();
    // }
}
