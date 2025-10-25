<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = false;

$route['C_classes'] = 'C_classes/index';
$route['C_classes/create'] = 'C_classes/create';
$route['C_classes/update/(:num)'] = 'C_classes/update/$1';
$route['C_classes/change/(:num)'] = 'C_classes/change/$1';
$route['C_classes/delete/(:num)'] = 'C_classes/delete/$1';

$route['C_salle'] = 'C_salle/index';
$route['C_salle/create'] = 'C_salle/create';
$route['C_salle/update/(:num)'] = 'C_salle/update/$1';
$route['C_salle/change/(:num)'] = 'C_salle/change/$1'; // Gérer la soumission des modifications
$route['C_salle/delete/(:num)'] = 'C_salle/delete/$1';

$route['C_niveau'] = 'C_niveau/index';
$route['C_niveau/create'] = 'C_niveau/create';
$route['C_niveau/update/(:num)'] = 'C_niveau/update/$1'; // Charger le formulaire de modification pour un niveau
$route['C_niveau/change/(:num)'] = 'C_niveau/change/$1'; // Gérer la soumission des modifications
$route['C_niveau/delete/(:num)'] = 'C_niveau/delete/$1';

$route['C_serie'] = 'C_serie/index';
$route['C_serie/create'] = 'C_serie/create';
$route['C_serie/update/(:num)'] = 'C_serie/update/$1';
$route['C_serie/change/(:num)'] = 'C_serie/change/$1';
$route['C_serie/delete/(:num)'] = 'C_serie/delete/$1';

// C_creneauxhoraires

$route['C_creneauxhoraires'] = 'C_creneauxhoraires/index';
$route['C_creneauxhoraires/create'] = 'C_creneauxhoraires/create';
$route['C_creneauxhoraires/update/(:num)'] = 'C_creneauxhoraires/update/$1';
$route['C_creneauxhoraires/change/(:num)'] = 'C_creneauxhoraires/change/$1';
$route['C_creneauxhoraires/delete/(:num)'] = 'C_creneauxhoraires/delete/$1';

$route['C_quantumhor'] = 'C_quantumhor/index';
$route['C_quantumhor/create'] = 'C_quantumhor/create';
$route['C_quantumhor/update/(:num)'] = 'C_quantumhor/update/$1';
$route['C_quantumhor/change/(:num)'] = 'C_quantumhor/change/$1';
$route['C_quantumhor/delete/(:num)'] = 'C_quantumhor/delete/$1';

$route['C_priorite'] = 'C_priorite/index';
$route['C_priorite/create'] = 'C_priorite/create';
$route['C_priorite/update/(:num)'] = 'C_priorite/update/$1';
$route['C_priorite/change/(:num)'] = 'C_priorite/change/$1';
$route['C_priorite/delete/(:num)'] = 'C_priorite/delete/$1';

$route['discipline'] = 'discipline/index';  // Afficher la liste des disciplines
$route['discipline/create'] = 'discipline/create';  // Afficher le formulaire d'ajout
$route['discipline/store'] = 'discipline/store';  // Enregistrer la nouvelle discipline
$route['discipline/edit/(:num)'] = 'discipline/edit/$1';  // Formulaire de modification
$route['discipline/update/(:num)'] = 'discipline/update/$1';  // Mettre à jour une discipline
$route['discipline/delete/(:num)'] = 'discipline/delete/$1';  // Supprimer une discipline

// Route pour afficher la liste des corps
$route['corps'] = 'C_corps/index';
// Route pour créer un nouveau corps
$route['C_corps/create'] = 'C_corps/create';
// Route pour modifier un corps existant
$route['C_corps/edit/(:num)'] = 'C_corps/edit/$1';
// Route pour supprimer un corps
$route['C_corps/delete/(:num)'] = 'C_corps/delete/$1';

$route['professeur'] = 'C_professeur/index';
$route['professeur/create'] = 'C_professeur/create';
$route['professeur/edit/(:num)'] = 'C_professeur/edit/$1';
$route['professeur/delete/(:num)'] = 'C_professeur/delete/$1';

// / Route pour afficher la liste des crédits horaires
$route['credithoraire'] = 'C_credithoraire/index';
// Route pour créer un nouveau crédit horaire
$route['credithoraire/create'] = 'C_credithoraire/create';
// Route pour modifier un crédit horaire existant
$route['credithoraire/edit/(:num)'] = 'C_credithoraire/edit/$1';
// Route pour supprimer un crédit horaire
$route['credithoraire/delete/(:num)'] = 'C_credithoraire/delete/$1';

$route['C_ponderation'] = 'C_ponderation/index';
$route['ponderation/create'] = 'C_ponderation/create';
$route['ponderation/edit/(:num)'] = 'C_ponderation/edit/$1';
$route['ponderation/delete/(:num)'] = 'C_ponderation/delete/$1';

$route['cours'] = 'C_cours/index';
$route['cours/create'] = 'C_cours/create';
$route['cours/edit/(:num)'] = 'C_cours/edit/$1';
$route['cours/delete/(:num)'] = 'C_cours/delete/$1';

// $route['C_generation'] = 'C_generation/index';
$route['C_generation/generer_par_niveau/(:num)'] = 'C_generation/generer_par_niveau/$1';


$route['generation/recuperer_quantumhoraire_par_classe_niveau_serie/(:num)/(:num)/(:num)'] = 'generation/recuperer_quantumhoraire_par_classe_niveau_serie/$1/$2/$3';

// $route['C_generation/generateEmploiDuTemps'] = 'C_generation/generateEmploiDuTemps';
$route['C_generation/(:num)'] = 'C_generation/generer_par_niveau_serie/$1';
// $route['Planning/generer_by_niveau/(:num)'] = 'C_generation/generer_par_niveau_serie/$1';

$route['ajouter_planning'] = 'C_generation/ajouter_planning';
$route['generation_emploi_du_temps'] = 'C_generation/afficher_emploi_du_temps';


$route['C_generation/create'] = 'C_generation/create';
$route['C_generation/enregistrer'] = 'C_generation/enregistrer';

$route['C_generation/create'] = 'C_generation/create';
$route['plannC_generationing/save'] = 'C_generation/save';
