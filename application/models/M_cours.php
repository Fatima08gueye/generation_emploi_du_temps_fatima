<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_cours extends CI_Model
{

    /**
     * Récupère tous les cours avec les informations des disciplines, salles, professeurs et classes.
     * 
     * @return array Liste des cours sous forme d'objets.
     */
    public function get_all()
    {
        $this->db->select('cours.*, discipline.libelle AS discipline, professeur.nomProfesseur AS professeur, classe.nomClasse AS classe');
        $this->db->from('cours');
        $this->db->join('discipline', 'cours.idDiscipline = discipline.idDiscipline');
        $this->db->join('professeur', 'cours.idProfesseur = professeur.idProfesseur');
        $this->db->join('classe', 'cours.idClasse = classe.idClasse');
        $this->db->order_by('classe.nomClasse','DESC');
        $query = $this->db->get();

        // Retourne tous les résultats
        return $query->result();
    }


    /**
     * Récupère un cours spécifique par son identifiant.
     * 
     * @param int $idCours L'identifiant du cours.
     * @return object|null Le cours correspondant ou null si non trouvé.
     */
    // public function get_by_id($idCours)
    // {
    //     $query = $this->db->get_where('cours', array('idCours' => $idCours));
    //     return $query->row();
    // }

     public function get_by_id($idCours)
    {
        $this->db->select('cours.*, discipline.libelle AS discipline, professeur.nomProfesseur AS professeur, classe.nomClasse AS classe');
        $this->db->from('cours');
        $this->db->join('discipline', 'cours.idDiscipline = discipline.idDiscipline');
        $this->db->join('professeur', 'cours.idProfesseur = professeur.idProfesseur');
        $this->db->join('classe', 'cours.idClasse = classe.idClasse');
        $this->db->where('cours.idCours', $idCours);

        $query = $this->db->get();

        return $query->row();
    }

    /**
     * Insère un nouveau cours dans la base de données.
     * 
     * @param array $data Données du cours à insérer.
     * @return bool True si l'insertion a réussi, False sinon.
     */
    public function insert($data)
    {
        return $this->db->insert('cours', $data);
    }

    /**
     * Met à jour un cours existant.
     * 
     * @param int $idCours L'identifiant du cours à mettre à jour.
     * @param array $data Données mises à jour.
     * @return bool True si la mise à jour a réussi, False sinon.
     */
    public function update($idCours, $data)
    {
        $this->db->where('idCours', $idCours);
        return $this->db->update('cours', $data);
    }

    /**
     * Supprime un cours par son identifiant.
     * 
     * @param int $idCours L'identifiant du cours à supprimer.
     * @return bool True si la suppression a réussi, False sinon.
     */
    public function delete($idCours)
    {
        $this->db->where('idCours', $idCours);
        return $this->db->delete('cours');
    }

    /**
     * Récupère les cours d'une discipline pour une classe spécifique,
     * en fonction du niveau et de la série de la classe.
     * 
     * @param int $idDiscipline Identifiant de la discipline.
     * @param int $idNiveau Identifiant du niveau.
     * @param int $idSerie Identifiant de la série.
     * @return array Liste des cours sous forme d'objets.
     */
    public function get_cours_by_discipline_and_classe($idDiscipline, $idNiveau, $idSerie)
    {
        $this->db->select('cours.*, classe.idNiveau, classe.idSerie');
        $this->db->from('cours');
        $this->db->join('classe', 'cours.idClasse = classe.idClasse', 'inner');
        $this->db->where('cours.idDiscipline', $idDiscipline);  // Filtrage sur la discipline
        $this->db->where('classe.idNiveau', $idNiveau);  // Filtrage sur le niveau
        $this->db->where('classe.idSerie', $idSerie);  // Filtrage sur la série
        $query = $this->db->get();

        // Retourne tous les résultats
        return $query->result();
    }

    public function get_cours_by_professeur($idProfesseur)
    {
        $this->db->select('cours.*, discipline.libelle AS discipline, classe.nomClasse AS classe');
        $this->db->from('cours');
        $this->db->join('discipline', 'cours.idDiscipline = discipline.idDiscipline');
        $this->db->join('classe', 'cours.idClasse = classe.idClasse');
        $this->db->where('cours.idProfesseur', $idProfesseur);

        return $this->db->get()->result();
    }

    public function get_cours_by_classe($idclasse)
    {
        $this->db->where('idclasse', $idclasse);
        $query = $this->db->get('cours'); // nom de ta table cours
        return $query->result();
    }
    public function get_disciplines_by_classe($idClasse)
    {
        $this->db->select('d.*');
        $this->db->from('cours c');
        $this->db->join('discipline d', 'c.idDiscipline = d.idDiscipline');
        $this->db->where('c.idClasse', $idClasse);
        $this->db->group_by('d.idDiscipline');  // Pour éviter les doublons si plusieurs cours pour une même discipline
        $query = $this->db->get();
        return $query->result_array();
    }
    public function getProfesseurByClasseDiscipline($idClasse, $idDiscipline)
    {
        $this->db->select('idProfesseur');
        $this->db->from('cours');
        $this->db->where('idClasse', $idClasse);
        $this->db->where('idDiscipline', $idDiscipline);
        $query = $this->db->get();

        $result = $query->row();

        return $result ? $result->idProfesseur : false;
    }
}
