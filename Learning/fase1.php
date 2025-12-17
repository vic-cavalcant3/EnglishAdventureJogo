<?php 
require_once("conexao.php"); 
session_start();


// Buscar dados do usuário no banco de dados
$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT nome FROM usuarios WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Se não encontrar o usuário, redireciona para login

$nome_usuario = $usuario['nome'];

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

  <style>/* ================= RESET ================= */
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
  padding: 100px 20px 60px; /* espaço pro topo */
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

/* ================= LINK ================= */
a {
  display: inline-block;
  margin-top: 30px;
  font-size: 18px;
  color: #865f3b;
  text-decoration: none;
  transition: 0.2s;
}

a:hover {
  color: #b48962;
  transform: scale(0.95);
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
    bottom: 80px;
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

  a {
    font-size: 17px;
  }

  .boneca {
    width: 110px;
    bottom: 60px;
  }
}

/* TELAS MUITO PEQUENAS */
@media (max-width: 420px) {
  .quadrado p {
    font-size: 16px;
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
    
    <a href="../mapa/fases.php" class="sair">
      <img src="img/voltar.png" alt="Sair">
    </a>

    <h1 class="titulo">Learning</h1>

     
  </header>

  <section class="quadro">
    <div class="quadrado">
      <p>Olá <?php echo htmlspecialchars($nome_usuario); ?>, que bom que você está aqui para nos ajudar! 
        Loki realmente fez uma bagunça por aqui e precisamos tentar entender
        os 5 cristais do Ser, ou melhor, do To be.</p>
      <a href="fase2.php" class="link-transicao">Próximo</a>
    </div>
  </section>

</body>
</html>