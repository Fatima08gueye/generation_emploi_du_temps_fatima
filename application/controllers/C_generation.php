<?php
defined('BASEPATH') or exit('No direct script access allowed');

class C_generation extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Chargement des modèles
        $this->load->model('M_classes');
        $this->load->model('M_niveau');
        $this->load->model('M_salle');
        $this->load->model('M_quantumhor');
        $this->load->model('M_planning');
        $this->load->model('M_ponderation');
        $this->load->model('M_cours');
        $this->load->model('M_discipline');
        $this->load->model('M_professeur');
        $this->load->model('M_priorite');
    }

    public function generer_by_niveau($idNiveau = null)
    {
        // 1) Récupération des niveaux
        if ($idNiveau === null) {
            // Si aucun niveau spécifique n'est fourni, on récupère tous les niveaux
            // classés selon leur pondération
            $data['niveaux'] = $this->M_ponderation->get_niveaux_ordered_by_ponderation();
        } else {
            //(sinon) Si un ID de niveau est fourni, on récupère uniquement ce niveau
            $data['niveaux'] = [
                $this->M_planning->get_niveau_by_id($idNiveau)
            ];
        }

        // 2) Pour chaque niveau, récupérer la liste des classes correspondantes
        foreach ($data['niveaux'] as $niveau) {
            $niveau->classes = $this->M_classes->get_classes_by_niveau($niveau->idNiveau);
        }

        // 3) Initialisation et remplissage du tableau des plannings par classe
        $plannings = [];
        foreach ($data['niveaux'] as $niveau) {
            foreach ($niveau->classes as $classe) {
                // Récupère tous les plannings associés à la classe
                // (renvoie un tableau vide si aucun planning n’est défini) 
                $plannings[$classe->idClasse] = $this->M_planning
                    ->get_all_planning($classe->idClasse);
            }
        }
        $data['plannings'] = $plannings;

        // 4) Charger la vue en lui passant $niveaux ET $plannings
        $this->load->view('Planning/affichage_par_niveau', $data);
    }



public function generer_automatiquement() 
{
    echo "<h2>Début génération automatique</h2>";

    $classes = $this->M_classes->getClasses();
    $allSalles = $this->M_salle->getAllSalles();

    foreach ($classes as $classe) {
        $idClasse = $classe->idClasse;
        $idNiveau = $classe->idNiveau;
        $idSerie = $classe->idSerie;
        $idSalleClasse = $classe->idSalle;

        echo "<hr><h4>Classe: {$classe->nomClasse} (ID: $idClasse)</h4>";

        // 🔄 Suppression de l’ancien planning
        $this->db->where('idClasse', $idClasse)->delete('planning');
        echo "<p style='color:darkorange;'>🗑 Planning supprimé pour cette classe.</p>";

        // 📚 Récupération disciplines de la classe
        $disciplines = $this->M_cours->get_disciplines_by_classe($idClasse);
        if (empty($disciplines)) {
            echo "<p style='color:red;'>❌ Aucune discipline trouvée pour cette classe.</p>";
            continue;
        }

        // ⚖️ Priorités par coefficient
        $coefficients = [];
        foreach ($this->M_planning->getDisciplinesParPriorite($idNiveau, $idSerie) as $item) {
            $coefficients[$item->idDiscipline] = (int)$item->coefficient;
        }

        usort($disciplines, function ($a, $b) use ($coefficients) {
            $coefA = $coefficients[$a['idDiscipline']] ?? 0;
            $coefB = $coefficients[$b['idDiscipline']] ?? 0;
            return $coefB <=> $coefA;
        });

        // 🚦 Deux phases : disciplines prioritaires puis les autres
        foreach ([true, false] as $phasePrioritaire) {
            foreach ($disciplines as $discipline) {
                $idDiscipline = $discipline['idDiscipline'];
                $code = $discipline['codeDiscipline'];
                $quantum = $this->M_planning->getQuantumMinutes($idNiveau, $idSerie, $idDiscipline);
                $idProf = $this->M_cours->getProfesseurByClasseDiscipline($idClasse, $idDiscipline);

                if (!$idProf) {
                    echo "<p style='color:red;'>❌ Pas de professeur pour $code.</p>";
                    continue;
                }

                $priorite = $coefficients[$idDiscipline] ?? 0;
                $isPrioritaire = $priorite >= 5;

                if ($phasePrioritaire && !$isPrioritaire) continue;
                if (!$phasePrioritaire && $isPrioritaire) continue;

                $reste = $quantum - $this->M_planning->getHeuresPlanifiees($idClasse, $idDiscipline);
                if ($reste <= 0) {
                    echo "<p style='color:green;'>✅ Quantum déjà respecté pour $code.</p>";
                    continue;
                }

                $creneaux = $this->generer_creneaux();
                $totalCr = count($creneaux);
                $i = 0;

                while ($reste > 0 && $i < $totalCr) {
                    $c = $creneaux[$i];
                    $jour = $c['jour'];
                    $debut = $c['debut'];
                    $fin = $c['fin'];
                    $duree = (strtotime($fin) - strtotime($debut)) / 60;

                    // ⏱ Max 2h/jour/discipline
                    $minutesJour = $this->M_planning->getMinutesPlanifieesDansJournee($idClasse, $idDiscipline, $jour);
                    if ($minutesJour >= 120 || ($minutesJour + $duree) > 120) {
                        $i++;
                        continue;
                    }

                    // ⏰ Prioritaire → avant 14h
                    $heureDebutMinute = (int)date('H', strtotime($debut)) * 60 + (int)date('i', strtotime($debut));
                    if ($isPrioritaire && $heureDebutMinute > 14 * 60) {
                        $i++;
                        continue;
                    }

                    // 📌 Vérifications de dispo
                    if (
                        !$this->M_planning->professeurDisponible($idProf, $jour, $debut, $fin) ||
                        !$this->M_planning->classeDisponible($idClasse, $jour, $debut, $fin)
                    ) {
                        $i++;
                        continue;
                    }

                    // 🔒 Respect du crédit horaire prof
                    $heures_utilisees = $this->M_planning->get_heures_utilisees_par_professeur($idProf);
                    $credit_max = $this->M_professeur->get_credit_max_professeur($idProf);
                    if ($heures_utilisees >= $credit_max) {
                        $i++;
                        continue;
                    }

                    // ===============================
                    // 🎯 Gestion des salles corrigée
                    // ===============================
                    $idSalle = null;
                    $isNomade = $this->M_planning->is_classe_nomade($idClasse);

                    if ($code === "EPS") {
                        // Cas EPS → terrain ou salle spéciale EPS
                        $sallesEPS = $this->M_salle->getAllSalles($idDiscipline); 
                        foreach ($sallesEPS as $salle) {
                            if ($this->M_planning->estSalleDisponible($salle->idSalle, $jour, $debut, $fin)) {
                                $idSalle = $salle->idSalle;
                                break;
                            }
                        }

                    } elseif (in_array($code, ["PC", "SVT"])) {
                        // Cas PC / SVT → au moins une séance en labo
                        if ($this->M_planning->aDejaSeanceEnLabo($idClasse, $idDiscipline, $idSerie)) {
                            // Déjà eu une séance en labo → salle normale
                            if (!$isNomade && $this->M_planning->estSalleDisponible($idSalleClasse, $jour, $debut, $fin)) {
                                $idSalle = $idSalleClasse;
                            } else {
                                foreach ($allSalles as $salle) {
                                    if (!in_array($salle->typeSalle, ['Labo PC', 'Labo SVT']) &&
                                        $this->M_planning->estSalleDisponible($salle->idSalle, $jour, $debut, $fin)) {
                                        $idSalle = $salle->idSalle;
                                        break;
                                    }
                                }
                            }
                        } else {
                            // Pas encore de séance en labo → on force une en labo
                            $sallesSpec = $this->M_salle->getAllSalles($idDiscipline);
                            foreach ($sallesSpec as $salle) {
                                if ($this->M_planning->estSalleDisponible($salle->idSalle, $jour, $debut, $fin)) {
                                    $idSalle = $salle->idSalle;
                                    break;
                                }
                            }
                        }

                    } else {
                        // Autres disciplines
                        if (!$isNomade && $this->M_planning->estSalleDisponible($idSalleClasse, $jour, $debut, $fin)) {
                            $idSalle = $idSalleClasse;
                        } else {
                            foreach ($allSalles as $salle) {
                                if ($this->M_planning->estSalleDisponible($salle->idSalle, $jour, $debut, $fin)) {
                                    $idSalle = $salle->idSalle;
                                    break;
                                }
                            }
                        }
                    }

                    // 🛑 Si toujours null → on skip
                    if (!$idSalle) {
                        echo "<p style='color:red;'>⛔ Impossible de trouver une salle pour $code le $jour de $debut à $fin.</p>";
                        $i++;
                        continue;
                    }

                    // 🛑 Vérification doublon
                    $existing = $this->db
                        ->where('jour_planning', $jour)
                        ->where('heure_debut', $debut)
                        ->where('heure_fin', $fin)
                        ->where('idClasse', $idClasse)
                        ->get('planning')
                        ->num_rows();
                    if ($existing > 0) {
                        $i++;
                        continue;
                    }

                    // Ajustement si créneau trop long
                    if ($duree > $reste) {
                        $fin = date('H:i:s', strtotime($debut) + $reste * 60);
                        $duree = $reste;
                    }

                    // ✅ Insertion du cours
                    $this->M_planning->insert_planning([
                        'jour_planning' => $jour,
                        'heure_debut' => $debut,
                        'heure_fin' => $fin,
                        'idDiscipline' => $idDiscipline,
                        'idProfesseur' => $idProf,
                        'idClasse' => $idClasse,
                        'idSalle' => $idSalle,
                    ]);

                    echo "<p style='color:green;'>✅ Séance $code programmée le $jour de $debut à $fin (Salle: $idSalle).</p>";

                    $reste -= $duree;
                    $i++;
                }

                if ($reste > 0) {
                    echo "<p style='color:red;'>⛔ Quantum non atteint pour $code (reste $reste minutes).</p>";
                } else {
                    echo "<p style='color:green;'>✅ Quantum respecté pour $code.</p>";
                }
            }
        }

        echo "<p style='color:blue;'>🎯 Classe {$classe->nomClasse} traitée.</p>";
    }

    echo "<h3 style='color:blue;'>✅ Génération automatique terminée.</h3>";
}


    private function generer_creneaux()
    {
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $heures = [
            ['08:00:00', '10:00:00'],
            ['10:00:00', '12:00:00'],
            ['12:00:00', '14:00:00'],
            ['14:00:00', '16:00:00'],
            ['16:00:00', '18:00:00'],
        ];

        $creneaux = [];
        foreach ($jours as $jour) {
            foreach ($heures as [$debut, $fin]) {
                $creneaux[] = [
                    'jour' => $jour,
                    'debut' => $debut,
                    'fin' => $fin,
                ];
            }
        }
        return $creneaux;
    }
    

    // Générer les emplois du temps par niveau et série
    public function generer_par_niveau_serie($idNiveau = null)
    {
        if ($idNiveau !== null) {
            $niveau = $this->M_niveau->get_niveau_by_id($idNiveau);

            if (!$niveau) {
                show_error("Niveau non trouvé");
            }

            $niveau->classes = $this->M_classes->get_classes_by_niveau_serie($niveau->idNiveau);
            $data['niveaux'] = [$niveau];
        } else {
            $data['niveaux'] = $this->M_niveau->getNiveau();

            foreach ($data['niveaux'] as $niveau) {
                $niveau->classes = $this->M_classes->get_classes_by_niveau_serie($niveau->idNiveau);
            }
        }

        $data['disciplines'] = $this->M_discipline->get_all_disciplines();

        foreach ($data['niveaux'] as $niveau) {
            $niveau->classes = $this->M_classes->get_classes_by_niveau_serie($niveau->idNiveau);

            $data['plannings'] = [];

            foreach ($niveau->classes as $classe) {
                $planning_classe = $this->M_planning->get_all_planning($classe->idClasse);
                $data['plannings'][$classe->idClasse] = !empty($planning_classe) ? $planning_classe : [];
            }

            $creneaux = $this->M_planning->get_creneaux_par_classe($classe->idClasse);

            $data['professeurs_occupes'][$classe->idClasse] = [];

            foreach ($creneaux as $creneau) {
                $jour = $creneau->jour_planning;
                $heureDebut = $creneau->heure_debut;
                $heureFin = $creneau->heure_fin;

                $professeurs_occupes = $this->M_planning->get_professeurs_occupes($classe->idClasse, $jour, $heureDebut, $heureFin);

                $data['professeurs_occupes'][$classe->idClasse][$jour][$heureDebut] = $professeurs_occupes;
            }

            $data['salles_disponibles'][$classe->idClasse] = $this->M_planning->sallesDisponibles();

            $data['salles_occupees'] = $this->M_planning->get_salles_occupees_par_classe();

            foreach ($data['disciplines'] as $discipline) {
                $professeurs = $this->M_planning->getProfesseursParDiscipline(
                    $discipline->idDiscipline,
                    $classe->idClasse
                );

                if ($professeurs !== null) {
                    $data['professeurs_par_discipline'][$classe->idClasse][$discipline->idDiscipline] = $professeurs;
                }
            }

            $this->load->view('planning/afficher_emploi_du_temps', $data);
        }
    }
}

// public function generer_automatiquement()
// {
//     echo "<h2>Début génération automatique</h2>";

//     $classes = $this->M_classes->getClasses();
//     $allSalles = $this->M_salle->getAllSalles();

//     foreach ($classes as $classe) {
//         $idClasse = $classe->idClasse;
//         $idNiveau = $classe->idNiveau;
//         $idSerie = $classe->idSerie;
//         $idSalleClasse = $classe->idSalle;

//         echo "<hr><h4>Classe: {$classe->nomClasse} (ID: $idClasse)</h4>";

//         $this->db->where('idClasse', $idClasse)->delete('planning');
//         echo "<p style='color:darkorange;'>🗑 Planning supprimé pour cette classe.</p>";

//         $disciplines = $this->M_cours->get_disciplines_by_classe($idClasse);
//         if (empty($disciplines)) {
//             echo "<p style='color:red;'>❌ Aucune discipline trouvée pour cette classe.</p>";
//             continue;
//         }

//         $coefficients = [];
//         foreach ($this->M_planning->getDisciplinesParPriorite($idNiveau, $idSerie) as $item) {
//             $coefficients[$item->idDiscipline] = (int)$item->coefficient;
//         }

//         usort($disciplines, function ($a, $b) use ($coefficients) {
//             $coefA = $coefficients[$a['idDiscipline']] ?? 0;
//             $coefB = $coefficients[$b['idDiscipline']] ?? 0;
//             return $coefB <=> $coefA;
//         });

//         foreach ([true, false] as $phasePrioritaire) {
//             foreach ($disciplines as $discipline) {
//                 $idDiscipline = $discipline['idDiscipline'];
//                 $code = $discipline['codeDiscipline'];
//                 $quantum = $this->M_planning->getQuantumMinutes($idNiveau, $idSerie, $idDiscipline);
//                 $idProf = $this->M_cours->getProfesseurByClasseDiscipline($idClasse, $idDiscipline);

//                 if (!$idProf) {
//                     echo "<p style='color:red;'>❌ Pas de professeur pour $code.</p>";
//                     continue;
//                 }

//                 $priorite = $coefficients[$idDiscipline] ?? 0;
//                 $isPrioritaire = $priorite >= 5;

//                 if ($phasePrioritaire && !$isPrioritaire) continue;
//                 if (!$phasePrioritaire && $isPrioritaire) continue;

//                 $reste = $quantum - $this->M_planning->getHeuresPlanifiees($idClasse, $idDiscipline);
//                 if ($reste <= 0) {
//                     echo "<p style='color:green;'>✅ Quantum déjà respecté pour $code.</p>";
//                     continue;
//                 }

//                 $creneaux = $this->generer_creneaux();
//                 $totalCr = count($creneaux);
//                 $i = 0;

//                 while ($reste > 0 && $i < $totalCr) {
//                     $c = $creneaux[$i];
//                     $jour = $c['jour'];
//                     $debut = $c['debut'];
//                     $fin = $c['fin'];
//                     $duree = (strtotime($fin) - strtotime($debut)) / 60;

//                     // Évite plus de 2h de cours par discipline/jour
//                     $minutesJour = $this->M_planning->getMinutesPlanifieesDansJournee($idClasse, $idDiscipline, $jour);
//                     if ($minutesJour >= 120 || ($minutesJour + $duree) > 120) {
//                         $i++;
//                         continue;
//                     }

//                     $heureDebutMinute = (int)date('H', strtotime($debut)) * 60 + (int)date('i', strtotime($debut));
//                     if ($isPrioritaire && $heureDebutMinute > 14 * 60) {
//                         $i++;
//                         continue;
//                     }

//                     if (
//                         !$this->M_planning->professeurDisponible($idProf, $jour, $debut, $fin) ||
//                         !$this->M_planning->classeDisponible($idClasse, $jour, $debut, $fin)
//                     ) {
//                         $i++;
//                         continue;
//                     }

//                     $heures_utilisees = $this->M_planning->get_heures_utilisees_par_professeur($idProf);
//                     $credit_max = $this->M_professeur->get_credit_max_professeur($idProf);
//                     if ($heures_utilisees >= $credit_max) {
//                         $i++;
//                         continue;
//                     }

//                     // 🚀 Gestion salle spécialisée
//                     $idSalle = null;
//                     $isNomade = $this->M_planning->is_classe_nomade($idClasse);
//                     $disciplineCode = strtolower($code);

//                     if (!$isNomade) {
//                         // Salle fixe
//                         if ($this->M_planning->estSalleDisponible($idSalleClasse, $jour, $debut, $fin)) {
//                             $idSalle = $idSalleClasse;
//                         }
//                     } else {
//                         // Classe nomade → éviter labo
//                         foreach ($allSalles as $salle) {
//                             if ($salle->typeSalle !== 'laboratoire' &&
//                                 $this->M_planning->estSalleDisponible($salle->idSalle, $jour, $debut, $fin)) {
//                                 $idSalle = $salle->idSalle;
//                                 break;
//                             }
//                         }
//                     }

//                     //  Protection doublon
//                     $existing = $this->db
//                         ->where('jour_planning', $jour)
//                         ->where('heure_debut', $debut)
//                         ->where('heure_fin', $fin)
//                         ->where('idClasse', $idClasse)
//                         ->get('planning')
//                         ->num_rows();
//                     if ($existing > 0) {
//                         $i++;
//                         continue;
//                     }

//                     if ($duree > $reste) {
//                         $fin = date('H:i:s', strtotime($debut) + $reste * 60);
//                         $duree = $reste;
//                     }

//                     $this->M_planning->insert_planning([
//                         'jour_planning' => $jour,
//                         'heure_debut' => $debut,
//                         'heure_fin' => $fin,
//                         'idDiscipline' => $idDiscipline,
//                         'idProfesseur' => $idProf,
//                         'idClasse' => $idClasse,
//                         'idSalle' => $idSalle,
//                     ]);

//                     echo "<p style='color:green;'>✅ Séance $code programmée le $jour de $debut à $fin (Salle: $idSalle).</p>";

//                     $reste -= $duree;
//                     $i++;
//                 }

//                 if ($reste > 0) {
//                     echo "<p style='color:red;'>⛔ Quantum non atteint pour $code (reste $reste minutes).</p>";
//                 } else {
//                     echo "<p style='color:green;'>✅ Quantum respecté pour $code.</p>";
//                 }
//             }
//         }

//         echo "<p style='color:blue;'>🎯 Classe {$classe->nomClasse} traitée.</p>";
//     }

//     echo "<h3 style='color:blue;'>✅ Génération automatique terminée.</h3>";
// }




// public function generer_automatiquement()
// {
//     echo "<h2>Début génération automatique</h2>";

//     $classes = $this->M_classes->getClasses();
//     $allSalles = $this->M_salle->getAllSalles(); // <- on récupère toutes les salles


//     foreach ($classes as $classe) {
//         $idClasse = $classe->idClasse;
//         $idNiveau = $classe->idNiveau;
//         $idSerie = $classe->idSerie;
//         $idSalleClasse = $classe->idSalle;

//         echo "<hr><h4>Classe: {$classe->nomClasse} (ID: $idClasse)</h4>";

//         // Supprimer ancien planning
//         $this->db->where('idClasse', $idClasse)->delete('planning');
//         echo "<p style='color:darkorange;'>🗑 Planning supprimé pour cette classe.</p>";

//         // Récupérer disciplines
//         $disciplines = $this->M_cours->get_disciplines_by_classe($idClasse);
//         if (empty($disciplines)) {
//             echo "<p style='color:red;'>❌ Aucune discipline trouvée pour cette classe.</p>";
//             continue;
//         }

//         // Récupération des coefficients (priorité)
//         $coefficients = [];
//         foreach ($this->M_planning->getDisciplinesParPriorite($idNiveau, $idSerie) as $item) {
//             $coefficients[$item->idDiscipline] = (int)$item->coefficient;
//         }

//         // Tri décroissant des disciplines selon priorité
//         usort($disciplines, function ($a, $b) use ($coefficients) {
//             $coefA = $coefficients[$a['idDiscipline']] ?? 0;
//             $coefB = $coefficients[$b['idDiscipline']] ?? 0;
//             return $coefB <=> $coefA;
//         });

//         // Phase 1 : disciplines prioritaires, Phase 2 : non prioritaires
//         foreach ([true, false] as $phasePrioritaire) {
//             foreach ($disciplines as $discipline) {
//                 $idDiscipline = $discipline['idDiscipline'];
//                 $code = $discipline['codeDiscipline'];
//                 $quantum = $this->M_planning->getQuantumMinutes($idNiveau, $idSerie, $idDiscipline);
//                 $idProf = $this->M_cours->getProfesseurByClasseDiscipline($idClasse, $idDiscipline);

//                 if (!$idProf) {
//                     echo "<p style='color:red;'>❌ Pas de professeur pour $code.</p>";
//                     continue;
//                 }

//                 $priorite = $coefficients[$idDiscipline] ?? 0;
//                 $isPrioritaire = $priorite >= 5;

//                 if ($phasePrioritaire && !$isPrioritaire) continue;
//                 if (!$phasePrioritaire && $isPrioritaire) continue;

//                 $reste = $quantum - $this->M_planning->getHeuresPlanifiees($idClasse, $idDiscipline);
//                 if ($reste <= 0) {
//                     echo "<p style='color:green;'>✅ Quantum déjà respecté pour $code.</p>";
//                     continue;
//                 }

//                 $creneaux = $this->generer_creneaux();
//                 $totalCr = count($creneaux);
//                 $i = 0;

//                 // Flag pour vérifier séance labo
//                 $premiereSeanceLabo = true;

//                 while ($reste > 0 && $i < $totalCr) {
//                     $c = $creneaux[$i];
//                     $jour = $c['jour'];
//                     $debut = $c['debut'];
//                     $fin = $c['fin'];
//                     $duree = (strtotime($fin) - strtotime($debut)) / 60;

//                     $minutesJour = $this->M_planning->getMinutesPlanifieesDansJournee($idClasse, $idDiscipline, $jour);
//                     if ($minutesJour >= 120 || ($minutesJour + $duree) > 120) {
//                         $i++;
//                         continue;
//                     }

//                     $heureDebutMinute = (int)date('H', strtotime($debut)) * 60 + (int)date('i', strtotime($debut));
//                     if ($isPrioritaire && $heureDebutMinute > 14 * 60) {
//                         $i++;
//                         continue;
//                     }

//                     if (
//                         !$this->M_planning->professeurDisponible($idProf, $jour, $debut, $fin) ||
//                         !$this->M_planning->classeDisponible($idClasse, $jour, $debut, $fin)
//                     ) {
//                         $i++;
//                         continue;
//                     }

//                     $heures_utilisees = $this->M_planning->get_heures_utilisees_par_professeur($idProf);
//                     $credit_max = $this->M_professeur->get_credit_max_professeur($idProf);
//                     if ($heures_utilisees >= $credit_max) {
//                         $i++;
//                         continue;
//                     }

//                     // 🔹 Gestion des salles spécialisées
//                     $idSalle = null;
//                     $isNomade = $this->M_planning->is_classe_nomade($idClasse);

//                     if (in_array($code, ['PC', 'SVT']) && $idSerie == "S") {
//                         if ($premiereSeanceLabo && $this->M_planning->estSalleDisponibleSpecialisee($idDiscipline, $jour, $debut, $fin)) {
//                             $salleSpec = $this->M_salle->getSalleSpecialisee($idDiscipline);
//                             if ($salleSpec) {
//                                 $idSalle = $salleSpec->idSalle;
//                                 $premiereSeanceLabo = false; // Marquer comme déjà fait
//                             }
//                         }
//                     }

//                     // Si pas salle spécialisée → salle normale
//                     if (!$idSalle) {
//                         if (!$isNomade && $this->M_planning->estSalleDisponible($idSalleClasse, $jour, $debut, $fin)) {
//                             $idSalle = $idSalleClasse;
//                         } elseif ($isNomade) {
//                             $salles = $this->M_planning->getSallesDisponibles($jour, $debut, $fin);
//                             foreach ($allSalles as $salle) {
//                                 if ($this->M_planning->estSalleDisponible($salle->idSalle, $jour, $debut, $fin)) {
//                                     $idSalle = $salle->idSalle;
//                                     break;
//                                 }
//                             }
//                         }
//                     }

//                     if (!$idSalle) {
//                         $i++;
//                         continue;
//                     }

//                     // Ajustement de la durée
//                     if ($duree > $reste) {
//                         $fin = date('H:i:s', strtotime($debut) + $reste * 60);
//                         $duree = $reste;
//                     }

//                     $this->M_planning->insert_planning([
//                         'jour_planning' => $jour,
//                         'heure_debut' => $debut,
//                         'heure_fin' => $fin,
//                         'idDiscipline' => $idDiscipline,
//                         'idProfesseur' => $idProf,
//                         'idClasse' => $idClasse,
//                         'idSalle' => $idSalle,
//                     ]);

//                     echo "<p style='color:green;'>✅ Séance $code programmée le $jour de $debut à $fin (Salle: $idSalle).</p>";

//                     $reste -= $duree;
//                     $i++;
//                 }

//                 if ($reste > 0) {
//                     echo "<p style='color:red;'>⛔ Quantum non atteint pour $code (reste $reste minutes).</p>";
//                 } else {
//                     echo "<p style='color:green;'>✅ Quantum respecté pour $code.</p>";
//                 }
//             }
//         }

//         echo "<p style='color:blue;'>🎯 Classe {$classe->nomClasse} traitée.</p>";
//     }

//     echo "<h3 style='color:blue;'>✅ Génération automatique terminée.</h3>";


  
