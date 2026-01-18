<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bienvenido a la Tienda</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap" rel="stylesheet">
  <style>
    html, body {
      height: 100vh;
      width: 100vw;
      margin: 0;
      padding: 0;
    }
    
    body {
      font-family: 'Montserrat', sans-serif;
      background: #FFF;
      position: relative;
      overflow: hidden;
      font-size: 100%;
      text-align: center;
    }
    
    .criterion {
      font-size: 1.6rem;
      position: absolute;
      top: 50%;
      left: 50%;
      height: 0;
      width: 0;
      transform: translate(-20px, -20px);
    }
    
    /* Background styles */
    .background {
      position: absolute;
      top: 0;
      height: 100vh;
      width: 0;
      animation: background-animation 2s ease-in-out 4s 1 normal forwards;
    }
    
    .background0 { left: 0%; background-color: hsl(0, 80%, 60%); }
    .background1 { left: 12.5%; background-color: hsl(45, 80%, 60%); }
    .background2 { left: 25%; background-color: hsl(90, 80%, 60%); }
    .background3 { left: 37.5%; background-color: hsl(135, 80%, 60%); }
    .background4 { left: 50%; background-color: hsl(180, 80%, 60%); }
    .background5 { left: 62.5%; background-color: hsl(225, 80%, 60%); }
    .background6 { left: 75%; background-color: hsl(270, 80%, 60%); }
    .background7 { left: 87.5%; background-color: hsl(315, 80%, 60%); }
    .background8 { left: 100%; background-color: hsl(360, 80%, 60%); }
    .background9 { left: 112.5%; background-color: hsl(45, 80%, 60%); }
    .background10 { left: 125%; background-color: hsl(90, 80%, 60%); }
    
    @keyframes background-animation {
      0% { width: 0; }
      50% { width: 12.5%; opacity: 1; }
      100% { opacity: 0; width: 25%; }
    }
    
    /* Text styles */
    .text {
      position: absolute;
      width: 40px;
      line-height: 40px;
      opacity: 0;
      overflow: hidden;
    }
    
    .text::after {
      z-index: -1;
      content: '';
      display: inline-block;
      position: absolute;
      top: 0;
      left: 0;
      width: 0;
      height: 40px;
    }
    
    .text0 {
      left: -220px;
      top: 0;
      animation: 
        text-animation0 1s ease-in-out 1s 1 normal forwards,
        text2-animation0 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text0::after {
      animation: text-after-animation0 2s ease-in-out 3s 1 normal forwards;
    }
    
    .text1 {
      left: -180px;
      top: 0;
      animation: 
        text-animation1 1s ease-in-out 1.2s 1 normal forwards,
        text2-animation1 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text1::after {
      animation: text-after-animation1 2s ease-in-out 3s 1 normal forwards;
    }
    
    .text2 {
      left: -140px;
      top: 0;
      animation: 
        text-animation2 1s ease-in-out 1.4s 1 normal forwards,
        text2-animation2 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text2::after {
      animation: text-after-animation2 2s ease-in-out 3s 1 normal forwards;
    }
    
    .text3 {
      left: -100px;
      top: 0;
      animation: 
        text-animation3 1s ease-in-out 1.6s 1 normal forwards,
        text2-animation3 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text3::after {
      animation: text-after-animation3 2s ease-in-out 3s 1 normal forwards;
    }
    
    .text4 {
      left: -60px;
      top: 0;
      animation: 
        text-animation4 1s ease-in-out 1.8s 1 normal forwards,
        text2-animation4 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text4::after {
      animation: text-after-animation4 2s ease-in-out 3s 1 normal forwards;
    }
    
    .text5 {
      left: -20px;
      top: 0;
      animation: 
        text-animation5 1s ease-in-out 2s 1 normal forwards,
        text2-animation5 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text5::after {
      animation: text-after-animation5 2s ease-in-out 3s 1 normal forwards;
    }
    
    .text6 {
      left: 20px;
      top: 0;
      animation: 
        text-animation6 1s ease-in-out 2.2s 1 normal forwards,
        text2-animation6 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text6::after {
      animation: text-after-animation6 2s ease-in-out 3s 1 normal forwards;
    }
    
    .text7 {
      left: 60px;
      top: 0;
      animation: 
        text-animation7 1s ease-in-out 2.4s 1 normal forwards,
        text2-animation7 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text7::after {
      animation: text-after-animation7 2s ease-in-out 3s 1 normal forwards;
    }
    
    .text8 {
      left: 100px;
      top: 0;
      animation: 
        text-animation8 1s ease-in-out 2.6s 1 normal forwards,
        text2-animation8 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text8::after {
      animation: text-after-animation8 2s ease-in-out 3s 1 normal forwards;
    }
    
    .text9 {
      left: 140px;
      top: 0;
      animation: 
        text-animation9 1s ease-in-out 2.8s 1 normal forwards,
        text2-animation9 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text9::after {
      animation: text-after-animation9 2s ease-in-out 3s 1 normal forwards;
    }
    
    .text10 {
      left: 180px;
      top: 0;
      animation: 
        text-animation10 1s ease-in-out 3s 1 normal forwards,
        text2-animation10 2s ease-in-out 5s 1 normal forwards;
    }
    
    .text10::after {
      animation: text-after-animation10 2s ease-in-out 3s 1 normal forwards;
    }
    
    /* Text animations */
    @keyframes text-animation0 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    @keyframes text-animation1 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    @keyframes text-animation2 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    @keyframes text-animation3 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    @keyframes text-animation4 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    @keyframes text-animation5 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    @keyframes text-animation6 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    @keyframes text-animation7 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    @keyframes text-animation8 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    @keyframes text-animation9 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    @keyframes text-animation10 {
      0% { transform: scale(0, 0); opacity: 0; }
      50% { transform: scale(3, 3); }
      100% { transform: scale(1, 1); opacity: 1; }
    }
    
    /* Text after animations */
    @keyframes text-after-animation0 {
      0% { width: 0px; background-color: hsl(0, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    @keyframes text-after-animation1 {
      0% { width: 0px; background-color: hsl(36, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    @keyframes text-after-animation2 {
      0% { width: 0px; background-color: hsl(72, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    @keyframes text-after-animation3 {
      0% { width: 0px; background-color: hsl(108, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    @keyframes text-after-animation4 {
      0% { width: 0px; background-color: hsl(144, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    @keyframes text-after-animation5 {
      0% { width: 0px; background-color: hsl(180, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    @keyframes text-after-animation6 {
      0% { width: 0px; background-color: hsl(216, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    @keyframes text-after-animation7 {
      0% { width: 0px; background-color: hsl(252, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    @keyframes text-after-animation8 {
      0% { width: 0px; background-color: hsl(288, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    @keyframes text-after-animation9 {
      0% { width: 0px; background-color: hsl(324, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    @keyframes text-after-animation10 {
      0% { width: 0px; background-color: hsl(360, 80%, 60%); opacity: 1; }
      50% { width: 40px; opacity: 1; }
      100% { left: 40px; opacity: 0; }
    }
    
    /* Text2 animations */
    @keyframes text2-animation0 {
      0% { left: -220px; opacity: 1; }
      50% { left: -180px; opacity: 0; }
      100% { left: -180px; opacity: 0; }
    }
    
    @keyframes text2-animation1 {
      0% { left: -180px; opacity: 1; }
      50% { left: -140px; opacity: 0; }
      100% { left: -140px; opacity: 0; }
    }
    
    @keyframes text2-animation2 {
      0% { left: -140px; opacity: 1; }
      50% { left: -100px; opacity: 0; }
      100% { left: -100px; opacity: 0; }
    }
    
    @keyframes text2-animation3 {
      0% { left: -100px; opacity: 1; }
      50% { left: -60px; opacity: 0; }
      100% { left: -60px; opacity: 0; }
    }
    
    @keyframes text2-animation4 {
      0% { left: -60px; opacity: 1; }
      50% { left: -20px; opacity: 0; }
      100% { left: -20px; opacity: 0; }
    }
    
    @keyframes text2-animation5 {
      0% { left: -20px; opacity: 1; }
      50% { left: 20px; opacity: 0; }
      100% { left: 20px; opacity: 0; }
    }
    
    @keyframes text2-animation6 {
      0% { left: 20px; opacity: 1; }
      50% { left: 60px; opacity: 0; }
      100% { left: 60px; opacity: 0; }
    }
    
    @keyframes text2-animation7 {
      0% { left: 60px; opacity: 1; }
      50% { left: 100px; opacity: 0; }
      100% { left: 100px; opacity: 0; }
    }
    
    @keyframes text2-animation8 {
      0% { left: 100px; opacity: 1; }
      50% { left: 140px; opacity: 0; }
      100% { left: 140px; opacity: 0; }
    }
    
    @keyframes text2-animation9 {
      0% { left: 140px; opacity: 1; }
      50% { left: 180px; opacity: 0; }
      100% { left: 180px; opacity: 0; }
    }
    
    @keyframes text2-animation10 {
      0% { left: 180px; opacity: 1; top: 0; transform: scale(1, 1); }
      50% { left: 220px; opacity: 1; transform: scale(1, 1); }
      65% { top: 0; transform: scale(1, 1); }
      70% { transform: scale(3, 3) rotate(90deg); top: -30px; }
      75% { left: 220px; top: 0; opacity: 1; transform: scale(2, 2) rotate(90deg); }
      85% { left: 220px; }
      100% { left: 1000px; opacity: 0; transform: scale(2, 2) rotate(90deg); }
    }
    
    /* Frame styles */
    .frame {
      position: absolute;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      opacity: 0;
    }
    
    .frame0 {
      left: -220px;
      top: 0;
      animation: frame-animation0 1s ease-in-out 0s 1 normal forwards;
      background-color: hsl(0, 80%, 60%);
    }
    
    .frame1 {
      left: -180px;
      top: 0;
      animation: frame-animation1 1s ease-in-out 0.2s 1 normal forwards;
      background-color: hsl(36, 80%, 60%);
    }
    
    .frame2 {
      left: -140px;
      top: 0;
      animation: frame-animation2 1s ease-in-out 0.4s 1 normal forwards;
      background-color: hsl(72, 80%, 60%);
    }
    
    .frame3 {
      left: -100px;
      top: 0;
      animation: frame-animation3 1s ease-in-out 0.6s 1 normal forwards;
      background-color: hsl(108, 80%, 60%);
    }
    
    .frame4 {
      left: -60px;
      top: 0;
      animation: frame-animation4 1s ease-in-out 0.8s 1 normal forwards;
      background-color: hsl(144, 80%, 60%);
    }
    
    .frame5 {
      left: -20px;
      top: 0;
      animation: frame-animation5 1s ease-in-out 1s 1 normal forwards;
      background-color: hsl(180, 80%, 60%);
    }
    
    .frame6 {
      left: 20px;
      top: 0;
      animation: frame-animation6 1s ease-in-out 1.2s 1 normal forwards;
      background-color: hsl(216, 80%, 60%);
    }
    
    .frame7 {
      left: 60px;
      top: 0;
      animation: frame-animation7 1s ease-in-out 1.4s 1 normal forwards;
      background-color: hsl(252, 80%, 60%);
    }
    
    .frame8 {
      left: 100px;
      top: 0;
      animation: frame-animation8 1s ease-in-out 1.6s 1 normal forwards;
      background-color: hsl(288, 80%, 60%);
    }
    
    .frame9 {
      left: 140px;
      top: 0;
      animation: frame-animation9 1s ease-in-out 1.8s 1 normal forwards;
      background-color: hsl(324, 80%, 60%);
    }
    
    .frame10 {
      left: 180px;
      top: 0;
      animation: frame-animation10 1s ease-in-out 2s 1 normal forwards;
      background-color: hsl(360, 80%, 60%);
    }
    
    @keyframes frame-animation0 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    @keyframes frame-animation1 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    @keyframes frame-animation2 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    @keyframes frame-animation3 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    @keyframes frame-animation4 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    @keyframes frame-animation5 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    @keyframes frame-animation6 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    @keyframes frame-animation7 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    @keyframes frame-animation8 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    @keyframes frame-animation9 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    @keyframes frame-animation10 {
      0% { transform: translateY(-1000px); opacity: 1; }
      50% { opacity: 0.8; }
      100% { transform: translateY(0); opacity: 0; }
    }
    
    /* Particle styles (simplified) */
    .particle {
      position: absolute;
      width: 40px;
      height: 40px;
      border-radius: 50%;
    }
    
    .particle00 {
      left: -220px;
      opacity: 0;
      background-color: hsl(0, 80%, 60%);
      animation: particle-animation00 1s ease-in-out 1s 1 normal forwards;
    }
    
    @keyframes particle-animation00 {
      0% { left: -220px; top: 0; opacity: 0; transform: scale(1, 1); }
      100% { left: -220px; top: 0; opacity: 1; transform: scale(0, 0); }
    }
    
    /* More particle styles would follow here... */
  </style>
</head>
<body>
  <!-- Background elements -->
  <div class="background background0"></div>
  <div class="background background1"></div>
  <div class="background background2"></div>
  <div class="background background3"></div>
  <div class="background background4"></div>
  <div class="background background5"></div>
  <div class="background background6"></div>
  <div class="background background7"></div>
  <div class="background background8"></div>
  <div class="background background9"></div>
  <div class="background background10"></div>
  
  <!-- Animation container -->
  <div class="criterion">
    <!-- Text elements - Bienvenido:) -->
    <div class="text text0">B</div>
    <div class="text text1">i</div>
    <div class="text text2">e</div>
    <div class="text text3">n</div>
    <div class="text text4">v</div>
    <div class="text text5">e</div>
    <div class="text text6">n</div>
    <div class="text text7">i</div>
    <div class="text text8">d</div>
    <div class="text text9">o</div>
    <div class="text text10">:)</div>
    
    <!-- Frame elements -->
    <div class="frame frame0"></div>
    <div class="frame frame1"></div>
    <div class="frame frame2"></div>
    <div class="frame frame3"></div>
    <div class="frame frame4"></div>
    <div class="frame frame5"></div>
    <div class="frame frame6"></div>
    <div class="frame frame7"></div>
    <div class="frame frame8"></div>
    <div class="frame frame9"></div>
    <div class="frame frame10"></div>
    
    <!-- Particle elements (simplified) -->
    <div class="particle particle00"></div>
    <!-- More particles would be added here... -->
  </div>
  
  <script>
    // Esperar a que la animación termine y redireccionar a la página de la tienda
    // La duración total de la animación es de aproximadamente 7 segundos
    setTimeout(function() {
      // Reemplaza 'tienda.html' con la URL real de tu página de tienda
      window.location.href = '/tienda';
    }, 7000); // 7000 milisegundos = 7 segundos
  </script>
</body>
</html>