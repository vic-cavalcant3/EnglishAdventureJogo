<?php 
require_once("conexao.php"); 
// ⭐ VERIFICAR SE PODE JOGAR (retorna true/false)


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
  align-items: center;
  justify-content: space-between;
  padding: 0 30px;
  background: transparent;
  color: white;
  font-family: 'Irish Grover', cursive;
  z-index: 10;
}

.titulo {
  font-size: 38px;
  color: #ffffffd8;
  letter-spacing: 2px;
  text-align: center;
  margin: 0 auto;
}

.sair img {
  width: 26px;
  height: 26px;
  transition: 0.2s;
}

.sair img:hover {
  transform: scale(1.1);
}

/* ================= QUADRO CENTRAL ================= */
.quadro {
  min-height: 100vh;
  padding: 110px 20px 60px; /* espaço pro topo */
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
  gap: 20px;
  margin-top: 40px;
  flex-wrap: wrap;
}

.btn {
  font-size: 18px;
  font-weight: 500;
  padding: 12px 35px;
  border: none;
  border-radius: 25px;
  cursor: pointer;
  transition: all 0.3s ease;
  font-family: 'Poppins', sans-serif;
  text-decoration: none;
}

.btn.sim {
  background-color: #B9794C;
  color: #fff;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
}

.btn.sim:hover {
  background-color: #b48962;
  transform: scale(1.05);
}

.btn.nao {
  background-color: transparent;
  color: #865f3b;
  border: 2px solid #b48962;
}

.btn.nao:hover {
  background-color: #b48962;
  color: #fff;
  transform: scale(1.05);
}

/* ================= BONECA ================= */
.boneca {
  position: absolute;
  bottom: 90px;
  left: 50%;
  transform: translateX(-50%);
  width: 180px;
  z-index: 3;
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

  .boneca {
    width: 140px;
    bottom: 70px;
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
    padding: 10px 25px;
  }

  .boneca {
    width: 110px;
    bottom: 50px;
  }
}

/* TELAS MUITO PEQUENAS */
@media (max-width: 420px) {
  .quadrado p {
    font-size: 16px;
  }

  .botoes {
    gap: 15px;
  }

  .boneca {
    display: none;
  }
}


  </style>
</head>

<body>


  <img class="fundo" src="img/fundo2.png" alt="">
  
  <header class="topo">
    <a href="fase1.php" class="sair">
      <img src="img/voltar.png" alt="Sair">
    </a>

    <h1 class="titulo">Learning</h1>

  </header>

  <section class="quadro">
    <div class="quadrado">
      <p>Mas primeiro, você já conhece os <br>  segredos por trás do verbo To be?</p>
      <div class="botoes">
  <a href="conheço.php " class="btn sim">Sim, conheço</a>
<a href="pag1.html" class="btn nao">Não faço ideia</a>
</div>
    </div>
  </section>
</body>
</html>
