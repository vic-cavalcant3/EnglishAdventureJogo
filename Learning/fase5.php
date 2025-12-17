<?php 
require_once("conexao.php"); 
require_once("../mapa/config.php");

// ⭐ INICIAR SESSÃO COM VERIFICAÇÃO
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ⭐ VERIFICAR LOGIN (usa função do config.php)
verificarLogin();

// ⭐ OBTER USUÁRIO ID (compatibilidade)
$usuario_id = $_SESSION['usuario_id'] ?? $_SESSION['id'] ?? null;

if (!$usuario_id) {
    error_log("❌ ERRO CRÍTICO: Usuário não está logado! Redirecionando...");
    header('Location: ../auth/login.php');
    exit;
}

// ⭐ BUSCAR DADOS DO USUÁRIO COM FALLBACK
$nomeAluno = 'Desconhecido';

$stmt = $pdo->prepare("SELECT nome, email FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch();

if ($usuario) {
    $nomeAluno = $usuario['nome'];
} else {
    // Tentar recuperar da sessão
    $nomeAluno = $_SESSION['nome'] ?? $_SESSION['usuario_nome'] ?? 'Desconhecido';
    error_log("⚠️ Usuário ID $usuario_id não encontrado no banco. Usando nome da sessão: $nomeAluno");
}

// ⭐ VERIFICAR CRISTAL DE REPLAY
$tem_cristal = verificarCristal($pdo, $usuario_id);

// ⭐ VERIFICAR SE É PRIMEIRA VEZ COMPLETANDO O JOGO 1
$jogo1_completo = false;
try {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total_fases 
        FROM fases_jogadas 
        WHERE usuario_id = ? AND jogo = 1
    ");
    $stmt->execute([$usuario_id]);
    $result = $stmt->fetch();
    
    // Se já jogou todas as 5 fases do Jogo 1
    if (($result['total_fases'] ?? 0) >= 5) {
        $jogo1_completo = true;
    }
} catch (Exception $e) {
    error_log("❌ Erro ao verificar progresso do Jogo 1: " . $e->getMessage());
}

// ⭐ REGISTRAR QUE ESTÁ JOGANDO ESTA FASE (mesmo se não puder, para tracking)
registrarFaseJogada($pdo, $usuario_id, 1, 5);

// ⭐ LOG PARA DEBUG
error_log("🔍 fase5.php - Usuario ID: $usuario_id, Nome: $nomeAluno, Pode jogar: " . ($pode_jogar ? 'Sim' : 'Não') . ", Jogo 1 Completo: " . ($jogo1_completo ? 'Sim' : 'Não'));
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
  font-family: 'Poppins', sans-serif;
}

/* ================= BASE ================= */
html, body {
  width: 100%;
  min-height: 100%;
  overflow-x: hidden;
}

/* ================= FUNDO ================= */
.fundo {
  position: fixed;
  top: 0;
  left: 0;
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
  padding: 0 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  z-index: 10;
  font-family: 'Irish Grover', cursive;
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
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  font-size: clamp(22px, 4vw, 38px);
  color: #ffffffd8;
  letter-spacing: 2px;
  font-family: 'Irish Grover', cursive;
}

/* ================= QUADRO ================= */

.quadro {
  min-height: 100vh;
  display: flex;
  justify-content: center; /* centraliza horizontalmente */
  align-items: center;     /* centraliza verticalmente */
  padding: 20px;           /* apenas padding lateral */
  position: relative;
  z-index: 2;
}
/* ================= CARD ================= */
.quadrado {
  width: 100%;
  max-width: 750px;
  background-color: rgba(255, 240, 210, 0.95);
  padding: clamp(20px, 5vw, 80px);
  border-radius: 25px;
  text-align: center;
  box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}

/* ================= TEXTOS ================= */
.quadrado h2 {
  font-size: 18px;
  font-weight: 400;
  color: #865f3b;
  margin-bottom: 20px;
}

.frase {
  font-size: clamp(18px, 4vw, 28px);
  font-weight: 500;
  margin-bottom: 35px;
  color: #333;
}

/* ================= BOTÕES ================= */
.botoes-verificacao {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
  margin-top: 30px;
}

.btn-verde,
.btn-vermelho,
.btn-opcao {
  background-color: transparent;
  color: #865f3b;
  border: 2px solid #865f3b;
  padding: 12px 30px;
  border-radius: 30px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.25s ease;
}

.btn-verde:hover,
.btn-vermelho:hover,
.btn-opcao:hover {
  background-color: #dab38f;
  transform: scale(1.05);
}

/* ================= MENSAGEM ================= */
.mensagem {
  margin-top: 30px;
  font-size: 18px;
  font-weight: 600;
}

/* ================= BOTÃO PRÓXIMO ================= */
.btn.sim {
  display: inline-block;
  margin-top: 30px;
  padding: 12px 50px;
  background-color: #B9794C;
  color: #fff;
  border-radius: 25px;
  text-decoration: none;
  font-size: 13px;
  font-weight: 500;
  transition: all 0.3s ease;
}

.btn.sim:hover {
  background-color: #b48962;
  transform: scale(1.05);
}

/* ================= PERFIL (se existir) ================= */
.perfil {
  display: flex;
  align-items: center;
  gap: 10px;
  background: #865f3b;
  padding: 6px 14px;
  border-radius: 30px;
}

.perfil img {
  width: 32px;
  height: 32px;
  border-radius: 50%;
}

.perfil span {
  color: #fff;
  font-size: 13px;
  font-weight: 500;
}

/* ================= MOBILE EXTRA ================= */
@media (max-width: 480px) {
  .botoes-verificacao {
    flex-direction: column;
  }
 .quadrado {
    padding: 20px; /* deixa mais compacto */
      justify-content: center; /* centraliza horizontalmente */
  align-items: center;   
  margin-bottom:230px;
  }
  .btn-verde,
  .btn-vermelho,
  .btn-opcao {
    width: 100%;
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
      <h2>Marque a opção correta</h2>
      <p class="frase">O dragão é forte</p>
      <div class="botoes-verificacao">
        <button class="btn-opcao" data-resposta="correta">A) the dragon is strong</button>
        <button class="btn-opcao" data-resposta="errada">B) the dragon isn't strong</button>
      </div>
      <p class="mensagem"></p>
      <a href="final.php" class="btn sim">Próximo</a>
    </div>
  </section>

  <!-- Áudios de feedback -->
  <audio id="somAcerto" src="sounds/acerto.mp4" preload="auto"></audio>
  <audio id="somErro" src="sounds/erro.mp4" preload="auto"></audio>

  <script>
    // ✅ Passar o nome do usuário do PHP para o JavaScript
    const nomeAluno = "<?php echo $nomeAluno; ?>";
    
    const botoes = document.querySelectorAll('.btn-opcao');
    const msg = document.querySelector('.mensagem');

    // Sons
    const somAcerto = document.getElementById("somAcerto");
    const somErro = document.getElementById("somErro");

    let respondido = false;

    function verificar(respostaClicada) {
      if (respondido) return;
      respondido = true;

      botoes.forEach(btn => {
        btn.style.pointerEvents = 'none';
        btn.style.transition = 'all 0.3s ease';
      });

      let acertou = 0;

      if (respostaClicada.dataset.resposta === 'correta') {
        respostaClicada.style.backgroundColor = '#4CAF50';
        respostaClicada.style.color = '#fff';
        respostaClicada.style.border = 'none';
        respostaClicada.style.transform = 'scale(1.08) translateY(-3px)';
        respostaClicada.style.boxShadow = '0 4px 10px rgba(0,0,0,0.2)';
        msg.textContent = 'Muito bem! Você acertou!';
        msg.style.color = '#1b5e20';
        somAcerto.play(); // ⭐ Toca som de acerto

        botoes.forEach(btn => {
          if (btn !== respostaClicada) {
            btn.style.opacity = '0.4';
            btn.style.transform = 'scale(0.95) translateY(3px)';
            btn.style.boxShadow = 'inset 0 2px 6px rgba(0,0,0,0.2)';
          }
        });

        let acertos = parseInt(localStorage.getItem("acertos")) || 0;
        localStorage.setItem("acertos", acertos + 1);
        acertou = 1;

      } else {
        respostaClicada.style.backgroundColor = '#E53935';
        respostaClicada.style.color = '#fff';
        respostaClicada.style.border = 'none';
        respostaClicada.style.opacity = '0.5';
        respostaClicada.style.transform = 'scale(0.95) translateY(3px)';
        msg.textContent = 'Não foi dessa vez...';
        msg.style.color = '#b71c1c';
        somErro.play(); // ⭐ Toca som de erro

        const correta = document.querySelector('[data-resposta="correta"]');
        correta.style.backgroundColor = '#4CAF50';
        correta.style.color = '#fff';
        correta.style.border = 'none';
        correta.style.transform = 'scale(1.08) translateY(-3px)';
        correta.style.boxShadow = '0 4px 10px rgba(0,0,0,0.2)';
        acertou = 0;
      }

      salvarResultado(3, acertou);
    }

    botoes.forEach(btn => btn.addEventListener('click', () => verificar(btn)));

    function salvarResultado(atividadeNumero, acertou) {
      console.log(`🔹 Salvando fase1_atividade${atividadeNumero} para ${nomeAluno}...`, acertou);

      fetch("salvar_resultado.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `nomeAluno=${encodeURIComponent(nomeAluno)}&atividade=fase1_atividade${atividadeNumero}&acertou=${acertou}`
      })
      .then(r => r.text())
      .then(t => console.log("🔸 Resposta do PHP:", t))
      .catch(e => console.error("🔻 Erro ao salvar:", e));
    }
  </script>
</body>
</html>