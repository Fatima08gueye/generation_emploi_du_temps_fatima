<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_cours extends CI_Model {

    /**
     * Récupère tous les cours avec les informations des disciplines, salles, professeurs et classes.
     * 
     * @return array Liste des cours sous forme d'objets.
     */
    public function get_all() {
        $this->db->select('cours.*, discipline.libelle AS discipline, salle.libelleSalle AS salle, professeur.nomProfesseur AS professeur, classe.nomClasse AS classe');
        $this->db->from('cours');
        $this->db->join('discipline', 'cours.idDiscipline = discipline.idDiscipline');
        $this->db->join('salle', 'cours.idSalle = salle.idSalle');
        $this->db->join('professeur', 'cours.idProfesseur = professeur.idProfesseur');
        $this->db->join('classe', 'cours.idClasse = classe.idClasse');
        $query = $this->db->get();
        
        // Vérifiez la dernière requête SQL exécutée
        echo $this->db->last_query();
        
        // Retourne tous les résultats
        return $query->result();
    }
    

    /**
     * Récupère un cours spécifique par son identifiant.
     * 
     * @param int $idCours L'identifiant du cours.
     * @return object|null Le cours correspondant ou null si non trouvé.
     */
    public function get_by_id($idCours) {
        $query = $this->db->get_where('cours', array('idCours' => $idCours));
        return $query->row();
    }

    /**
     * Insère un nouveau cours dans la base de données.
     * 
     * @param array $data Données du cours à insérer.
     * @return bool True si l'insertion a réussi, False sinon.
     */
    public function insert($data) {
        return $this->db->insert('cours', $data);
    }

    /**
     * Met à jour un cours existant.
     * 
     * @param int $idCours L'identifiant du cours à mettre à jour.
     * @param array $data Données mises à jour.
     * @return bool True si la mise à jour a réussi, False sinon.
     */
    public function update($idCours, $data) {
        $this->db->where('idCours', $idCours);
        return $this->db->update('cours', $data);
    }

    /**
     * Supprime un cours par son identifiant.
     * 
     * @param int $idCours L'identifiant du cours à supprimer.
     * @return bool True si la suppression a réussi, False sinon.
     */
    public function delete($idCours) {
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
    public function get_cours_by_discipline_and_classe($idDiscipline, $idNiveau, $idSerie) {
        $this->db->select('cours.*, classe.idNiveau, classe.idSerie');
        $this->db->from('cours');
        $this->db->join('classe', 'cours.idClasse = classe.idClasse', 'inner');
        $this->db->where('cours.idDiscipline', $idDiscipline);
        $this->db->where('classe.idNiveau', $idNiveau);
        $this->db->where('classe.idSerie', $idSerie);
        $query = $this->db->get();
        return $query->result();

        // Ajoutez ces lignes pour vérifier la requête générée
   
    }
}
    

