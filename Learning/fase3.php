<?php 
require_once("../mapa/config.php");

$usuario_id = $_SESSION['usuario_id'] ?? $_SESSION['id'] ?? null;

if (!$usuario_id) {
    error_log("❌ Usuário não logado. Redirecionando para login.");
    header('Location: ../auth/login.php');
    exit;
}

// ⭐ VERIFICAR SE PODE JOGAR (não marca como jogada aqui!)
$pode_jogar = verificarPermissaoFase($pdo, 1, 3);

$stmt = $pdo->prepare("SELECT nome, email FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    error_log("❌ ERRO CRÍTICO: Usuário ID $usuario_id não encontrado no banco!");
    if (isset($_SESSION['email'])) {
        $stmt = $pdo->prepare("SELECT nome FROM usuarios WHERE email = ?");
        $stmt->execute([$_SESSION['email']]);
        $usuario = $stmt->fetch();
    }
}

$nomeAluno = $usuario['nome'] ?? $_SESSION['nome'] ?? $_SESSION['usuario_nome'] ?? 'Desconhecido';

error_log("🔍 fase3.php - Usuario ID: $usuario_id, Nome: $nomeAluno");

$tem_cristal = verificarCristal($pdo, $usuario_id);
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
      font-family: 'Poppins', cursive;
    }

    html, body {
      width: 100%;
      min-height: 100%;
      overflow-x: hidden;
    }

    .fundo {
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100vh;
      object-fit: cover;
      z-index: 0;
    }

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

    .quadro {
      min-height: 100vh;
      padding: 110px 20px 80px;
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
      padding: clamp(25px, 5vw, 70px);
      border-radius: 20px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .quadrado h2 {
      font-size: 22px;
      font-weight: 500;
      color: #865f3b;
    }

    .linha-drop {
      width: 100%;
      max-width: 650px;
      min-height: 60px;
      margin: 35px auto;
      border-bottom: 3px solid #865f3b;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .linha-drop.over {
      background-color: rgba(134, 95, 59, 0.2);
      border: 2px dashed #865f3b;
    }

    .botoesPalavras {
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
      margin-top: 20px;
    }

    .palavra {
      min-width: 90px;
      height: 40px;
      padding: 0 20px;
      background-color: #B9794C;
      color: #fff;
      border-radius: 25px;
      cursor: grab;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      box-shadow: 0 3px 5px rgba(0,0,0,0.2);
      transition: transform 0.2s, background-color 0.2s;
    }

    .palavra:hover {
      transform: scale(1.05);
      background-color: #b48962;
    }

    .palavra:active {
      cursor: grabbing;
    }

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
      transition: 0.3s;
      border: none;
      cursor: pointer;
    }

    .btn.sim:hover {
      background-color: #b48962;
      transform: scale(1.05);
    }

    @media (max-width: 900px) {
      .titulo { font-size: 28px; }
      .quadrado h2 { font-size: 20px; }
    }

    @media (max-width: 600px) {
      .titulo { font-size: 22px; }
      .quadrado h2 { font-size: 18px; }
      .palavra { font-size: 13px; min-width: 80px; }
      .btn.sim { font-size: 15px; padding: 10px 30px; }
    }

    @media (max-width: 420px) {
      .quadrado h2 { font-size: 16px; }
      .palavra { min-width: 70px; }
    }
  </style>
</head>
<body data-usuario-id="<?php echo $usuario_id; ?>">

<?php 
  // ⭐ EXIBIR OVERLAY SE BLOQUEADO
  if (!$pode_jogar && isset($_SESSION['mostrar_overlay_bloqueio'])) {
      echo gerarOverlayBloqueio(1, 3);
      unset($_SESSION['mostrar_overlay_bloqueio']);
  }
?>

  <img class="fundo" src="img/fundo2.png" alt="">
  <header class="topo">
    <a href="../mapa/fases.php" class="sair">
      <img src="img/voltar.png" alt="Sair">
    </a>
    <h1 class="titulo">Learning</h1>
  </header>
  <section class="quadro">
    <div class="quadrado">
      <h2>Coloque a frase na ordem correta</h2>
      <div class="linha-drop" id="linha"></div>
      <div class="botoesPalavras">
        <div class="palavra" draggable="true">student</div>
        <div class="palavra" draggable="true">I</div>
        <div class="palavra" draggable="true">a</div>
        <div class="palavra" draggable="true">am</div>
      </div>
      <button class="btn sim">Próximo</button>
    </div>
  </section>

  <audio id="somAcerto" src="sounds/acerto.mp4" preload="auto"></audio>
  <audio id="somErro" src="sounds/erro.mp4" preload="auto"></audio>

  <script>
    const nomeAluno = "<?php echo $nomeAluno; ?>";
    const usuario_id = parseInt(document.body.dataset.usuarioId || "0");
    const JOGO_ATUAL = 1; // Learning
    const FASE_ATUAL = 3;
    
    const palavras = document.querySelectorAll(".palavra");
    const linha = document.querySelector(".linha-drop");
    const containerBotoes = document.querySelector(".botoesPalavras");
    const btnProximo = document.querySelector(".btn.sim");
    const quadrado = document.querySelector(".quadrado");
    const somAcerto = document.getElementById("somAcerto");
    const somErro = document.getElementById("somErro");

    let verificado = false;
    let faseJaMarcada = false; // ⭐ CONTROLE PARA NÃO MARCAR DUAS VEZES

// ⭐ VERIFICAR SE JÁ JOGOU NESTA SESSÃO DO NAVEGADOR
document.addEventListener('DOMContentLoaded', function() {
    const chave = `fase_jogada_${JOGO_ATUAL}_${FASE_ATUAL}`;
    if (localStorage.getItem(chave) === 'true') {
        faseJaMarcada = true;
        console.log("⚠️ Esta fase já foi marcada anteriormente neste navegador");
    }
});

// ⭐ FUNÇÃO PARA MARCAR FASE COMO JOGADA
function marcarFaseComoJogada() {
    if (faseJaMarcada) {
        console.log("⚠️ Fase já foi marcada, pulando...");
        return Promise.resolve(true);
    }
    
    console.log("🎮 Marcando fase como jogada...", { usuario_id, JOGO_ATUAL, FASE_ATUAL });
    
    return fetch("../mapa/marcar_fase_jogada.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `usuario_id=${usuario_id}&jogo=${JOGO_ATUAL}&fase=${FASE_ATUAL}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            faseJaMarcada = true;
            localStorage.setItem(`fase_jogada_${JOGO_ATUAL}_${FASE_ATUAL}`, 'true');
            console.log("✅ Fase marcada com sucesso:", data);
        } else {
            console.error("❌ Erro ao marcar fase:", data.mensagem);
        }
        return data.sucesso;
    })
    .catch(error => {
        console.error("❌ Erro na requisição:", error);
        return false;
    });
}

    // Drag and drop
    palavras.forEach(palavra => {
      palavra.addEventListener("dragstart", () => {
        if (verificado) return;
        palavra.classList.add("arrastando");
      });
      palavra.addEventListener("dragend", () => {
        palavra.classList.remove("arrastando");
      });
    });

    document.querySelectorAll(".linha-drop, .botoesPalavras").forEach(area => {
      area.addEventListener("dragover", e => {
        if (verificado) return;
        e.preventDefault();
        area.classList.add("over");
      });
      area.addEventListener("dragleave", () => {
        area.classList.remove("over");
      });
      area.addEventListener("drop", e => {
        if (verificado) return;
        e.preventDefault();
        area.classList.remove("over");
        const palavra = document.querySelector(".arrastando");
        area.appendChild(palavra);
      });
    });

    // ⭐ BOTÃO PRÓXIMO - AGORA MARCA COMO JOGADA ANTES DE VERIFICAR
    btnProximo.addEventListener("click", e => {
      e.preventDefault();

      if (verificado) {
        window.location.href = "fase4.php";
        return;
      }

      const palavrasNaLinha = Array.from(linha.children).map(p => p.textContent.trim());
      const fraseCerta = ["I", "am", "a", "student"];

      if (palavrasNaLinha.length < fraseCerta.length) {
        alert("Coloque todas as palavras na linha antes de confirmar!");
        return;
      }

      // ⭐ MARCAR COMO JOGADA ANTES DE VERIFICAR A RESPOSTA
      marcarFaseComoJogada().then(() => {
        verificado = true;

        const msgExistente = document.querySelector(".mensagem-feedback");
        if (msgExistente) msgExistente.remove();

        const msg = document.createElement("p");
        msg.classList.add("mensagem-feedback");
        msg.style.marginTop = "20px";
        msg.style.fontSize = "22px";
        msg.style.fontWeight = "600";

        if (JSON.stringify(palavrasNaLinha) === JSON.stringify(fraseCerta)) {
          quadrado.style.border = "solid 8px #2e7d32";
          msg.innerHTML = "Parabéns! Você acertou.";
          msg.style.color = "#2e7d32";
          somAcerto.play();
          salvarResultado(1, 1);
        } else {
          quadrado.style.border = "solid 8px #b71c1c";
          msg.innerHTML = "Você errou! A frase correta é: <strong>I am a student!</strong>";
          msg.style.color = "#b71c1c";
          somErro.play();
          salvarResultado(1, 0);
        }

        linha.insertAdjacentElement("afterend", msg);
        palavras.forEach(p => p.setAttribute("draggable", "false"));
        btnProximo.textContent = "Avançar ➜";
      });
    });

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