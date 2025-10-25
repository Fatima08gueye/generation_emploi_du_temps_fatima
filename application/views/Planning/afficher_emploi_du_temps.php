<!DOCTYPE html>
<!-- saved from url=(0086)https://rqr57mjrnr2bh55xwy5w.c.websim.ai/?v=31&__websim_origin=https%3A%2F%2Fwebsim.ai -->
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
    </style><!--<base href="" simulated-href="." w-tid="2">-->
    <base href=".">
    <link rel="stylesheet" href="./fonts.css">
    <link rel="stylesheet" href="./ctxmenu.css">


    <meta name="viewport" content="width=device-width,initial-scale=1" w-tid="4">
    <title w-tid="5">Emploi du Temps</title>

    <link href="./css2" rel="stylesheet" w-tid="6">
    <link href="./all.min.css" rel="stylesheet" w-tid="7">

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

    <?php if (!empty($niveaux)) : ?>
      
        <?php foreach ($niveaux as $niveau) : ?>
            <div class="timetable-container" w-tid="10">
                <div class="header" w-tid="11">
                    <h1 w-tid="12">Emploi du Temps</h1>
                    <div class="class-info" id="classInfo" w-tid="13">Niveau: <?= htmlspecialchars($niveau->libelle) ?></div>
                </div>

                <?php if (!empty($niveau->classes)) : ?>
                    <?php foreach ($niveau->classes as $classe) : ?>
                        <h3>Classe : <?= htmlspecialchars($classe->nomClasse) ?></h3>
                        <table class="timetable" w-tid="14">
                            <thead w-tid="15">
                                <tr w-tid="16">
                                    <th class="time-column" w-tid="17">Horaire</th>
                                    <th w-tid="18">Lundi</th>
                                    <th w-tid="19">Mardi</th>
                                    <th w-tid="20">Mercredi</th>
                                    <th w-tid="21">Jeudi</th>
                                    <th w-tid="22">Vendredi</th>
                                    <th w-tid="23">Samedi</th>
                                </tr>
                            </thead>
                            <tbody id="timetableBody" w-tid="23">
                                <?php if (!empty($plannings[$classe->idClasse])) : ?>
                                    <?php
                                    // Trier les plannings par heure de début
                                    usort($plannings[$classe->idClasse], function ($a, $b) {
                                        return strtotime($a['heure_debut']) - strtotime($b['heure_debut']);
                                    });

                                    $horaires = []; // Stocke les horaires uniques pour la classe

                                    // Réorganiser les plannings pour éviter les doublons
                                    foreach ($plannings[$classe->idClasse] as $planning) {
                                        $heure_key = $planning['heure_debut'] . ' - ' . $planning['heure_fin'];
                                        $horaires[$heure_key][$planning['jour_planning']] = $planning;
                                    }
                                    ?>

                                    <?php foreach ($horaires as $horaire => $jours_plannings) : ?>
                                        <tr>
                                            <td class="time-column"><?= htmlspecialchars($horaire) ?></td>
                                            <?php
                                            $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi','Samedi'];
                                            foreach ($jours as $jour) {
                                                if (isset($jours_plannings[$jour])) {
                                                    $planning = $jours_plannings[$jour];
                                                    echo '<td>
                                                            <div class="course-cell">
                                                            <div class="course-name">' . htmlspecialchars($planning['codeDiscipline']) . '</div>
                                                            <div class="course-teacher">' . htmlspecialchars($planning['nomProfesseur']) . '</div>
                                                            <div class="course-room">' . htmlspecialchars($planning['libelleSalle']) . '</div>
                                                            </div>
                                                        </td>';
                                                } else {
                                                    echo '<td class="empty-cell"></td>';
                                                }
                                            }
                                            ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="6">Aucun planning disponible pour cette classe.</td>
                                    </tr>
                                <?php endif; ?> <!-- Fermeture du premier if -->

                            </tbody> <!-- Fermeture correcte du tbody -->

                        </table> <!-- Fermeture correcte de la table -->

                    <?php endforeach; ?> <!-- Fermeture correcte du foreach sur les classes -->

                <?php else : ?>
                    <p class="text-warning">Aucune classe trouvée pour ce niveau.</p>
                <?php endif; ?>

            </div> <!-- Fermeture correcte du div de la classe -->

        <?php endforeach; ?> <!-- Fermeture correcte du foreach sur les niveaux -->

    <?php else : ?>
        <p class="text-danger text-center">Aucun niveau trouvé.</p>
    <?php endif; ?> <!-- Fermeture correcte du premier if -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>