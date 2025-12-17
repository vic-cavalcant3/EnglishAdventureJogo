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

// ⭐ LOG PARA DEBUG
error_log("🔍 fase4.php - Usuario ID: $usuario_id, Nome: $nomeAluno, Pode jogar: " . ($pode_jogar ? 'Sim' : 'Não'));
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
  display: flex;
  justify-content: center; /* centraliza horizontalmente */
  align-items: center;     /* centraliza verticalmente */
  padding: 20px;           /* apenas padding lateral */
  position: relative;
  z-index: 2;
}
.quadrado {
  background-color: rgba(255, 240, 210, 0.9);
  width: 100%;
  max-width: 750px;
  padding: clamp(25px, 5vw, 60px);
  border-radius: 25px;
  text-align: center;
  box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}

/* ================= TEXTO ================= */
.quadrado h2 {
  font-size: 18px;
  font-weight: 500;
  color: #865f3b;
  margin-bottom: 20px;
}

.frase {
  font-size: 28px;
  font-weight: 500;
  margin-bottom: 35px;
  color: #333;
}

/* ================= BOTÕES CERTO / ERRADO ================= */
.botoes-verificacao {
  display: flex;
  justify-content: center;
  gap: 40px;
  flex-wrap: wrap;
}

.btn-verde,
.btn-vermelho {
  font-size: 20px;
  font-weight: 600;
  padding: 14px 28px;
  border-radius: 15px;
  cursor: pointer;
  background-color: transparent;
  border: 2px solid #865f3b;
  color: #865f3b;
  transition: transform 0.2s, opacity 0.2s;
}

.btn-verde:hover,
.btn-vermelho:hover {
  transform: scale(1.05);
  opacity: 0.9;
}

/* ================= BOTÃO PRÓXIMO ================= */
.btn.sim {
  display: inline-block;
  margin-top: 35px;
  background-color: #B9794C;
  color: #fff;
  box-shadow: 0 4px 6px rgba(0,0,0,0.2);
  font-size: 16px;
  font-weight: 500;
  padding: 12px 45px;
  border-radius: 25px;
  text-decoration: none;
  transition: all 0.3s ease;
}

.btn.sim:hover {
  background-color: #b48962;
  transform: scale(1.05);
}

/* ================= ESTADOS ================= */
.bloqueado {
  pointer-events: none;
  cursor: default;
  transition: none !important;
}

/* ================= RESPONSIVIDADE ================= */

/* TABLET */
@media (max-width: 900px) {
  .titulo {
    font-size: 28px;
  }

  .frase {
    font-size: 24px;
  }
}

/* CELULAR */
@media (max-width: 600px) {
  .titulo {
    font-size: 22px;
  }

  .frase {
    font-size: 20px;
  }

  .btn-verde,
  .btn-vermelho {
    font-size: 16px;
    padding: 12px 22px;
  }

  .btn.sim {
    font-size: 15px;
    padding: 10px 30px;
  }
}

/* TELAS MUITO PEQUENAS */
@media (max-width: 420px) {
  .quadrado {
    padding: 20px; /* deixa mais compacto */
      justify-content: center; /* centraliza horizontalmente */
  align-items: center;   
  margin-bottom:230px;
  }
  .frase {
    font-size: 18px;
  }
  .btn-verde,
  .btn-vermelho {
    font-size: 14px;
    padding: 10px 18px;
  }
  .btn.sim {
    font-size: 14px;
    padding: 8px 25px;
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
      <h2>Verifique a frase</h2>
      <p class="frase">Am I a viking?</p>
      <div class="botoes-verificacao">
        <button class="btn-vermelho">It's right</button>
        <button class="btn-verde">It's wrong</button>
      </div>
      <a href="fase5.php" class="btn sim">Próximo</a>
    </div>
  </section>

  <!-- Áudios de feedback -->
  <audio id="somAcerto" src="sounds/acerto.mp4" preload="auto"></audio>
  <audio id="somErro" src="sounds/erro.mp4" preload="auto"></audio>

  <script>
    // ✅ Passar o nome do usuário do PHP para o JavaScript
    const nomeAluno = "<?php echo $nomeAluno; ?>";
    
    const botoes = document.querySelectorAll('.btn-verde, .btn-vermelho');
    const quadrado = document.querySelector('.quadrado');
    const botaoProximo = document.querySelector('.btn.sim');

    // Sons
    const somAcerto = document.getElementById("somAcerto");
    const somErro = document.getElementById("somErro");

    const msg = document.createElement('p');
    msg.classList.add('mensagem');
    msg.style.fontFamily = 'Poppins, sans-serif';
    msg.style.fontSize = '20px';
    msg.style.fontWeight = '600';
    msg.style.margin = '30px 0 10px 0';
    msg.style.transition = 'opacity 0.3s ease';
    quadrado.insertBefore(msg, botaoProximo);

    let respondido = false;
    const correta = document.querySelector('.btn-vermelho');
    correta.dataset.resposta = 'correta';

    function verificar(respostaClicada) {
      if (respondido) return;
      respondido = true;

      botoes.forEach(btn => {
        btn.style.pointerEvents = 'none';
        btn.style.transition = 'all 0.3s ease';
      });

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
        salvarResultado(2, 1);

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
        salvarResultado(2, 0);
      }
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