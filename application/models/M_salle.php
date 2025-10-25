<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_salle extends CI_Model {

    // Récupérer toutes les salles avec leur type{
    // Liste brute de toutes les salles avec jointure
    // public function getAllSalles()
    // {
    //     $this->db->select('salle.idSalle, salle.libelleSalle, salle.idTypeSalle, dt.idDiscipline, typesalle.libelle as typeSalle');
    //     $this->db->from('salle');
    //     $this->db->join('typesalle', 'salle.idTypeSalle = typesalle.idTypeSalle', 'left');
    //     $this->db->join('discipline_typesalle dt', 'dt.idTypeSalle = typesalle.idTypeSalle', 'left');
    //     $query = $this->db->get();
        
    //     return $query->num_rows() > 0 ? $query->result() : [];
    // }
    public function getAllSalles($idDiscipline = null, $idTypeSalle = null, $idSerie = null)
{
    $this->db->select('
        s.idSalle,
        s.libelleSalle,
        s.idTypeSalle,
        ts.libelle AS typeSalle,
        d.idDiscipline,
        d.libelle AS discipline
    ');
    $this->db->from('salle s');
    $this->db->join('typesalle ts', 's.idTypeSalle = ts.idTypeSalle', 'left');
    $this->db->join('discipline_typesalle dt', 'dt.idTypeSalle = ts.idTypeSalle', 'left');
    $this->db->join('discipline d', 'dt.idDiscipline = d.idDiscipline', 'left');

    // Filtrer par discipline (ex: PC → labo PC, SVT → labo SVT, EPS → terrain)
    if (!is_null($idDiscipline)) {
        $this->db->where('d.idDiscipline', $idDiscipline);
    }

    // Filtrer par type de salle
    if (!is_null($idTypeSalle)) {
        $this->db->where('s.idTypeSalle', $idTypeSalle);
    }

    // Filtrer par série si applicable
    if (!is_null($idSerie)) {
        $this->db->where('ts.libelle', $idSerie);
    }

    $query = $this->db->get();
    return $query->num_rows() > 0 ? $query->result() : [];
}



    

    // Ajouter une nouvelle salle
    public function addSalle($data)
    {
        // $data doit contenir 'nomSalle' et 'idTypeSalle'
        return $this->db->insert('salle', $data);
    }

    // Récupérer une salle par son ID avec type
    public function getSingleSalle($id)
    {
        $this->db->select('salle.idSalle,typesalle.libelle as typeSalle, salle.libelleSalle, salle.idtypeSalle');
        $this->db->from('salle');
        $this->db->join('typesalle', 'salle.idtypeSalle = typesalle.idtypeSalle', 'left');
        $this->db->where('salle.idSalle', $id);
        $salle = $this->db->get();

        if ($salle->num_rows() > 0) {
            return $salle->row();
        }
        return null;
    }

    // Mettre à jour une salle existante
    public function updateSalle($data, $id)
    {
        // $data doit contenir 'nomSalle' et 'idTypeSalle'
        return $this->db->where('idSalle', $id)
                        ->update('salle', $data);
    }

    // Supprimer une salle
    public function deleteSalle($id)
    {
        return $this->db->delete('salle', ['idSalle' => $id]);
    }

   // Méthode pour récupérer les salles disponibles pour une classe donnée
//    public function get_salles_disponibles($idSalle, $jour, $heure_debut, $heure_fin) {
//     $this->db->select('s.idSalle, s.libelleSalle');
//     $this->db->from('salle s');
//     $this->db->join('planning p', 's.idSalle = p.idSalle');
//     // $this->db->join('creneaux_horaire c', 'e.idCreneau = c.id');
//     // $this->db->where('e.idClasse', $idClasse);
//     $this->db->where('p.jour_planning', $jour);
//     $this->db->where('p.heure_debut >=', $heure_debut);
//     $this->db->where('p.heure_fin <=', $heure_fin);
//     $query = $this->db->get();
    
//     // Si la requête retourne des résultats, on les renvoie sous forme de tableau
//     if ($query->num_rows() > 0) {
//         return $query->result_array();  // Liste des salles disponibles
//     } else {
//         return array();  // Aucune salle disponible pour ces créneaux
//     }
// }

// Méthode pour récupérer la disponibilité d'une salle spécifique pour un créneau spécifique


// Méthode pour obtenir les salles disponibles dans un créneau horaire spécifique
// public function get_salles_disponibles_par_creaneau($jour, $heure_debut, $heure_fin) {
//     $this->db->select('s.idSalle, s.nomSalle');
//     $this->db->from('salles s');
//     $this->db->join('emploi_du_temps e', 's.idSalle = e.idSalle');
//     $this->db->join('creneaux_horaire c', 'e.idCreneau = c.id');
//     $this->db->where('c.jours', $jour);
//     $this->db->where('c.heuredebut >=', $heure_debut);
//     $this->db->where('c.heurefin <=', $heure_fin);
//     $query = $this->db->get();
    
//     // Retourne la liste des salles disponibles pour ce créneau
//     if ($query->num_rows() > 0) {
//         return $query->result_array();  // Salles disponibles
//     } else {
//         return array();  // Aucun créneau trouvé
//     }

}   


