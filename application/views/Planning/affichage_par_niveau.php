<!DOCTYPE html>
<!-- saved from url=(0084)https://rqr57mjrnr2bh55xwy5w.c.wbsm.ai/?v=25&__websim_origin=https%3A%2F%2Fwebsim.ai -->
<html w-tid="0"><head w-tid="1"><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"><style>html{min-height:100%}.ctxmenu{position:fixed;border:1px solid #999;padding:2px 0;box-shadow:#aaa 3px 3px 3px;background:#fff;margin:0;z-index:9999;overflow-y:auto;font:15px Verdana, sans-serif;box-sizing:border-box}.ctxmenu li{margin:1px 0;display:block;position:relative;user-select:none}.ctxmenu li.heading{font-weight:bold;margin-left:-5px}.ctxmenu li span{display:block;padding:2px 20px;cursor:default}.ctxmenu li a{color:inherit;text-decoration:none}.ctxmenu li.icon{padding-left:15px}.ctxmenu img.icon{position:absolute;width:18px;left:10px;top:2px}.ctxmenu li.disabled{color:#ccc}.ctxmenu li.divider{border-bottom:1px solid #aaa;margin:5px 0}.ctxmenu li.interactive:hover{background:rgba(0, 0, 0, .1)}.ctxmenu li.submenu::after{content:"";position:absolute;display:block;top:0;bottom:0;right:.4em;margin:auto .1rem auto auto;border-right:1px solid #000;border-top:1px solid #000;transform:rotate(45deg);width:.3rem;height:.3rem}.ctxmenu li.submenu.disabled::after{border-color:#ccc}</style>
  <!--<base href="" simulated-href="." w-tid="2">--><base href=".">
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
      background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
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
      gap: 10px;
      position: relative;
      overflow: hidden;
      margin-left: 1rem;
      box-shadow: 0 4px 15px rgba(23, 195, 178, 0.2);
      animation: pulse 2s infinite;
    }

    .generate-all-btn::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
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
      0% { box-shadow: 0 4px 15px rgba(23, 195, 178, 0.2); }
      50% { box-shadow: 0 4px 25px rgba(23, 195, 178, 0.4); }
      100% { box-shadow: 0 4px 15px rgba(23, 195, 178, 0.2); }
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
      max-height: 80vh;
      overflow-y: auto;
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

    .timetable th, .timetable td {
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
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
      background: rgba(255,255,255,0.4);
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
      0%, 100% { 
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
</head>
<body w-tid="9">

<div class="background-decorator" w-tid="10">
  <div class="circle circle-1" w-tid="11"></div>
  <div class="circle circle-2" w-tid="12"></div>
  <div class="circle circle-3" w-tid="13"></div>
</div>

<div class="container" w-tid="14">
  <h1 w-tid="15">Génération Par Niveau</h1>
  <?php if (!empty($niveaux)): ?>
    <?php foreach ($niveaux as $niveau): ?>
        <div class="grade-section">
            <div class="grade-header">
                <h2 class="grade-title"><?php echo $niveau->libelle; ?></h2>
                <i class="fas grade-icon fa-chevron-down"></i>
                <button class="generate-all-btn">
                    <i class="fas fa-calendar-week"></i>
                    <span>Générer Tous</span>
                </button>
            </div>
            <div class="class-grid fade-in fade-out hidden">
                <?php if (!empty($niveau->classes)): ?>
                    <?php foreach ($niveau->classes as $classe): ?>
                        <button class="class-btn" data-class="<?php echo strtolower(str_replace(' ', '', $classe->nomClasse)); ?>">
                            <i class="fas fa-calendar-alt"></i>
                            <?php echo $classe->nomClasse; ?>
                        </button>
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

<!-- Modal for timetable -->
<div class="modal" id="timetableModal" w-tid="58" style="display: none;">
  <div class="modal-content" w-tid="59">
    <span class="close-modal" w-tid="60">×</span>
    <h2 id="modalTitle" style="text-align: center; color: var(--primary-color);" w-tid="61">Emplois du Temps - Terminale</h2>
    <div id="timetableBody" w-tid="62"><h3>Emploi du Temps - TS1</h3><table><tbody><tr><th>Heure</th><th>Lundi</th><th>Mardi</th><th>Mercredi</th><th>Jeudi</th><th>Vendredi</th></tr><tr><td>8h-10h</td><td>SVT</td><td>SVT</td><td>Physique</td><td>Philosophie</td><td>Mathématiques</td></tr><tr><td>10h-12h</td><td>EPS</td><td>Français</td><td>Français</td><td>Français</td><td>Physique</td></tr><tr><td>14h-16h</td><td>Mathématiques</td><td>Histoire-Géo</td><td>SVT</td><td>SVT</td><td>EPS</td></tr><tr><td>16h-18h</td><td>Anglais</td><td>Anglais</td><td>Histoire-Géo</td><td>Physique</td><td>EPS</td></tr></tbody></table><hr><h3>Emploi du Temps - TS2</h3><table><tbody><tr><th>Heure</th><th>Lundi</th><th>Mardi</th><th>Mercredi</th><th>Jeudi</th><th>Vendredi</th></tr><tr><td>8h-10h</td><td>Philosophie</td><td>SVT</td><td>Histoire-Géo</td><td>Philosophie</td><td>Histoire-Géo</td></tr><tr><td>10h-12h</td><td>Mathématiques</td><td>EPS</td><td>Histoire-Géo</td><td>Français</td><td>Anglais</td></tr><tr><td>14h-16h</td><td>Mathématiques</td><td>EPS</td><td>Philosophie</td><td>EPS</td><td>SVT</td></tr><tr><td>16h-18h</td><td>Français</td><td>Français</td><td>Anglais</td><td>EPS</td><td>SVT</td></tr></tbody></table><hr><h3>Emploi du Temps - TS3</h3><table><tbody><tr><th>Heure</th><th>Lundi</th><th>Mardi</th><th>Mercredi</th><th>Jeudi</th><th>Vendredi</th></tr><tr><td>8h-10h</td><td>Histoire-Géo</td><td>Anglais</td><td>SVT</td><td>Mathématiques</td><td>Histoire-Géo</td></tr><tr><td>10h-12h</td><td>EPS</td><td>Anglais</td><td>SVT</td><td>Philosophie</td><td>Histoire-Géo</td></tr><tr><td>14h-16h</td><td>Mathématiques</td><td>Anglais</td><td>Philosophie</td><td>SVT</td><td>Anglais</td></tr><tr><td>16h-18h</td><td>EPS</td><td>Mathématiques</td><td>EPS</td><td>Anglais</td><td>Mathématiques</td></tr></tbody></table></div>
  </div>
</div>

<script type="text/javascript" crossorigin="anonymous" src="./recorder.js.téléchargement"></script><script w-tid="63">document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.class-btn');
  const gradeHeaders = document.querySelectorAll('.grade-header');
  const modal = document.getElementById('timetableModal');
  const closeModal = document.querySelector('.close-modal');
  const modalTitle = document.getElementById('modalTitle');
  const timetableBody = document.getElementById('timetableBody');
  const timeSlots = ['8h-10h', '10h-12h', '14h-16h', '16h-18h'];
  const subjects = ['Mathématiques', 'Physique', 'SVT', 'Français', 'Histoire-Géo', 'Anglais', 'Philosophie', 'EPS'];
  const generateAllBtns = document.querySelectorAll('.generate-all-btn');
  const gradeClassesMap = {
    'Terminale': ['TS1', 'TS2', 'TS3'],
    'Première': ['PS1', 'PS2', 'PS3'],
    'Seconde': ['2nde 1', '2nde 2', '2nde 3']
  };
  gradeHeaders.forEach(header => {
    header.addEventListener('click', function () {
      const classGrid = this.nextElementSibling;
      const icon = this.querySelector('.grade-icon');
      if (classGrid.classList.contains('hidden')) {
        classGrid.classList.remove('hidden');
        classGrid.classList.add('fade-in');
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
      } else {
        classGrid.classList.add('fade-out');
        setTimeout(() => {
          classGrid.classList.add('hidden');
          icon.classList.remove('fa-chevron-up');
          icon.classList.add('fa-chevron-down');
        }, 300);
      }
    });
  });
  function generateRandomTimetable() {
    let timetable = '<table class="timetable">';
    timetable += '<tr><th>Heure</th><th>Lundi</th><th>Mardi</th><th>Mercredi</th><th>Jeudi</th><th>Vendredi</th></tr>';
    timeSlots.forEach((time, rowIndex) => {
      timetable += '<tr>';
      timetable += `<td>${time}</td>`;
      for (let i = 0; i < 5; i++) {
        const randomSubject = subjects[Math.floor(Math.random() * subjects.length)];
        const delay = (rowIndex * 5 + i) * 50;
        timetable += `<td style="animation: fadeIn 0.5s ease forwards ${delay}ms; opacity: 0">${randomSubject}</td>`;
      }
      timetable += '</tr>';
    });
    timetable += '</table>';
    return timetable;
  }
  function generateAllTimetables(gradeClasses) {
    let timetables = '';
    gradeClasses.forEach((gradeClass, index) => {
      timetables += `<h3>Emploi du Temps - ${gradeClass}</h3>`;
      timetables += '<table>';
      timetables += '<tr><th>Heure</th><th>Lundi</th><th>Mardi</th><th>Mercredi</th><th>Jeudi</th><th>Vendredi</th></tr>';
      timeSlots.forEach(time => {
        timetables += '<tr>';
        timetables += `<td>${time}</td>`;
        for (let i = 0; i < 5; i++) {
          const randomSubject = subjects[Math.floor(Math.random() * subjects.length)];
          timetables += `<td>${randomSubject}</td>`;
        }
        timetables += '</tr>';
      });
      timetables += '</table>';
      if (index < gradeClasses.length - 1) {
        timetables += '<hr>';
      }
    });
    return timetables;
  }
  buttons.forEach(button => {
    button.addEventListener('click', function (e) {
      e.preventDefault();
      const selectedClass = this.dataset.class;
      modalTitle.textContent = `Emploi du Temps - ${selectedClass.toUpperCase()}`;
      timetableBody.innerHTML = generateRandomTimetable();
      showModal();
      const ripple = document.createElement('div');
      ripple.classList.add('ripple');
      this.appendChild(ripple);
      const rect = this.getBoundingClientRect();
      ripple.style.left = `${e.clientX - rect.left}px`;
      ripple.style.top = `${e.clientY - rect.top}px`;
      setTimeout(() => ripple.remove(), 600);
    });
    button.addEventListener('mouseenter', function () {
      const icon = this.querySelector('i');
      icon.style.transform = 'scale(1.2)';
    });
    button.addEventListener('mouseleave', function () {
      const icon = this.querySelector('i');
      icon.style.transform = 'scale(1)';
    });
  });
  generateAllBtns.forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      const ripple = document.createElement('div');
      ripple.classList.add('ripple');
      this.appendChild(ripple);
      const rect = this.getBoundingClientRect();
      ripple.style.left = `${e.clientX - rect.left}px`;
      ripple.style.top = `${e.clientY - rect.top}px`;
      setTimeout(() => ripple.remove(), 600);
      const gradeTitle = this.closest('.grade-header').querySelector('.grade-title').textContent;
      const gradeClasses = gradeClassesMap[gradeTitle];
      modalTitle.textContent = `Emplois du Temps - ${gradeTitle}`;
      timetableBody.innerHTML = generateAllTimetables(gradeClasses);
      showModal();
      this.style.transform = 'scale(0.95)';
      setTimeout(() => {
        this.style.transform = '';
      }, 200);
    });
    btn.addEventListener('mouseenter', function () {
      const icon = this.querySelector('i');
      icon.style.transform = 'rotate(15deg)';
    });
    btn.addEventListener('mouseleave', function () {
      const icon = this.querySelector('i');
      icon.style.transform = 'rotate(0deg)';
    });
  });
  const showModal = () => {
    modal.style.display = 'flex';
    requestAnimationFrame(() => {
      modal.classList.add('active');
    });
  };
  const hideModal = () => {
    modal.classList.remove('active');
    modal.addEventListener('transitionend', () => {
      if (!modal.classList.contains('active')) {
        modal.style.display = 'none';
      }
    }, {
      once: true
    });
  };
  modal.addEventListener('transitionend', e => {
    if (!modal.classList.contains('active')) {
      modal.style.display = 'none';
    }
  });
  closeModal.addEventListener('click', () => {
    hideModal();
  });
  window.addEventListener('click', e => {
    if (e.target === modal) {
      hideModal();
    }
  });
});</script>

</body></html>