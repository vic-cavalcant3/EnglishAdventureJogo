<?php 
require_once("conexao.php"); 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Irish+Grover&family=Itim&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="img/logo.png">

  <title>English Adventure</title>

  <style>
   /* ================= RESET ================= */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', cursive;
}

html, body {
  width: 100%;
  min-height: 100%;
  overflow-x: hidden;
}

/* ================= FUNDO ================= */
.fundo {
  position: fixed;
  inset: 0;
  width: 100%;
  height: 100vh;
  object-fit: cover;
  z-index: 0;
}

/* ================= TOPO ================= */
.topo {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 70px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 30px;
  background: transparent;
  z-index: 10;
}

.titulo {
  font-size: 38px;
  color: #ffffffd8;
  letter-spacing: 2px;
  text-align: center;
  margin: 0 auto;
  font-family: 'Irish Grover', cursive;
}

.sair img {
  width: 26px;
  height: 26px;
  transition: transform 0.2s;
}

.sair img:hover {
  transform: scale(1.1);
}

/* ================= QUADRO ================= */
.quadro {
  min-height: 100vh;
  padding: 110px 20px 60px;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
  z-index: 2;
}

.quadrado {
  background-color: rgba(255, 240, 210, 0.9);
  width: 100%;
  max-width: 900px;
  padding: clamp(25px, 5vw, 80px);
  border-radius: 20px;
  text-align: center;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.quadrado p {
  font-size: 22px;
  line-height: 1.5;
}

/* ================= BOTÕES ================= */
.botoes {
  display: flex;
  justify-content: center;
  margin-top: 50px;
}

.btn {
  font-size: 18px;
  font-weight: 500;
  padding: 12px 40px;
  border-radius: 25px;
  cursor: pointer;
  transition: all 0.3s ease;
  font-family: 'Poppins', sans-serif;
  text-decoration: none;
}

/* 🔥 CORREÇÃO CRÍTICA */
.btn.sim {
  position: relative; /* ❌ não absoluto */
  width: auto;        /* ❌ não % */
  min-width: 160px;
  height: auto;
  background-color: #B9794C;
  color: #fff;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
}

.btn.sim:hover {
  background-color: #b48962;
  transform: scale(1.05);
}

/* ================= RESPONSIVIDADE ================= */

/* TABLETS */
@media (max-width: 900px) {
  .titulo {
    font-size: 28px;
  }

  .quadrado p {
    font-size: 20px;
  }
}

/* CELULARES */
@media (max-width: 600px) {
  .titulo {
    font-size: 22px;
  }

  .quadrado p {
    font-size: 18px;
  }

  .btn {
    font-size: 16px;
    padding: 10px 28px;
  }
}

/* TELAS MUITO PEQUENAS */
@media (max-width: 420px) {
  .quadrado p {
    font-size: 16px;
  }
}

  </style>
</head>

<body>
  <img class="fundo" src="img/fundo2.png" alt="">
  

  <header class="topo">
    <a href="#" class="sair">
      <img src="img/voltar.png" alt="Sair">
    </a>

    <h1 class="titulo">Learning</h1>


  </header>

  <section class="quadro">
    <div class="quadrado">
      <p>Que bom que você já conhece! Vamos fazer então um pequeno desafio para testar o quanto você sabe sobre o To be</p>
      <div class="botoes">
  <a href="fase3.php " class="btn sim">Vamos lá!</a>
</div>
    </div>
  </section>
</body>
</html>
