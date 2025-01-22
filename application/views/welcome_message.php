<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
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
  overflow: hidden;
}

.container {
  position: relative;
  background: rgba(255, 255, 255, 0.92);
  padding: 4.5rem;
  border-radius: 30px;
  box-shadow: 0 25px 50px -12px rgba(30, 61, 89, 0.25);
  text-align: center;
  max-width: 90%;
  width: 680px;
  backdrop-filter: blur(8px);
  border: 1px solid rgba(255, 255, 255, 0.1);
}

h1 {
  font-family: 'Playfair Display', serif;
  color: var(--text-dark);
  font-size: 3.8em;
  margin-bottom: 2.5rem;
  font-weight: 700;
  position: relative;
  line-height: 1.2;
  text-shadow: 2px 2px 3px rgba(0,0,0,0.05);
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

.generate-btn {
  font-family: 'Montserrat', sans-serif;
  background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
  color: white;
  border: none;
  padding: 1.8rem 3.5rem;
  font-size: 1.5rem;
  border-radius: 50px;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  letter-spacing: 0.5px;
  font-weight: 600;
  box-shadow: 0 15px 35px rgba(34, 124, 157, 0.2);
  position: relative;
  overflow: hidden;
}

.generate-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(120deg, transparent, rgba(255,255,255,0.3), transparent);
  transition: 0.5s;
}

.generate-btn:hover::before {
  left: 100%;
}

.generate-btn i {
  margin-right: 12px;
  transition: transform 0.4s ease;
}

.generate-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 20px 40px rgba(34, 124, 157, 0.3);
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
  animation-delay: -2s;
}

.circle-2 {
  width: 300px;
  height: 300px;
  background: var(--secondary-color);
  bottom: -10%;
  left: -5%;
  animation-delay: -7s;
}

.circle-3 {
  width: 200px;
  height: 200px;
  background: var(--primary-color);
  top: 40%;
  right: 20%;
  animation-delay: -4s;
}

@keyframes floatCircle {
  0%, 100% { transform: translate(0, 0) rotate(0deg); }
  25% { transform: translate(15px, -15px) rotate(5deg); }
  50% { transform: translate(0, -30px) rotate(0deg); }
  75% { transform: translate(-15px, -15px) rotate(-5deg); }
}

@media (max-width: 768px) {
  .container {
    padding: 2.5rem;
    margin: 1rem;
  }
  
  h1 {
    font-size: 2.8em;
  }
  
  .generate-btn {
    padding: 1.4rem 2.8rem;
    font-size: 1.3rem;
  }
}
</style>
</head>
<body>

<div class="background-decorator">
  <div class="circle circle-1"></div>
  <div class="circle circle-2"></div>
  <div class="circle circle-3"></div>
</div>

<div class="container">
  <h1>Gestion des Emplois du Temps</h1>
  <p>Cliquez sur le bouton ci-dessous pour commencer la génération de l'emploi du temps.</p>
  
  <button id="generateBtn" class="generate-btn">
    <i class="fas fa-calendar-alt"></i>
    Générer Emploi du Temps
  </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const btn = document.getElementById('generateBtn');
  
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    
    this.style.transform = 'scale(0.95)';
    setTimeout(() => {
      this.style.transform = '';
      window.location.href = 'C_generation/generer_by_niveau';
    }, 200);
  });

  btn.addEventListener('mouseenter', function() {
    const icon = this.querySelector('i');
    icon.style.transform = 'rotate(180deg)';
  });

  btn.addEventListener('mouseleave', function() {
    const icon = this.querySelector('i');
    icon.style.transform = 'rotate(0deg)';
  });
});
</script>
</body></html>