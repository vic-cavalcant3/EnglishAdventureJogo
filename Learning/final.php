<?php 
require_once("../mapa/config.php"); 
verificarLogin();

// DEBUG: Verificar sessão completa
error_log("=== DEBUG SESSÃO COMPLETA ===");
error_log("SESSION: " . print_r($_SESSION, true));
error_log("usuario_id: " . ($_SESSION['usuario_id'] ?? 'NULL'));
error_log("id: " . ($_SESSION['id'] ?? 'NULL'));

// Obter informações do usuário
$usuario_id = $_SESSION['usuario_id'] ?? $_SESSION['id'] ?? null;

if (!$usuario_id) {
    error_log("❌ ERRO: Sessão não encontrada! Redirecionando para login...");
    die("Erro: Você precisa fazer login primeiro! <a href='../auth/login.php'>Clique aqui para fazer login</a>");
}

// Buscar nome do usuário do banco
$stmt = $pdo->prepare("SELECT nome FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    error_log("❌ ERRO: Usuário ID $usuario_id não encontrado no banco!");
    die("Erro: Usuário não encontrado no banco de dados. ID procurado: $usuario_id");
}

$nomeAluno = $usuario['nome'];

// ⭐ SOLUÇÃO 1: Verificar se existe na tabela `jogo` primeiro
$stmt = $pdo->prepare("SELECT estrelas FROM jogo WHERE nome = ?");
$stmt->execute([$nomeAluno]);
$jogo_data = $stmt->fetch();

if ($jogo_data) {
    // Se existe na tabela jogo, usar as estrelas de lá
    $total_acertos = intval($jogo_data['estrelas']);
    error_log("✅ Estrelas encontradas na tabela JOGO: $total_acertos");
} else {
    // ⭐ SOLUÇÃO 2: Buscar na tabela `estrelas`
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total_acertos
        FROM estrelas 
        WHERE nomeAluno = ? 
        AND atividade LIKE 'fase1_%'
        AND acertou = 1
    ");
    $stmt->execute([$nomeAluno]);
    $resultado = $stmt->fetch();
    $total_acertos = intval($resultado['total_acertos'] ?? 0);
    
    error_log("✅ Estrelas encontradas na tabela ESTRELAS: $total_acertos");
    
    // ⭐ CRIAR REGISTRO NA TABELA JOGO SE NÃO EXISTIR
    if ($total_acertos > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO jogo (nome, xp, estrelas, pagina_atual, fase_atual, xp_jogo3)
            VALUES (?, 0, ?, 1, 1, 0)
            ON DUPLICATE KEY UPDATE estrelas = ?
        ");
        $stmt->execute([$nomeAluno, $total_acertos, $total_acertos]);
        error_log("✅ Registro criado/atualizado na tabela JOGO");
    }
}

// DEBUG
error_log("=== DEBUG RESULTADO.PHP ===");
error_log("Usuário: $nomeAluno (ID: $usuario_id)");
error_log("Total de acertos: $total_acertos");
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
   * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

html, body {
  width: 100%;
  height: 100%;
  overflow: hidden;
}

.fundo {
  width: 100%;
  height: 100vh;
  object-fit: cover;
  position: absolute;
  top: 0;
  left: 0;
  z-index: 0;
}

.quadro {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1;
  padding: 20px;
}

.quadrado {
  background-color: rgba(255, 240, 210, 0.95);
  width: 100%;
  max-width: 600px;
  padding: clamp(30px, 5vw, 80px);
  border-radius: 25px;
  text-align: center;
  font-size: clamp(18px, 2vw, 25px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}

.quadrado p {
  margin-top: 20px;
}

.topo {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 20px;
  background: transparent;
  color: white;
  z-index: 5;
}

.sair img {
  width: 25px;
  height: 25px;
  transition: transform 0.2s;
}

.sair img:hover {
  transform: scale(1.1);
}

.titulo {
  font-size: clamp(28px, 4vw, 38px);
  color: #ffffffd8;
  text-align: center;
  letter-spacing: 2px;
  font-family: 'Irish Grover', cursive;
}

.botoes {
  display: flex;
  justify-content: center;
  margin-top: 30px;
  flex-wrap: wrap;
  gap: 15px;
}

.btn.sim {
  background-color: #B9794C;
  color: #fff;
  box-shadow: 0 4px 6px rgba(0,0,0,0.2);
  text-decoration: none;
  font-size: clamp(12px, 2vw, 16px);
  font-weight: 500;
  padding: 12px 40px;
  border: none;
  border-radius: 25px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn.sim:hover {
  background-color: #b48962;
  transform: scale(1.05);
}

.estrelas {
  display: flex;
  justify-content: center;
  margin-bottom: 20px;
  gap: 15px;
  flex-wrap: wrap;
}

.estrela {
  font-size: clamp(40px, 10vw, 60px);
  color: #ccc;
  transition: color 0.3s ease, transform 0.3s ease;
  filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.2));
}

.estrela.ativa {
  color: #FFD700;
  transform: scale(1.1);
  animation: brilho 1s ease-in-out infinite;
}

@keyframes brilho {
  0%,100% { filter: drop-shadow(0 0 5px #FFD700); }
  50% { filter: drop-shadow(0 0 20px #FFD700); }
}

/* MOBILE */
@media(max-width: 480px){
  .quadrado {
    padding: 20px;
  }
  .titulo {
    font-size: 28px;
  }
  .estrela {
    font-size: 40px;
  }
  .btn.sim {
    width: 100%;
    padding: 12px 0;
  }
}

  </style>
</head>

<body>
  <img class="fundo" src="img/fundo2.png" alt="Fundo Viking">

  <header class="topo">
    <a href="../mapa/fases.php" class="sair">
      <img src="img/voltar.png" alt="Sair">
    </a>

    <h1 class="titulo">Learning</h1>
  </header>

  <section class="quadro">
    <div class="quadrado">
      <div class="estrelas">
        <?php
        // Loop de 1 a 3 para mostrar as estrelas
        for ($i = 1; $i <= 3; $i++) {
          $classe = ($i <= $total_acertos) ? "estrela ativa" : "estrela";
          echo "<span class='$classe'>★</span>";
        }
        ?>
      </div>

      <p>
        <?php
        if ($total_acertos === 0) {
          echo "Ops, você acabou errando as questões, vamos revisar para te deixar mais forte!";
        } elseif ($total_acertos === 1) {
          echo "Ops, você acabou errando duas, vamos dar uma revisada apenas para te deixar mais forte!";
        } elseif ($total_acertos === 2) {
          echo "Muito bem! Você errou uma questão, você quer dar uma pequena revisada?";
        } else {
          echo "Muito bem! Você acertou todas as questões! Vamos avançar para o próximo nível e começar a verdadeira luta.";
        }
        ?>
      </p>

      <div class="botoes">
        <a href="../mapa/fases.php" class="btn sim">Vamos Lá</a>
      </div>
    </div>
  </section>
</body>
</html>