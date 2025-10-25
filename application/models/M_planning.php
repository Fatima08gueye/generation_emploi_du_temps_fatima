<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_planning extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Récupérer tous les plannings, avec option de filtrage par classe
    public function get_all_planning($idClasse = null)
    {
        $this->db->select('planning.id_planning_horaire, planning.jour_planning, planning.heure_debut, planning.heure_fin,
            discipline.codeDiscipline, professeur.nomProfesseur, professeur.prenomProfesseur,classe.nomClasse, salle.libelleSalle');
        $this->db->from('planning');

        $this->db->join('discipline', 'planning.idDiscipline = discipline.idDiscipline', 'left');
        $this->db->join('professeur', 'planning.idProfesseur = professeur.idProfesseur', 'left');
        $this->db->join('classe', 'planning.idClasse = classe.idClasse', 'left');
        $this->db->join('salle', 'planning.idSalle = salle.idSalle', 'left');

        if ($idClasse !== null) {
            $this->db->where('planning.idClasse', $idClasse);
        }

        $query = $this->db->get();
        return $query->result_array();
    }

    // Insérer un planning dans la base de données
    public function insert_planning($data)
    {
        return $this->db->insert('planning', $data);
    }

    public function getProfesseurByClasseDiscipline($idClasse, $idDiscipline)
    {
        $this->db->select('idProfesseur');
        $this->db->from('cours');
        $this->db->where('idClasse', $idClasse);
        $this->db->where('idDiscipline', $idDiscipline);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->idProfesseur;
        } else {
            return null; // Pas de prof trouvé
        }
    }

    // Vérifier s'il y a un conflit de salle
    public function verifierConflitSalle($idSalle, $jour, $heureDebut, $heureFin)
    {
        $query = $this->db->select('idSalle, jour_planning, heure_debut, heure_fin')
            ->from('planning')
            ->where('idSalle', $idSalle)
            ->where('jour_planning', $jour)
            ->where('heure_debut <', $heureFin)
            ->where('heure_fin >', $heureDebut)
            ->get();

        return $query->num_rows() > 0;
    }

    // Vérifier si un professeur est disponible pour une classe spécifique
    public function professeursDisponiblesParClasse($idClasse)
    {
        $query = $this->db->query('
            SELECT p.idProfesseur, p.nomProfesseur 
            FROM professeur p
            WHERE NOT EXISTS (
                SELECT 1 
                FROM planning pl
                WHERE pl.idProfesseur = p.idProfesseur
                AND pl.idClasse = ? 
            )', [$idClasse]);

        return $query->result();
    }

    // Vérifier les salles disponibles (sans conflit)
    public function sallesDisponibles()
    {
        $query = $this->db->query('
            SELECT * FROM salle p 
            WHERE NOT EXISTS (
                SELECT 1 FROM planning pl 
                WHERE pl.idSalle = p.idSalle
            )
        ');

        return $query->result();
    }


    // Récupérer les créneaux occupés par un professeur dans une classe donnée
    public function get_professeurs_occupes($idClasse)
    {
        $this->db->select("p.nomProfesseur, pl.jour_planning, GROUP_CONCAT(CONCAT(pl.heure_debut, ' - ', pl.heure_fin) SEPARATOR ', ') AS creneaux");
        $this->db->from('planning pl');
        $this->db->join('professeur p', 'p.idProfesseur = pl.idProfesseur', 'inner');
        $this->db->where('pl.idClasse', $idClasse);
        $this->db->group_by('pl.idProfesseur, pl.jour_planning');
        $this->db->order_by('pl.jour_planning, pl.heure_debut');

        return $this->db->get()->result();
    }

    // Récupérer les salles occupées par classe
    public function get_salles_occupees_par_classe()
    {
        $query = $this->db->query(" 
            SELECT p.idClasse, s.libelleSalle, p.jour_planning, 
            GROUP_CONCAT(CONCAT(p.heure_debut, ' - ', p.heure_fin) SEPARATOR ', ') AS creneaux
            FROM planning p
            JOIN salle s ON p.idSalle = s.idSalle
            GROUP BY p.idClasse, s.libelleSalle, p.jour_planning
            ORDER BY p.idClasse, p.jour_planning, p.heure_debut
        ");

        $salles_occupees = [];
        foreach ($query->result() as $row) {
            $salles_occupees[$row->idClasse][$row->libelleSalle][$row->jour_planning] = $row->creneaux;
        }

        return $salles_occupees;
    }

    // Vérifier si un professeur est occupé dans une autre classe à un créneau donné
    public function verifier_professeur_occupe_autre_classe($idProfesseur, $jour, $heureDebut, $heureFin)
    {
        $this->db->where('idProfesseur', $idProfesseur);
        $this->db->where('jour_planning', $jour);
        $this->db->where('heure_debut <', $heureFin);
        $this->db->where('heure_fin >', $heureDebut);
        $query = $this->db->get('planning');

        return $query->num_rows() > 0;
    }

    // Récupérer les créneaux d'une classe donnée
    public function get_creneaux_par_classe($idClasse)
    {
        $query = $this->db->query("
            SELECT jour_planning, heure_debut, heure_fin
            FROM planning
            WHERE idClasse = ?
        ", [$idClasse]);

        return $query->result();
    }

    // public function get_professeurs_par_discipline_et_classe($idDiscipline, $idClasse)
    // {
    //     $query = $this->db->query("
    //         SELECT 
    //             p.idProfesseur, 
    //             p.nomProfesseur, 
    //             d.codeDiscipline, 
    //             cl.nomClasse
    //         FROM planning pl
    //         JOIN professeur p ON pl.idProfesseur = p.idProfesseur
    //         JOIN discipline d ON pl.idDiscipline = d.idDiscipline
    //         JOIN classe cl ON pl.idClasse = cl.idClasse
    //         WHERE pl.idDiscipline = ? 
    //         AND pl.idClasse = ?
    //     ", [$idDiscipline, $idClasse]);

    //     return ($query->num_rows() > 0) ? $query->result() : null;
    // }
    // public function get_professeurs_par_discipline_classe($idDiscipline, $idClasse)
    // {
    //     $query = $this->db->query("
    //         SELECT 
    //             p.idProfesseur, 
    //             p.nomProfesseur, 
    //             d.codeDiscipline, 
    //             cl.nomClasse
    //         FROM cours c
    //         JOIN professeur p ON c.idProfesseur = p.idProfesseur
    //         JOIN discipline d ON c.idDiscipline = d.idDiscipline
    //         JOIN classe cl ON c.idClasse = cl.idClasse
    //         WHERE c.idDiscipline = ? 
    //         AND c.idClasse = ?
    //     ", [$idDiscipline, $idClasse]);

    //     return ($query->num_rows() > 0) ? $query->result() : null;
    // }

    public function getProfesseursParDiscipline($idDiscipline)
    {
        $this->db->distinct();
        $this->db->select('p.idProfesseur, p.nomProfesseur, p.prenomProfesseur');
        $this->db->from('cours c');
        $this->db->join('professeur p', 'c.idProfesseur = p.idProfesseur');
        $this->db->where('c.idDiscipline', $idDiscipline);

        $query = $this->db->get();

        return $query->result();
    }



    // Vérifier s'il y a un conflit de professeur à un créneau donné
    public function verifierConflitProfesseur($idProfesseur, $jour, $heureDebut, $heureFin)
    {
        $query = $this->db->select('idProfesseur, jour_planning, heure_debut, heure_fin, idClasse')
            ->from('planning')
            ->where('idProfesseur', $idProfesseur)
            ->where('jour_planning', $jour)
            ->where('heure_debut <', $heureFin)
            ->where('heure_fin >', $heureDebut)
            ->get();

        return $query->num_rows() > 0;
    }

    // Dans le modèle Planning_model.php
    // public function get_disciplines_by_classe($idClasse)
    // {
    //     // Requête pour récupérer les disciplines associées à la classe dans la table planning
    //     $this->db->select('discipline.*');  // Pas besoin de DISTINCT ici
    //     $this->db->from('planning');
    //     $this->db->join('discipline', 'planning.idDiscipline = discipline.idDiscipline');
    //     $this->db->where('planning.idClasse', $idClasse);

    //     // Exécuter la requête et retourner les résultats
    //     $query = $this->db->get();
    //     return $query->result_array();  // Retourne les résultats sous forme de tableau
    // }
    public function get_disciplines_by_classe($idClasse)
    {
        $this->db->select('d.idDiscipline, d.codeDiscipline');
        $this->db->from('cours c');
        $this->db->join('discipline d', 'd.idDiscipline = c.idDiscipline');
        $this->db->join('salle s', 's.idSalle = c..idSalle');
        $this->db->where('c.idClasse', $idClasse);
        $this->db->group_by('d.idDiscipline');

        $query = $this->db->get();
        return $query->result_array();
    }


    public function get_classes_nomades()
    {
        $this->db->select('c.idClasse, c.nomClasse, s.libelleSalle');
        $this->db->from('classe c');
        $this->db->join('salle s', 'c.idSalle = s.idSalle');
        $this->db->where('s.idSalle', 17);

        $query = $this->db->get();

        return $query->result();
    }
    public function is_classe_nomade($idClasse)
    {
        $this->db->select('c.idClasse, c.nomClasse, s.libelleSalle');
        $this->db->from('classe c');
        $this->db->join('salle s', 'c.idSalle = s.idSalle');
        $this->db->where('s.idSalle', 17);
        $this->db->where('c.idClasse', $idClasse);


        $query = $this->db->get();

        $result = $query->row();
        if (empty($result)) {
            return false;
        } else {
            return true;
        }
    }
    // Récupère les classes et leurs types de salle pour un idSalle donné
    public function getSallesDisponibles($jour, $debut, $fin)
    {
        $query = $this->db->query('
        SELECT * FROM salle s
        WHERE NOT EXISTS (
            SELECT 1 FROM planning p
            WHERE p.idSalle = s.idSalle
            AND p.jour_planning = ?
            AND (
                (p.heure_debut < ? AND p.heure_fin > ?) OR 
                (p.heure_debut < ? AND p.heure_fin > ?) OR 
                (p.heure_debut >= ? AND p.heure_fin <= ?)
            )
        )
    ', [$jour, $fin, $fin, $debut, $debut, $debut, $fin]);

        return $query->result();
    }

    public function professeurDisponible($idProf, $jour, $debut, $fin)
    {
        $query = $this->db->query('
        SELECT 1 FROM planning
        WHERE idProfesseur = ?
        AND jour_planning = ?
        AND (
            (heure_debut < ? AND heure_fin > ?) OR 
            (heure_debut < ? AND heure_fin > ?) OR 
            (heure_debut >= ? AND heure_fin <= ?)
        )
    ', [$idProf, $jour, $fin, $fin, $debut, $debut, $debut, $fin]);

        return $query->num_rows() === 0; // true si dispo
    }


    public function getHeuresPlanifiees($idClasse, $idDiscipline)
    {
        $this->db->select_sum('TIMESTAMPDIFF(MINUTE, heure_debut, heure_fin)', 'totalMinutes');
        $this->db->from('planning');
        $this->db->where('idClasse', $idClasse);
        $this->db->where('idDiscipline', $idDiscipline);
        $query = $this->db->get();

        $row = $query->row();
        return $row ? (int)$row->totalMinutes : 0;
    }

    /**
     * Retourne le quantum horaire (en minutes) défini pour une discipline dans un niveau et une série.
     * Gère les formats HH:MM:SS, HH:MM et numérique simple (ex: 3 pour 3h).
     */
    public function getQuantumMinutes($idNiveau, $idSerie, $idDiscipline)
    {
        $this->db->select('nbheuresTotal');
        $this->db->from('quantumhor');
        $this->db->where('idNiveau', $idNiveau);
        $this->db->where('idSerie', $idSerie);
        $this->db->where('idDiscipline', $idDiscipline);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $time = $query->row()->nbheuresTotal;

            // Format HH:MM:SS
            if (preg_match('/^\d{1,2}:\d{2}:\d{2}$/', $time)) {
                list($h, $m, $s) = explode(':', $time);
                return ((int)$h * 60) + (int)$m;
            }


            // Format numérique simple (en heures)
            if (is_numeric($time)) {
                return ((int)$time) * 60;
            }
        }

        return 0; // Aucun quantum trouvé ou mal formaté
    }

    public function getClasseById($idClasse)
    {
        $this->db->where('idClasse', $idClasse);
        $query = $this->db->get('classe');

        if ($query->num_rows() > 0) {
            return $query->row(); // Retourne un objet avec idNiveau, idSerie, etc.
        } else {
            return null;
        }
    }
    // Dans le modèle M_planning

    public function verifierDisciplineDansJournee($idDiscipline, $idClasse, $jour)
    {
        $this->db->select('id_planning_horaire');
        $this->db->from('planning');
        $this->db->where('idClasse', $idClasse);
        $this->db->where('idDiscipline', $idDiscipline);
        $this->db->where('jour_planning', $jour);
        $query = $this->db->get();

        return $query->num_rows() >= 2;
    }

    public function getMinutesPlanifieesDansJournee($idClasse, $idDiscipline, $jour)
    {
        $this->db->select('heure_debut, heure_fin');
        $this->db->from('planning');
        $this->db->where('idClasse', $idClasse);
        $this->db->where('idDiscipline', $idDiscipline);
        $this->db->where('jour_planning', $jour);
        $query = $this->db->get();

        $total = 0;
        foreach ($query->result() as $seance) {
            $debut = strtotime($seance->heure_debut);
            $fin = strtotime($seance->heure_fin);
            $total += ($fin - $debut) / 60;
        }
        return $total;
    }

    public function getDernierJourDisciplinePlanifiee($idClasse, $idDiscipline)
    {
        $this->db->select('jour_planning');
        $this->db->from('planning');
        $this->db->where('idClasse', $idClasse);
        $this->db->where('idDiscipline', $idDiscipline);
        $this->db->group_by('jour_planning');
        $this->db->having('SUM(TIMESTAMPDIFF(MINUTE, heure_debut, heure_fin)) >=', 120);
        $this->db->order_by('jour_planning', 'DESC');
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->jour_planning;
        }
        return null;
    }

    public function aEteProgrammeeLaVeille($idClasse, $idDiscipline, $jour)
    {
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $index = array_search($jour, $jours);

        if ($index === false || $index == 0) return false; // Pas de veille possible

        $jourVeille = $jours[$index - 1];

        $this->db->where('idClasse', $idClasse);
        $this->db->where('idDiscipline', $idDiscipline);
        $this->db->where('jour_planning', $jourVeille);
        $query = $this->db->get('planning');

        return $query->num_rows() > 0;
    }


    //     public function estContigueAvecAutreSeance($idClasse, $idDiscipline, $jour, $heureDebut, $heureFin)
    // {
    //     $this->db->select('heure_debut, heure_fin');
    //     $this->db->from('planning');
    //     $this->db->where('idClasse', $idClasse);
    //     $this->db->where('idDiscipline', $idDiscipline);
    //     $this->db->where('jour_planning', $jour);
    //     $query = $this->db->get();

    //     foreach ($query->result() as $seance) {
    //         $debut = strtotime($seance->heure_debut);
    //         $fin = strtotime($seance->heure_fin);
    //         $proposeDebut = strtotime($heureDebut);
    //         $proposeFin = strtotime($heureFin);

    //         if ($proposeDebut == $fin || $proposeFin == $debut) {
    //             return true;
    //         }
    //     }

    //     return false;
    // }



    public function getPrioriteDiscipline($idDiscipline, $idNiveau, $idSerie)
    {
        return $this->db
            ->where('idDiscipline', $idDiscipline)
            ->where('idNiveau', $idNiveau)
            ->where('idSerie', $idSerie)
            ->get('priorite')
            ->row();
    }
    public function getDisciplinesParPriorite($idNiveau, $idSerie)
    {
        $this->db->select('p.*, d.libelle');
        $this->db->from('priorite p');
        $this->db->join('discipline d', 'd.idDiscipline = p.idDiscipline');
        $this->db->where('p.idNiveau', $idNiveau);
        $this->db->where('p.idSerie', $idSerie);
        $this->db->order_by('p.coefficient', 'DESC');

        return $this->db->get()->result();
    }

    public function classeDisponible($idClasse, $jour, $heureDebut, $heureFin)
    {
        $this->db->from('planning');
        $this->db->where('idClasse', $idClasse);
        $this->db->where('jour_planning', $jour);
        $this->db->where("(
            (heure_debut < '$heureFin' AND heure_fin > '$heureDebut')
        )");
        return $this->db->count_all_results() === 0;
    }

    // public function get_heures_utilisees_professeur($idProfesseur)
    // {
    //     $this->db->select("SEC_TO_TIME(SUM(TIME_TO_SEC(TIMEDIFF(heure_fin, heure_debut)))) as total_heures");
    //     $this->db->from("planning");
    //     $this->db->where("idProfesseur", $idProfesseur);
    //     $query = $this->db->get();
    //     return $query->row()->total_heures;
    // }
    public function get_niveau_by_id($id)
    {
        $query = $this->db->get_where('niveau', ['idNiveau' => $id]);
        return $query->row(); // ou ->row_array() selon ton besoin

    }
    public function get_heures_utilisees_par_professeur($idProfesseur)
    {
        $this->db->select('heure_debut, heure_fin');
        $this->db->from('planning');
        $this->db->where('idProfesseur', $idProfesseur);
        $query = $this->db->get();

        $heures_utilisees = 0.0;

        foreach ($query->result() as $row) {
            $debut = new DateTime($row->heure_debut);
            $fin = new DateTime($row->heure_fin);
            $interval = $debut->diff($fin);
            $heures_utilisees += $interval->h + ($interval->i / 60); // heures + minutes converties en heures
        }

        return $heures_utilisees;
    }

    public function estSalleDisponible($idSalle, $jour, $heureDebut, $heureFin)
    {
        $query = $this->db->query('
            SELECT 1 FROM planning
            WHERE idSalle = ?
            AND jour_planning = ?
            AND (
                (heure_debut < ? AND heure_fin > ?) OR 
                (heure_debut < ? AND heure_fin > ?) OR 
                (heure_debut >= ? AND heure_fin <= ?)
            )
            LIMIT 1
        ', [$idSalle, $jour, $heureFin, $heureFin, $heureDebut, $heureDebut, $heureDebut, $heureFin]);

        return $query->num_rows() == 0; // True si pas de conflit
    }

    public function get_planning_by_classe_discipline($idClasse, $idDiscipline)
    {
        $this->db->select('*');
        $this->db->from('planning');
        $this->db->where('idClasse', $idClasse);
        $this->db->where('idDiscipline', $idDiscipline);
        $query = $this->db->get();
        return $query->result();
    }


    // public function count_seances_labo($idClasse, $idDiscipline)
    // {
    //     $this->db->select('COUNT(*) as total');
    //     $this->db->from('planning');
    //     $this->db->join('salle', 'planning.idSalle = salle.idSalle');
    //     $this->db->where('planning.idClasse', $idClasse);
    //     $this->db->where('planning.idDiscipline', $idDiscipline);
    //     $this->db->where('salle.typeSalle', 'laboratoire');
    //     $query = $this->db->get();
    //     return $query->row()->total;
    // }

    public function get_salle_by_id($idSalle)
    {
        return $this->db->where('idSalle', $idSalle)->get('salle')->row();
    }

    // public function check_seance_labo($idClasse, $idDiscipline) {
    //     $this->db->select('planning.id_planning_horaire');
    //     $this->db->from('planning');
    //     $this->db->join('salle', 'planning.idSalle = salle.idSalle');
    //     $this->db->where('planning.idClasse', $idClasse);
    //     $this->db->where('planning.idDiscipline', $idDiscipline);
    //     $this->db->where('salle.idtypeSalle', 'laboratoire');

    //     $query = $this->db->get();
    //     return $query->num_rows() > 0; // true si au moins une séance labo existe
    // }

    // public function get_salle_by_type($type) {
    //     $this->db->select('s.*')
    //              ->from('salle s')
    //              ->join('typesalle t', 's.idtypeSalle = t.idtypeSalle')
    //              ->where('t.libelle', $type);
    //     return $this->db->get()->row();
    // }

  

    // Obtenir les salles disponibles pour une discipline
   public function get_salles_by_type($idDiscipline, $classeFixe = true)
{
    $this->db->select('
        d.idDiscipline as discipline, 
        s.idSalle, 
        s.libelleSalle, 
        ts.libelle as typeSalle
    ');
    $this->db->from('discipline_typesalle dt');
    $this->db->join('discipline d', 'dt.idDiscipline = d.idDiscipline');
    $this->db->join('typesalle ts', 'dt.idTypeSalle = ts.idTypeSalle');
    $this->db->join('salle s', 's.idTypeSalle = ts.idTypeSalle');
    $this->db->where('d.idDiscipline', $idDiscipline);

    // 🚫 Si c’est une classe nomade, on ne propose pas directement les labos,
    // sauf pour EPS, PC, SVT (discipline spécialisée obligatoire)
    if (!$classeFixe) {
        $this->db->where_in('d.libelle', ['PC', 'SVT', 'EPS']);
    }

    return $this->db->get()->result();
}


    public function delete_planning_by_classe($idClasse)
    {
        $this->db->where('idClasse', $idClasse);
        $this->db->delete('planning');
    }

    // Récupérer toutes les salles avec info discipline/typesalle
//  public function estDejaPlanifieDansSpecial($idClasse, $idDiscipline)
// {
//     $this->db->select('1');
//     $this->db->from('planning p');
//     $this->db->join('salle s', 'p.idSalle = s.idSalle');
//     $this->db->join('typesalle ts', 's.idTypeSalle = ts.idTypeSalle');
//     $this->db->join('discipline_typesalle dt', 'dt.idTypeSalle = ts.idTypeSalle');
//     $this->db->where('p.idClasse', $idClasse);
//     $this->db->where('p.idDiscipline', $idDiscipline);
//     $this->db->where('dt.idDiscipline', $idDiscipline);

//     $query = $this->db->get();
//     return $query->num_rows() > 0;
// }

public function aDejaSeanceEnLabo($idClasse, $idDiscipline, $idSerie) {
    $this->db->select('COUNT(*) as total');
    $this->db->from('planning p');
    $this->db->join('salle s', 'p.idSalle = s.idSalle');
    $this->db->join('typesalle ts', 's.idTypeSalle = ts.idTypeSalle');
    $this->db->join('classe cl', 'p.idClasse = cl.idClasse');   
    $this->db->join('serie sr', 'cl.idSerie = sr.idSerie'); 
    $this->db->where('p.idClasse', $idClasse);
    $this->db->where('p.idDiscipline', $idDiscipline );
    $this->db->where('cl.idSerie', $idSerie); 
    $this->db->where_in('ts.libelle', ['Labo PC', 'Labo SVT']); 
    $row = $this->db->get()->row();
    return $row && $row->total > 0;
}


}
