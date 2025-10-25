<!DOCTYPE html>
<!-- saved from url=(0084)https://rqr57mjrnr2bh55xwy5w.c.wbsm.ai/?v=25&__websim_origin=https%3A%2F%2Fwebsim.ai -->
<html w-tid="0">

<head w-tid="1">
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <style>
    html {
      min-height: 100%
    }

    .ctxmenu {
      position: fixed;
      border: 1px solid #999;
      padding: 2px 0;
      box-shadow: #aaa 3px 3px 3px;
      background: #fff;
      margin: 0;
      z-index: 9999;
      overflow-y: auto;
      font: 15px Verdana, sans-serif;
      box-sizing: border-box
    }

    .ctxmenu li {
      margin: 1px 0;
      display: block;
      position: relative;
      user-select: none
    }

    .ctxmenu li.heading {
      font-weight: bold;
      margin-left: -5px
    }

    .ctxmenu li span {
      display: block;
      padding: 2px 20px;
      cursor: default
    }

    .ctxmenu li a {
      color: inherit;
      text-decoration: none
    }

    .ctxmenu li.icon {
      padding-left: 15px
    }

    .ctxmenu img.icon {
      position: absolute;
      width: 18px;
      left: 10px;
      top: 2px
    }

    .ctxmenu li.disabled {
      color: #ccc
    }

    .ctxmenu li.divider {
      border-bottom: 1px solid #aaa;
      margin: 5px 0
    }

    .ctxmenu li.interactive:hover {
      background: rgba(0, 0, 0, .1)
    }

    .ctxmenu li.submenu::after {
      content: "";
      position: absolute;
      display: block;
      top: 0;
      bottom: 0;
      right: .4em;
      margin: auto .1rem auto auto;
      border-right: 1px solid #000;
      border-top: 1px solid #000;
      transform: rotate(45deg);
      width: .3rem;
      height: .3rem
    }

    .ctxmenu li.submenu.disabled::after {
      border-color: #ccc
    }
  </style>
  <!--<base href="" simulated-href="." w-tid="2">-->
  <base href=".">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="./fonts.css">
  <link rel="stylesheet" href="./ctxmenu.css">




  <meta name="viewport" content="width=device-width,initial-scale=1" w-tid="4">
  <title w-tid="5">Générateur d'Emploi du Temps Scolaire</title>

  <link href="./css2" rel="stylesheet" w-tid="6">
  <link href="./all.min.css" rel="stylesheet" w-tid="7">

  <style w-tid="8">
    :root {
      --primary-color: #1e3d59;
      --secondary-color: #17c3b2;
      --accent-color: #227c9d;
      --background-light: #e8f4f8;
      --text-dark: #132639;
    }

    body {
      font-family: 'Montserrat', sans-serif;
      margin: 0;
      min-height: 100vh;
      background: linear-gradient(125deg, var(--background-light) 0%, #ffffff 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 2rem;
    }

    .container {
      position: relative;
      background: rgba(255, 255, 255, 0.92);
      padding: 3rem;
      border-radius: 30px;
      box-shadow: 0 25px 50px -12px rgba(30, 61, 89, 0.25);
      width: 90%;
      max-width: 1000px;
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    h1 {
      font-family: 'Playfair Display', serif;
      color: var(--text-dark);
      font-size: 2.8em;
      margin-bottom: 2.5rem;
      font-weight: 700;
      text-align: center;
      position: relative;
    }

    h1::after {
      content: '';
      position: absolute;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      width: 150px;
      height: 4px;
      background: linear-gradient(90deg, var(--secondary-color), var(--accent-color));
      border-radius: 2px;
    }

    .grade-section {
      margin: 2rem 0;
      padding: 1.5rem;
      background: rgba(255, 255, 255, 0.5);
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
      transform: perspective(1000px) rotateX(0deg);
      transition: transform 0.5s ease;
    }

    .grade-section:hover {
      transform: perspective(1000px) rotateX(2deg);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .grade-header {
      display: flex;
      align-items: center;
      gap: 1rem;
      cursor: pointer;
      padding: 0.5rem;
      transition: all 0.3s ease;
      justify-content: space-between;
    }

    .grade-header:hover {
      transform: translateX(10px);
    }

    .grade-title {
      font-family: 'Playfair Display', serif;
      color: var(--primary-color);
      font-size: 1.8em;
      margin-bottom: 1.5rem;
      padding-left: 1rem;
      border-left: 4px solid var(--accent-color);
      flex-grow: 1;
    }

    .grade-icon {
      font-size: 1.5em;
      color: var(--accent-color);
    }

    .class-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1.5rem;
      padding: 0.5rem;
      transition: all 0.3s ease;
    }

    .class-btn {
      background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
      color: white;
      border: none;
      padding: 1.2rem;
      /* padding: 20px 20px; */
      font-size: 1.1rem;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-family: 'Montserrat', sans-serif;
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      position: relative;
      overflow: hidden;
    }

    .class-btn::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
      transform: rotate(45deg);
      transition: transform 0.5s ease;
    }

    .class-btn:hover::before {
      transform: rotate(45deg) translate(50%, 50%);
    }

    .class-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(34, 124, 157, 0.2);
    }

    .class-btn i {
      font-size: 1.2em;
      transition: transform 0.3s ease;
    }

    .generate-all-btngrs {
      width: 292px;
      margin-top: 50px;
    }
    .generate-all-btn {
      background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
      color: white;
      border: none;
      padding: 1rem 1.5rem;
      font-size: 1.1rem;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-family: 'Montserrat', sans-serif;
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      position: relative;
      overflow: hidden;
      margin-left: 1rem;
      box-shadow: 0 4px 15px rgba(23, 195, 178, 0.2);
      animation: pulse 2s infinite;
      text-decoration: none;
    }

    .generate-all-btn::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
      transform: rotate(45deg);
      transition: transform 0.5s ease;
    }

    .generate-all-btn:hover::before {
      transform: rotate(45deg) translate(50%, 50%);
    }

    .generate-all-btn:hover {
      animation: none;
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 8px 25px rgba(23, 195, 178, 0.3);
    }

    .generate-all-btn:active {
      transform: translateY(1px);
    }

    .generate-all-btn i {
      font-size: 1.2em;
      transition: transform 0.3s ease;
    }

    .generate-all-btn:hover i {
      transform: rotate(15deg);
    }

    @keyframes pulse {
      0% {
        box-shadow: 0 4px 15px rgba(23, 195, 178, 0.2);
      }

      50% {
        box-shadow: 0 4px 25px rgba(23, 195, 178, 0.4);
      }

      100% {
        box-shadow: 0 4px 15px rgba(23, 195, 178, 0.2);
      }
    }

    .hidden {
      display: none;
    }

    /* Modal styles */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .modal-content {
      background: white;
      padding: 2rem;
      border-radius: 15px;
      width: 90%;
      max-width: 800px;
      /* max-height: 80vh; */
      /* overflow-y: auto; */
      position: relative;
      transform: scale(0.9);
      opacity: 0;
      transition: all 0.3s ease;
    }

    .modal.active .modal-content {
      transform: scale(1);
      opacity: 1;
    }

    .close-modal {
      position: absolute;
      right: 20px;
      top: 20px;
      font-size: 24px;
      cursor: pointer;
      color: var(--text-dark);
    }

    .timetable {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    .timetable th,
    .timetable td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }

    .timetable th {
      background: var(--primary-color);
      color: white;
    }

    .timetable tr:nth-child(even) {
      background: #f9f9f9;
    }

    .timetable-container {
      margin-bottom: 2rem;
      padding-bottom: 2rem;
      border-bottom: 1px solid #eee;
    }

    .timetable-container:last-child {
      border-bottom: none;
    }

    .timetable td {
      position: relative;
      transition: all 0.3s ease;
    }

    .timetable td:hover {
      background: var(--background-light);
      transform: scale(1.05);
      z-index: 1;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    /* Animation classes */
    .fade-in {
      animation: fadeIn 0.3s ease-in;
    }

    .fade-out {
      animation: fadeOut 0.3s ease-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeOut {
      from {
        opacity: 1;
        transform: translateY(0);
      }

      to {
        opacity: 0;
        transform: translateY(-10px);
      }
    }

    .ripple {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.4);
      transform: scale(0);
      animation: ripple 0.6s linear;
      pointer-events: none;
    }

    @keyframes ripple {
      to {
        transform: scale(4);
        opacity: 0;
      }
    }

    @media (max-width: 768px) {
      .container {
        padding: 2rem;
      }

      h1 {
        font-size: 2.2em;
      }

      .grade-title {
        font-size: 1.5em;
      }

      .class-grid {
        grid-template-columns: 1fr;
      }
    }

    .background-decorator {
      position: fixed;
      width: 100vw;
      height: 100vh;
      pointer-events: none;
      z-index: -1;
    }

    .circle {
      position: absolute;
      border-radius: 50%;
      opacity: 0.06;
      animation: floatCircle 25s infinite ease-in-out;
    }

    .circle-1 {
      width: 400px;
      height: 400px;
      background: var(--accent-color);
      top: -10%;
      right: -5%;
    }

    .circle-2 {
      width: 300px;
      height: 300px;
      background: var(--secondary-color);
      bottom: -10%;
      left: -5%;
    }

    .circle-3 {
      width: 200px;
      height: 200px;
      background: var(--primary-color);
      top: 40%;
      right: 20%;
    }

    @keyframes floatCircle {

      0%,
      100% {
        transform: translate(0, 0) rotate(0deg);
      }

      25% {
        transform: translate(15px, -15px) rotate(5deg);
      }

      50% {
        transform: translate(0, -30px) rotate(0deg);
      }

      75% {
        transform: translate(-15px, -15px) rotate(-5deg);
      }
    }
  </style>
  <style w-tid="8">
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #3498db;
      --accent-color: #2980b9;
      --background-light: #ecf0f1;
      --text-dark: #2c3e50;
      --cell-hover: #e8f4f8;
    }

    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      min-height: 100vh;
      background: linear-gradient(120deg, #f6f9fc 0%, #ffffff 100%);
      padding: 2rem;
    }

    .timetable-container {
      background: rgba(255, 255, 255, 0.98);
      border-radius: 30px;
      box-shadow: 0 20px 40px rgba(44, 62, 80, 0.1);
      padding: 3rem;
      margin: 0 auto;
      max-width: 1200px;
      transform-style: preserve-3d;
      perspective: 1000px;
      animation: containerFadeIn 0.8s ease-out forwards;
    }

    @keyframes containerFadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .header {
      text-align: center;
      margin-bottom: 3.5rem;
      position: relative;
    }

    .header::after {
      content: '';
      position: absolute;
      bottom: -20px;
      left: 50%;
      transform: translateX(-50%);
      width: 120px;
      height: 4px;
      background: linear-gradient(90deg, var(--secondary-color), var(--accent-color));
      border-radius: 4px;
    }

    h1 {
      font-family: 'Montserrat', sans-serif;
      color: var(--primary-color);
      font-size: 3.2em;
      margin-bottom: 0.5rem;
      letter-spacing: 2px;
      font-weight: 700;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }

    .class-info {
      color: var(--accent-color);
      font-size: 1.4em;
      font-weight: 500;
      margin-top: 1rem;
      opacity: 0;
      animation: slideUp 0.6s ease-out 0.3s forwards;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .timetable {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 15px;
      margin-top: 2rem;
    }

    .timetable th,
    .timetable td {
      padding: 1.3rem;
      text-align: center;
      border: none;
    }

    .timetable th {
      background: linear-gradient(145deg, var(--primary-color), var(--accent-color));
      color: white;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 2px;
      font-size: 0.95em;
      position: relative;
      overflow: hidden;
    }

    .timetable th:first-child {
      border-top-left-radius: 20px;
      border-bottom-left-radius: 20px;
    }

    .timetable th:last-child {
      border-top-right-radius: 20px;
      border-bottom-right-radius: 20px;
    }

    .course-cell {
      background: var(--background-light);
      padding: 1.2rem;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
      transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
      transform: translateZ(0);
    }

    .course-cell:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
      background: var(--cell-hover);
    }

    .course-name {
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 0.6rem;
      font-size: 1.15em;
    }

    .course-teacher {
      font-size: 0.95em;
      color: var(--accent-color);
      font-weight: 500;
    }

    .course-room {
      font-size: 0.9em;
      color: var(--secondary-color);
      margin-top: 0.5rem;
      font-weight: 500;
    }

    .time-column {
      background: var(--accent-color);
      color: white;
      font-weight: 600;
      width: 130px;
      border-radius: 12px;
      box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .empty-cell {
      background: rgba(236, 240, 241, 0.4);
      border-radius: 15px;
      transition: all 0.4s ease;
    }

    .empty-cell:hover {
      background: rgba(236, 240, 241, 0.7);
      transform: scale(1.02);
    }

    .current-time {
      position: relative;
    }

    .current-time::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 5px;
      background: var(--secondary-color);
      animation: glow 2s infinite;
      border-radius: 3px;
    }

    @keyframes glow {
      0% {
        box-shadow: 0 0 5px var(--secondary-color);
      }

      50% {
        box-shadow: 0 0 20px var(--secondary-color);
      }

      100% {
        box-shadow: 0 0 5px var(--secondary-color);
      }
    }

    @media (max-width: 768px) {
      .timetable-container {
        padding: 1.5rem;
      }

      .timetable th,
      .timetable td {
        padding: 0.8rem;
        font-size: 0.9em;
      }

      h1 {
        font-size: 2.2em;
      }
    }

    
  </style>
</head>

<body w-tid="9">

  <div class="background-decorator" w-tid="10">
    <div class="circle circle-1" w-tid="11"></div>
    <div class="circle circle-2" w-tid="12"></div>
    <div class="circle circle-3" w-tid="13"></div>
  </div>

  <!DOCTYPE html>
  <html lang="fr">

  <head>
    <meta charset="UTF-8">
    <title>Génération Par Niveau</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/fonts.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/ctxmenu.css') ?>">




    <link rel="stylesheet" href="./fonts.css">
    <link rel="stylesheet" href="./ctxmenu.css">


    <meta name="viewport" content="width=device-width,initial-scale=1" w-tid="4">
    <title w-tid="5">Emploi du Temps</title>

    <link href="./css2" rel="stylesheet" w-tid="6">
    <link href="./all.min.css" rel="stylesheet" w-tid="7">

    <style>
      .class-planning {
        margin: 1em 0;
      }

      .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
      }

      .modal-content {
        background: #fff;
        padding: 1em;
        border-radius: .5em;
        width: 80%;
        max-width: 600px;
      }

      .close-modal {
        float: right;
        cursor: pointer;
      }

      .codeDiscipline {
        font-weight: 700;
        color: #34495e;
        font-family: 'Times New Roman', Times, sans-serif;
        font-size: 20px;
      }
      .nomProfesseur {
        font-weight: 200;
        color:rgb(19, 19, 19);
        font-family: 'Times New Roman', Times, sans-serif;
        font-size: 17px;
      }
      .libelleSalle {
        font-weight: 400;
        color:rgb(19, 19, 19);
        font-family: 'Times New Roman', Times, sans-serif;
        font-size: 18px;
      }

    </style>
  </head>

  <body>
    <div class="container">
      <h1>Génération Par Niveau</h1>
<a href="<?php echo site_url('C_generation/generer_automatiquement'); ?>" class="btn btn-success generate-all-btn generate-all-btngrs" onclick="return confirm('Êtes-vous sûr de vouloir générer automatiquement tous les plannings ? Cela va écraser les anciens.');">
    <i class="fas fa-calendar-week"></i> Auto-génération globale
</a>
      <?php if (!empty($niveaux)): ?>
        <?php foreach ($niveaux as $niveau): ?>
          <div class="grade-section">
            <div class="grade-header">
              <h2 class="grade-title"><?= htmlspecialchars($niveau->libelle) ?></h2>
              <i class="fas grade-icon fa-chevron-down toggle-classes-icon"></i>
              <a href="<?= site_url('C_generation/generer_par_niveau_serie/' . $niveau->idNiveau) ?>" class="btn btn-success generate-all-btn">
                <i class="fas fa-calendar-week"></i> Générer tout
              </a>
            </div>

            <div class="class-grid hidden fade-in fade-out">
              <?php if (!empty($niveau->classes)): ?>
                <?php foreach ($niveau->classes as $classe): ?>
                  <button class="class-btn" onclick="openModalWithPlanning(<?= $classe->idClasse ?>)">
                    <i class="fas fa-calendar-alt"></i> <?= htmlspecialchars($classe->nomClasse) ?>
                  </button>

                  <!-- Planning caché à injecter dans la modale -->
                  <div id="planning-<?= $classe->idClasse ?>" data-nomclasse="<?= htmlspecialchars($classe->nomClasse) ?>" style="display: none;">
                    <?php if (isset($plannings[$classe->idClasse]) && !empty($plannings[$classe->idClasse])): ?>
                      <?php
                      $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
                      $creneaux = [];

                      foreach ($plannings[$classe->idClasse] as $p) {
                        $horaire = $p['heure_debut'] . ' - ' . $p['heure_fin'];
                        if (!in_array($horaire, $creneaux)) {
                          $creneaux[] = $horaire;
                        }
                      }

                      sort($creneaux);
                      ?>

                      <table class="table table-bordered table-striped" cellpadding="5" cellspacing="0">
                        <thead>
                          <tr>
                            <th>Horaire</th>
                            <?php foreach ($jours as $jour): ?>
                              <th><?= $jour ?></th>
                            <?php endforeach; ?>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($creneaux as $creneau): ?>
                            <tr>
                              <td><?= $creneau ?></td>
                              <?php foreach ($jours as $jour): ?>
                                <td>
                                  <?php
                                  $found = false;
                                  foreach ($plannings[$classe->idClasse] as $p) {
                                    $heure = $p['heure_debut'] . ' - ' . $p['heure_fin'];
                                    if ($p['jour_planning'] === $jour && $heure === $creneau) {
                                      // echo '<div class="course-cell">';
                                      // echo '<div class="course-name">' . htmlspecialchars($p['codeDiscipline']) . '</div>';
                                      // echo '<div class="course-teacher">' . htmlspecialchars($p['nomProfesseur']) . ' ' . htmlspecialchars($p['prenomProfesseur']) . '</div>';
                                      // echo '<div class="course-room">' . htmlspecialchars($p['libelleSalle']) . '</div>';
                                      // echo '</div>';
                                      echo '<div class="globale">';
                                      echo '<div class="codeDiscipline">' . htmlspecialchars($p['codeDiscipline']) . '</br>' . '</div>';
                                      echo '<div class="nomProfesseur">' . htmlspecialchars($p['nomProfesseur']) . '</br>' . '</div>';
                                      echo '<div class="libelleSalle">' . htmlspecialchars($p['libelleSalle']) . '</div>';
                                      echo '</div>';
                                      $found = true;
                                      break;
                                    }
                                  }
                                  if (!$found) {
                                    echo '-';
                                  }
                                  ?>
                                </td>
                              <?php endforeach; ?>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>


                    <?php else: ?>
                      <p>Aucun planning disponible pour cette classe.</p>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <p class="no-classes">Aucune classe trouvée pour ce niveau.</p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="no-niveaux">Aucun niveau disponible.</p>
      <?php endif; ?>

    </div>

    <!-- ✅ Script pour activer l'affichage/masquage des classes -->
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const headers = document.querySelectorAll('.grade-header');

        headers.forEach(header => {
          const toggleIcon = header.querySelector('.toggle-classes-icon');
          const classGrid = header.parentElement.querySelector('.class-grid');

          toggleIcon.addEventListener('click', () => {
            classGrid.classList.toggle('hidden');
            toggleIcon.classList.toggle('fa-chevron-down');
            toggleIcon.classList.toggle('fa-chevron-up');
          });
        });
      });
    </script>

    <!-- ✅ Optionnel : styles à ajouter si ce n’est pas déjà fait -->
    <style>
      .hidden {
        display: none;
      }

      .fade-in {
        animation: fadeIn 0.3s ease-in;
      }

      @keyframes fadeIn {
        from {
          opacity: 0;
        }

        to {
          opacity: 1;
        }
      }

      .toggle-classes-icon {
        cursor: pointer;
        margin-left: 100px;
        font-size: 1.2em;
      }

      .grade-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
      }

      .class-grid {
        margin-top: 10px;
      }
    </style>

    <!-- Modal -->
    <div class="modal" id="timetableModal">
      <div class="modal-content">
        <span class="close-modal">&times;</span>
        <h2 id="modalTitle">Emploi du Temps</h2>
        <div id="timetableBody"></div>
      </div>
    </div>

    <!-- JavaScript -->
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('timetableModal');
        const modalTitle = document.getElementById('modalTitle');
        const timetableBody = document.getElementById('timetableBody');
        const closeBtn = document.querySelector('.close-modal');

        window.openModalWithPlanning = function(idClasse) {
          const planningDiv = document.getElementById('planning-' + idClasse);
          if (!planningDiv) return;

          const nomClasse = planningDiv.getAttribute('data-nomclasse') || nomClasse;

          modalTitle.textContent = 'Emploi du Temps - Classe ' + nomClasse;
          timetableBody.innerHTML = planningDiv.innerHTML;

          modal.style.display = 'flex';
          modal.classList.add('active');
        };

        closeBtn.addEventListener('click', function() {
          modal.classList.remove('active');
          modal.style.display = 'none';
          timetableBody.innerHTML = '';
        });

        window.addEventListener('click', function(e) {
          if (e.target === modal) {
            modal.classList.remove('active');
            modal.style.display = 'none';
            timetableBody.innerHTML = '';
          }
        });
      });
    </script>

    <!-- CSS pour la modale -->
    <style>
      .class-btn {
        background-color: #3498db;
        color: white;
        border: none;
        /* padding: 10px 20px; */
        margin: 5px;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
      }

      .class-btn:hover {
        background-color: #2980b9;
      }

      .class-planning {
        margin: 15px 0;
      }

      table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        background-color: #f9f9f9;
        border-radius: 8px;
        overflow: hidden;
      }

      th,
      td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #ddd;
      }

      th {
        background-color: #2c3e50;
        color: white;
      }

      tr:hover {
        background-color: #f1f1f1;
      }

      .modal-content {
        background-color: white;
        border-radius: 8px;
        padding: 20px;
        max-width: 853px;
        margin: auto;
      }

      .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        /* padding-top: 60px; */
        padding-top: 9px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
      }

      .close-modal {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
      }

      .close-modal:hover {
        color: black;
      }

      .container {
        padding: 30px;
      }

      h1,
      h2 {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        color: #34495e;
      }
    </style>


  </body>

  </html>