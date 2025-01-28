<?php
defined('BASEPATH') or exit('No direct script access allowed');

class C_generation extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_ponderation');
        $this->load->model('M_Classes');
        $this->load->model('M_quantumhor'); // Modèle pour le quantum horaire
        $this->load->model('M_planning');
        $this->load->model('M_cours');
    }

    /**
     * Générer l'emploi du temps par niveau
     */
    public function generer_by_niveau()
    {
        // Étape 1 : Récupération des niveaux ordonnés par pondération
        $data['niveaux'] = $this->M_ponderation->get_niveaux_ordered_by_ponderation();

        foreach ($data['niveaux'] as $niveau) {
            // Étape 2 : Récupérer les classes associées au niveau
            $niveau->classes = $this->M_Classes->get_classes_by_niveau_serie($niveau->idNiveau);

            foreach ($niveau->classes as $classe) {
                // Étape 3 : Récupérer les quanta horaires pour la série de la classe
                $quantums = $this->M_quantumhor->get_quantum_by_niveau_serie($niveau->idNiveau, $classe->idSerie);

                $classe->quantum = []; // Initialisation
                if (!empty($quantums)) {
                    foreach ($quantums as $quantum) {
                        // Forcer la conversion des valeurs en entiers
                        $nb_heures_total = (int) $quantum->nbheuresTotal;
                        $id_discipline = (int) $quantum->idDiscipline;

                        // Étape 4 : Vérifier les heures déjà utilisées dans le planning pour cette classe et discipline
                        $heures_utilisees = (int) $this->M_planning->get_heures_utilisees($classe->idClasse, $id_discipline);

                        // Calcul des heures restantes
                        $heures_restantes = max(0, $nb_heures_total - $heures_utilisees);

                        // Étape 5 : Récupérer les cours associés à cette discipline et classe
                        $cours = $this->M_cours->get_cours_by_discipline_and_classe(
                            $id_discipline,
                            $niveau->idNiveau,
                            $classe->idSerie
                        );

                        // Étape 6 : Vérifier les créneaux disponibles pour le planning
                        $creneaux_disponibles = $this->M_planning->get_creneaux_disponibles(
                            $classe->idClasse,
                            $heures_restantes
                        );

                        // Ajouter les données à la classe
                        $classe->quantum[] = [
                            'idQuantum' => $quantum->idQuantum,
                            'discipline' => $quantum->discipline,
                            'nbHeuresTotal' => $nb_heures_total,
                            'heuresUtilisees' => $heures_utilisees,
                            'heuresRestantes' => $heures_restantes,
                            'cours' => $cours, // Liste des cours récupérés
                            'creneauxDisponibles' => $creneaux_disponibles, // Créneaux libres pour le planning
                        ];
                    }
                } else {
                    $classe->quantum = 'Non défini';
                }
            }
        }

        // Charger la vue pour afficher les données
        $this->load->view('Planning/affichage_par_niveau', $data);
    }

    /**
     * Afficher l'emploi du temps généré
     */
    public function afficher()
    {
        // Récupérer l'emploi du temps depuis la table planning
        $data['planning'] = $this->M_planning->get_all_planning();

        // Charger la vue correspondante
        $this->load->view('Planning/affichage_complet', $data);
    }
}

