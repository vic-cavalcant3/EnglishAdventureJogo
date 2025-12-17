<?php
// Iniciar sessão e verificar login
require_once '../mapa/config.php';
verificarLogin();

// Pegar nome do usuário da sessão
$nomeAluno = $_SESSION['nome'] ?? $_SESSION['usuario_nome'] ?? 'Visitante';
$usuario_id = $_SESSION['id'] ?? $_SESSION['usuario_id'] ?? 0;

// Definir qual fase é esta (ALTERE AQUI conforme a fase)
$numero_fase = 4; // MUDE PARA O NÚMERO DA FASE ATUAL

$tipo_gramatica = 'afirmativa'; // 'afirmativa', 'interrogativa' ou 'negativa'
$tipo_habilidade = 'writing'; // 'speaking', 'reading', 'listening' ou 'writing'
$nome_atividade = 'jogo2_fase4'; // Identificador único



// Buscar XP atual desta fase do banco
$xp_atual_fase = obterXPFase($pdo, $usuario_id, $numero_fase);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   

    <link href="https://fonts.googleapis.com/css2?family=Irish+Grover&family=Itim&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
      <link rel="icon" type="image/png" href="imgs/logo.png">
  <title>English Adventure</title>


    <style>
        
     
        * {
            margin: 0; padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
        body {
            background-image: url("imgs/fundo.png");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            height: 100vh; width: 100vw;
            display: flex; justify-content: center; align-items: center;
            overflow: hidden;
        }
        .topo {
            position: absolute; top: 0; left: 0;
            width: 100%; height: 70px;
            display: flex; justify-content: center; align-items: center;
            padding: 0 40px; background: transparent;
            font-family: "Irish Grover", sans-serif;
            color: white; z-index: 10;
        }
        .titulo {
            position: absolute; left: 50%;
            transform: translateX(-50%);
            font-size: 28px; color: #ffffffd8;
            letter-spacing: 2px;
            font-family: "Irish Grover", sans-serif;
        }
        .sair {
            position: absolute; right: 40px;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none;
        }
        .sair img {
            width: 28px; height: 28px;
            transition: 0.2s;
        }
        .sair img:hover { transform: scale(1.1); }
        
        .main-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 5;
            margin-bottom: 5%;
        }

        .question-container {
            width: 600px; 
            padding: 30px;
            border-radius: 25px;
            background: rgba(255,255,255,0.65);
            backdrop-filter: blur(6px);
            box-shadow: 0 4px 25px rgba(0,0,0,0.2);
            text-align: center;
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            z-index: 5;
        }
        .instruction {
            font-size: 18px; margin-bottom: 5px; color: #555;
        }
        .question-phrase {
            font-size: 30px; font-weight: 600;
            margin-bottom: 30px;
            color: #333;
        }

        .input-wrapper {
            position: relative; width: 80%; max-width: 400px;
            margin-top: 20px;
        }
        
        .text-input {
            width: 100%; 
            height:85%;
            padding: 15px 20px; padding-right: 60px;
            border: 2px solid #a3a3a3;
            border-radius: 30px; font-size: 18px;
            outline: none; transition: 0.3s ease;
        }
        .text-input:focus {
            border-color: #865f3b;
            box-shadow: 0 0 0 3px rgba(134,95,59,0.3);
        }
        .keyboard-icon {
            position: absolute; right: 20px; top: 50%;
            transform: translateY(-50%);
            width: 28px; height: 28px; cursor: pointer;
            filter: brightness(0.6); transition: 0.2s;
        }
        .keyboard-icon:hover { filter: brightness(0.4); }

        .vocabulario-btn img, .pocao-btn img {
            width: 36px; height: 38px;
        }
        .vocabulario-btn img { margin-left: 60%; }
        .pocao-btn img { margin-right: 36%; }

        #feedback {
            margin-top: 15px;
            font-size: 18px; font-weight: bold;
        }

        .bottom-left {
            position: absolute; left: 0; bottom: 60px;
            display: flex; align-items: center; gap: 10px;
        }
        .pocao {
            position: absolute; bottom: 60px; right: 0;
            display: flex; flex-direction: column;
            align-items: flex-end; gap: 5px;
        }

        .vocabulario-btn, .pocao-btn {
            display: flex; align-items: center; justify-content: center;
            gap: 8px;
            background: rgba(255,255,255,0.95);
            border: none;
            cursor: pointer;
            box-shadow: 0 3px 6px rgba(0,0,0,0.3);
            transition: 0.2s; font-size: 16px; font-weight: 600;
            padding: 25px 50px;
        }
        .vocabulario-btn {
            border-radius: 0 39px 39px 0; padding: 20px 80px;
        }
        .pocao-btn {
            border-radius: 39px 0 0 39px;
        }
        .vocabulario-btn:hover, .pocao-btn:hover { transform: scale(1.05); }

        .help {
            color: white; font-size: 14px; font-weight: 500; margin-right: 30px;
        }

        .overlay {
            position: fixed; top: 0; left: 0;
            width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.816);
            display: none; justify-content: center; align-items: center;
            z-index: 1000;
        }
        .overlay.show { display: flex; }
        .overlay-content { max-width: 90%; max-height: 90%; animation: overlayAppear 0.3s ease-out; }
        .overlay-content img { max-width: 100%; max-height: 90vh; object-fit: contain; }

         /* XP BAR */
        .xp-container {
            position: absolute; left: 20px; bottom: 150px;
            width: 200px; height: 60px; z-index: 10;
        }
        
        .xp-info {
            position: relative;
            top: 20px;
            width: 90px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-left: 5px;
            margin-top: 5px;
            color: white;
            font-size: 12px;
            font-weight: 200;
            opacity: 0.9;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
            z-index: 10;
        }
        
        .xp-bar {
            width: 100%; 
            height: 20px;
            background: rgba(244, 227, 199, 0.4);
            border-radius: 10px; 
            overflow: hidden;
            border: 2px solid rgba(74, 43, 23, 0.3);
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            position: relative;
        }
        
        .xp-fill {
            height: 100%; 
            width: 0%;
            background: linear-gradient(90deg, #8B4513 0%, #D2691E 50%, #CD853F 100%);
            transition: width 0.8s cubic-bezier(0.4, 0.0, 0.2, 1);
            box-shadow: inset 0 2px 4px rgba(255,255,255,0.3);
            position: relative;
        }
        
        .xp-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(180deg, rgba(255,255,255,0.3) 0%, transparent 100%);
            border-radius: 10px 10px 0 0;
        }
        
            .dragon {
        
            margin-left: 10px;
            position: relative; 
            width: 40px;
            top: -62px;   
            left: 60px;
            transition: left 0.8s cubic-bezier(0.4, 0.0, 0.2, 1);
            z-index: 11;
        }
        
        
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .dragon.gaining-xp {
            animation: pulse 0.2s ease;
        }

        .send-btn {
            margin-top: 25px;
            padding: 10px 40px;
            font-size: 16px; 
            font-weight: 600;
            border: none;
            width: 280px; 
            border-radius: 40px;
            cursor: pointer;
            background: #B9794C; 
            color: white;
            transition: 0.2s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .send-btn:hover {
            transform: scale(1.03); 
            background: #a36b41; 
        }

        #next-phase-btn-outside {
            width: 280px; 
            background: #B9794C; 
            padding: 10px; 
            border-radius: 40px; 
            margin-top: 25px; 
            display: none; 
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        #next-phase-btn-outside:hover {
            background: #a36b41; 
            transform: scale(1.03); 
        }

        @keyframes overlayAppear {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
    
      
        .bottom-left { position: absolute; left: 0; bottom: 60px; display: flex; align-items: center; gap: 10px; }
.pocao { position: absolute; bottom: 60px; right: 0; display: flex; flex-direction: column; align-items: flex-end; gap: 5px; }
.vocabulario-btn, .pocao-btn { display: flex; align-items: center; justify-content: center; gap: 8px; background: rgba(255,255,255,0.95); border: none; cursor: pointer; box-shadow: 0 3px 6px rgba(0,0,0,0.3); transition: 0.2s; font-size: 16px; font-weight: 600; padding: 20px 50px; }
.vocabulario-btn { border-radius: 0 39px 39px 0; padding: 20px 80px; }
.pocao-btn { border-radius: 39px 0 0 39px; }
.vocabulario-btn:hover, .pocao-btn:hover { transform: scale(1.05); }
.vocabulario-btn img { margin-left: 60%; }
.pocao-btn img { margin-right: 36%; }

        .sair {
            position: absolute; right: 40px;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none;
            background: transparent !important; 
    border: none !important;
        }
        .sair img {
            width: 28px; height: 28px;
            transition: 0.2s;
        }
        .sair img:hover { transform: scale(1.1); }
/* === OVERLAYS DO DICIONÁRIO E POÇÃO === */
#dictionaryOverlay, 
#pocaoOverlay {
    position: fixed; top:0; left:0;
    width:100vw; height:100vh;
    background: rgba(0,0,0,0.45);
    opacity: 0; pointer-events: none;
    transition: 0.3s ease; 
    z-index: 900;
}

#dictionaryOverlay.show,
#pocaoOverlay.show {
    opacity: 1;
    pointer-events: auto;
}
.bottom-left {
    z-index: 50;
}

.vocabulario-btn {
    position: relative;
    z-index: 60;
}
/* === MODAIS DO DICIONÁRIO E POÇÃO === */

#pocaoModal {
    position: fixed;
    top:50%; left:50%;
    width: 100%; height: 100%;
    transform: translate(-50%, -50%) scale(0.85);
    opacity: 0; pointer-events: none;
    background: transparent;
    border: none;
    transition: 0.35s ease;
    z-index: 1000;
}#dictionaryModal {
    position: fixed;
    top: 50%;
    left: 50%;
    width: 80vw;
    max-width: 900px;
    height: 80vh;
    max-height: 700px;
    transform: translate(-50%, -50%) scale(1);
    border: none;
    background: transparent;
    transition: 0.35s ease;
    opacity: 0;
    pointer-events: none;
    z-index: 1000;
    overflow: visible;
}


#dictionaryModal.show {
    opacity: 1;
    pointer-events: auto;
}

#pocaoModal.show {
    transform: translate(-50%, -50%) scale(1);
    opacity: 1;
    pointer-events: auto;
}

/* === OVERLAY/MODAL DO SAIR (TOTALMENTE SEPARADO) === */
#sairOverlay2 {
    position: fixed; top: 0; left: 0;
    width: 100vw; height: 100vh;
    background: rgba(0,0,0,0.55);
    opacity: 0; pointer-events: none;
    transition: 0.3s ease;
    z-index: 1200;
}

#sairOverlay2.show {
    opacity: 1;
    pointer-events: auto;
}

#sairModal2 {
    position: fixed;
    top: 50%; left: 50%;
    width: 100%; height: 100%;
    transform: translate(-50%, -50%) scale(0.85);
    opacity: 0; pointer-events: none;
    border: none;
    background: transparent;
    transition: 0.35s ease;
    z-index: 1300;
}

#sairModal2.show {
    opacity: 1;
    transform: translate(-50%, -50%) scale(1);
    pointer-events: auto;
}

        .vocabulario-btn img { margin-left: 60%; }
        .pocao-btn img { margin-right: 36%; }
       
         /* Tablets */
@media (max-width: 1024px) {
  #dictionaryModal {
    transform: translate(-50%, -50%) scale(0.9);
  }
}

/* Celulares */
@media (max-width: 768px) {
  #dictionaryModal {
    transform: translate(-50%, -50%) scale(0.82);
  }
}

/* Celulares pequenos */
@media (max-width: 480px) {
  #dictionaryModal {
    transform: translate(-50%, -50%) scale(0.75);
  }
}

/* Muito pequenos */
@media (max-width: 360px) {
  #dictionaryModal {
    transform: translate(-50%, -50%) scale(0.72);
  }
}
       
       /* ============================================
   RESPONSIVIDADE - MEDIA QUERIES
   ============================================ */
/* ============================================
   RESPONSIVIDADE - MEDIA QUERIES AJUSTADOS
   ============================================ */

/* Tablets e telas médias (768px - 1024px) */
@media screen and (max-width: 1024px) {
    .titulo {
        font-size: 24px;
        letter-spacing: 1px;
    }

    .question-container {
        width: 85%;
        max-width: 550px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .question-phrase {
        font-size: 24px;
        margin-bottom: 20px;
    }

    .instruction {
        font-size: 16px;
    }

    .text-input {
        font-size: 16px;
        padding: 12px 50px 12px 18px;
    }

    .send-btn, #next-phase-btn-outside {
        width: 240px;
        font-size: 15px;
        padding: 10px 30px;
    }

    .vocabulario-btn, .pocao-btn {
        padding: 15px 40px;
        font-size: 14px;
    }

    .vocabulario-btn {
        padding: 15px 50px;
    }

    .xp-container {
        width: 170px;
        bottom: 120px;
        left: 15px;
    }

    .bottom-left {
        bottom: 50px;
    }

    .pocao {
        bottom: 50px;
    }
}

/* Smartphones landscape e tablets pequenos (481px - 767px) */
@media screen and (max-width: 767px) {
    body {
        background-size: cover;
        background-position: center top;
    }

    .topo {
        height: 60px;
        padding: 0 20px;
    }

    .titulo {
        font-size: 18px;
        letter-spacing: 0.5px;
        max-width: 65%;
        text-align: center;
    }

    .sair {
        right: 20px;
    }

    .sair img {
        width: 24px;
        height: 24px;
    }

    .main-content {
        width: 95%;
        padding: 0 10px;
        margin-bottom: 140px;
    }

    .question-container {
        width: 100%;
        max-width: 95%;
        padding: 20px 15px;
    }

    .instruction {
        font-size: 14px;
        margin-bottom: 8px;
    }

    .question-phrase {
        font-size: 18px;
        margin-bottom: 20px;
        line-height: 1.4;
    }

    .input-wrapper {
        width: 90%;
        margin-top: 15px;
    }

    .text-input {
        font-size: 15px;
        padding: 12px 45px 12px 15px;
        height: auto;
    }

    .keyboard-icon {
        width: 24px;
        height: 24px;
        right: 15px;
    }

    .send-btn, #next-phase-btn-outside {
        width: 85%;
        max-width: 260px;
        font-size: 15px;
        padding: 10px 25px;
        margin-top: 20px;
    }

    .xp-container {
        width: 150px;
        left: 10px;
        bottom: 110px;
    }

    .xp-bar {
        height: 18px;
    }

    .dragon {
        width: 35px;
        top: -58px;
        left: 50px;
    }

    .xp-info {
        font-size: 11px;
        margin-top: 3px;
    }

    .vocabulario-btn {
        padding: 12px 20px;
        font-size: 12px;
        border-radius: 0 30px 30px 0;
    }

    .vocabulario-btn span {
        font-size: 12px;
    }

    .vocabulario-btn img {
        width: 28px;
        height: 28px;
        margin-left: 10px;
    }

    .pocao-btn {
        padding: 12px 20px;
        font-size: 12px;
        border-radius: 30px 0 0 25px;
    }

    .pocao-btn span {
        font-size: 12px;
    }

    .pocao-btn img {
        width: 28px;
        height: 28px;
        margin-right: 10px;
    }

    .bottom-left {
        bottom: 45px;
    }

    .pocao {
        bottom: 45px;
    }

    #feedback {
        font-size: 15px;
        margin-top: 12px;
    }
}

/* Smartphones portrait (320px - 480px) */
@media screen and (max-width: 480px) {
    .titulo {
        font-size: 15px;
        max-width: 60%;
    }

    .main-content {
        margin-bottom: 160px;
    }

    .question-container {
        padding: 18px 12px;
    }

    .instruction {
        font-size: 13px;
    }

    .question-phrase {
        font-size: 16px;
        margin-bottom: 18px;
    }

    .input-wrapper {
        width: 95%;
        margin-top: 12px;
    }

    .text-input {
        font-size: 14px;
        padding: 10px 40px 10px 12px;
    }

    .keyboard-icon {
        width: 22px;
        height: 22px;
        right: 12px;
    }

    .send-btn, #next-phase-btn-outside {
        width: 90%;
        max-width: 220px;
        font-size: 14px;
        padding: 9px 20px;
        margin-top: 18px;
    }

    .xp-container {
        width: 140px;
        left: 8px;
        bottom: 100px;
    }

    .xp-bar {
        height: 16px;
    }

    .dragon {
        width: 32px;
        top: -55px;
        left: 45px;
    }

    .xp-info {
        font-size: 10px;
        margin-top: 2px;
        width: 85px;
    }

    .vocabulario-btn {
        padding: 10px 14px;
        font-size: 10px;
        gap: 6px;
        border-radius: 0 25px 25px 0;
    }

    .vocabulario-btn span {
        font-size: 10px;
        white-space: nowrap;
    }

    .vocabulario-btn img {
        width: 24px;
        height: 24px;
        margin-left: 5px;
    }

    .pocao-btn {
        padding: 10px 14px;
        font-size: 10px;
        gap: 6px;
        border-radius: 25px 0 0 25px;
    }

    .pocao-btn span {
        font-size: 10px;
        white-space: nowrap;
    }

    .pocao-btn img {
        width: 24px;
        height: 24px;
        margin-right: 5px;
    }

    .bottom-left {
        bottom: 35px;
        left: 0;
    }

    .pocao {
        bottom: 35px;
        right: 0;
    }

    #feedback {
        font-size: 14px;
        margin-top: 10px;
        line-height: 1.3;
    }
}

/* Telas muito pequenas (< 360px) */
@media screen and (max-width: 360px) {
    .titulo {
        font-size: 13px;
        max-width: 55%;
    }

    .main-content {
        margin-bottom: 180px;
    }

    .question-container {
        padding: 15px 10px;
    }

    .instruction {
        font-size: 12px;
    }

    .question-phrase {
        font-size: 15px;
        margin-bottom: 15px;
    }

    .input-wrapper {
        width: 98%;
    }

    .text-input {
        font-size: 13px;
        padding: 9px 38px 9px 10px;
    }

    .keyboard-icon {
        width: 20px;
        height: 20px;
        right: 10px;
    }

    .send-btn, #next-phase-btn-outside {
        width: 95%;
        max-width: 200px;
        font-size: 13px;
        padding: 8px 18px;
        margin-top: 15px;
    }

    .xp-container {
        width: 130px;
        left: 6px;
        bottom: 95px;
    }

    .xp-bar {
        height: 15px;
    }

    .dragon {
        width: 30px;
        top: -53px;
        left: 42px;
    }

    .xp-info {
        font-size: 9px;
        width: 80px;
    }

    .vocabulario-btn {
        padding: 9px 12px;
        font-size: 9px;
        gap: 4px;
    }

    .vocabulario-btn span {
        font-size: 9px;
    }

    .vocabulario-btn img {
        width: 22px;
        height: 22px;
        margin-left: 3px;
    }

    .pocao-btn {
        padding: 9px 12px;
        font-size: 9px;
        gap: 4px;
    }

    .pocao-btn span {
        font-size: 9px;
    }

    .pocao-btn img {
        width: 22px;
        height: 22px;
        margin-right: 3px;
    }

    .bottom-left {
        bottom: 30px;
    }

    .pocao {
        bottom: 30px;
    }

    #feedback {
        font-size: 12px;
        margin-top: 8px;
    }
}

/* Landscape mode para smartphones */
@media screen and (max-height: 500px) and (orientation: landscape) {
    .topo {
        height: 50px;
    }

    .titulo {
        font-size: 14px;
    }

    .main-content {
        margin-bottom: 80px;
        margin-top: 60px;
    }

    .question-container {
        padding: 12px;
        max-height: 60vh;
        overflow-y: auto;
    }

    .question-phrase {
        font-size: 15px;
        margin-bottom: 12px;
    }

    .instruction {
        font-size: 12px;
        margin-bottom: 6px;
    }

    .text-input {
        padding: 8px 35px 8px 10px;
        font-size: 13px;
    }

    .send-btn, #next-phase-btn-outside {
        padding: 7px 18px;
        font-size: 13px;
        margin-top: 10px;
    }

    .xp-container {
        width: 120px;
        bottom: 50px;
        left: 8px;
    }

    .xp-bar {
        height: 14px;
    }

    .dragon {
        width: 28px;
        top: -50px;
    }

    .vocabulario-btn, .pocao-btn {
        padding: 8px 12px;
        font-size: 10px;
    }

    .vocabulario-btn img, .pocao-btn img {
        width: 20px;
        height: 20px;
    }

    .bottom-left {
        bottom: 25px;
    }

    .pocao {
        bottom: 25px;
    }
}

/* Ajustes extras para telas muito estreitas */
@media screen and (max-width: 320px) {
    .main-content {
        margin-bottom: 200px;
    }

    .xp-container {
        width: 120px;
        bottom: 90px;
    }
}
    </style>
</head>

<body>


<header class="topo">
        <h1 class="titulo">As runas da identidade </h1>
       <button id="sairBtn" class="sair">
   <img src="imgs/sair.png" alt="Sair"/>
</button>

    </header>

    <div class="main-content">
        <div class="question-container">
            <p class="instruction">Reescreva na afirmativa</p>
            <p class="question-phrase" id="questionPhrase">She is not my teacher.</p>

            <div class="input-wrapper">
                <input type="text" class="text-input" id="answerInput" placeholder="Write" />
                <img src="imgs/teclado.png" alt="Teclado" class="keyboard-icon" />
            </div>

            <button id="sendBtn" class="send-btn">Enviar</button>
            <p id="feedback"></p>
        </div>
        
        <button id="next-phase-btn-outside" onclick="avancar()">Avançar</button>
    </div>

    <div class="xp-container">
        <div class="xp-info">
            <span>XP: <span id="xp-current">0/100</span></span>
            <span id="xp-gained" style="color: #90EE90; display: none;">+1</span>
        </div>
        <div class="xp-bar">
            <div class="xp-fill" id="xp-fill"></div>
        </div>
        <img src="imgs/dragao.png" class="dragon" id="dragon" />
    </div>

<div class="bottom-left">
    <button class="vocabulario-btn" id="openDictionaryBtn">
        <span>Dicionário</span>
        <img src="imgs/dicionario.png" alt="Vocabulário" /> 
    </button>
</div>
<div id="dictionaryOverlay"></div>
<iframe id="dictionaryModal" src="../atributos/dicionario.html"></iframe>

<div class="pocao">
    <button class="pocao-btn" id="openPocaoBtn">
       <img src="imgs/poção.png" alt="Poção" /> 
        <span>Poção</span>
        
    </button>
</div>
<div id="pocaoOverlay"></div>
<iframe id="pocaoModal" src="../atributos/poção/afirmativa.html"></iframe>

<!-- NOVO OVERLAY/MODAL 100% SEPARADO DO SAIR -->

<div id="sairOverlay2"></div>
<iframe id="sairModal2" src=""></iframe>
    <!-- Áudios de feedback -->
      <audio id="somAcerto" src="sound/acerto.mp4" preload="auto"></audio>
    <audio id="somErro" src="sound/erro.mp4" preload="auto"></audio>
     <audio id="clickSound" src="../src/sound/botao.mp3" preload="auto"></audio>


    

    <script>
// ============================================
// CONFIGURAÇÕES - FASE X (ALTERE CONFORME A FASE)
// ============================================
const NOME_ALUNO = "<?php echo $nomeAluno; ?>";
const NUMERO_FASE = <?php echo $numero_fase; ?>;
const NOME_ATIVIDADE = "<?php echo $nome_atividade; ?>";
const TIPO_GRAMATICA = "<?php echo $tipo_gramatica; ?>"; // ⭐ NOVO
const TIPO_HABILIDADE = "<?php echo $tipo_habilidade; ?>"; // ⭐ NOVO
const XP_ATUAL_FASE = <?php echo $xp_atual_fase; ?>;
const XP_TOTAL_ACUMULADO = <?php echo obterXPTotal($pdo, $usuario_id); ?>;
const XP_MAXIMO_TOTAL = 10;

// Sons
const somAcerto = document.getElementById("somAcerto");
const somErro = document.getElementById("somErro");

const phasePoints = { 
    correct: 1,  // +1 XP por resposta certa
    wrong: -1    // -1 XP por resposta errada
};

// ============================================
// ELEMENTOS DOM
// ============================================
const answerInput = document.getElementById("answerInput");
const feedback = document.getElementById("feedback");
const sendBtn = document.getElementById("sendBtn");
const nextBtn = document.getElementById("next-phase-btn-outside");
const xpFill = document.getElementById("xp-fill");
const dragon = document.getElementById("dragon");
const xpCurrent = document.getElementById("xp-current");
const xpGained = document.getElementById("xp-gained");

// ============================================
// VARIÁVEIS DE XP
// ============================================
let xpFaseAtual = XP_ATUAL_FASE;
let xpTotalAcumulado = XP_TOTAL_ACUMULADO;
let xpGanhoNaRodadaAtual = 0;
let jaRespondeu = false;

// Atualizar barra inicial
updateXPBar();

console.log('🎮 Fase iniciada:', {
    xpFaseAtual: xpFaseAtual,
    xpTotalAcumulado: xpTotalAcumulado
});

// ============================================
// SALVAR PROGRESSO DETALHADO (⭐ NOVO)
// ============================================
function salvarProgressoDetalhado(acertou) {
    const formData = new FormData();
    formData.append('usuario_id', <?php echo $usuario_id; ?>);
    formData.append('fase', NUMERO_FASE);
    formData.append('atividade', NOME_ATIVIDADE);
    formData.append('tipo_gramatica', TIPO_GRAMATICA);
    formData.append('tipo_habilidade', TIPO_HABILIDADE);
    formData.append('acertou', acertou ? 1 : 0);

    console.log('📤 Salvando progresso detalhado:', {
        fase: NUMERO_FASE,
        atividade: NOME_ATIVIDADE,
        tipo_gramatica: TIPO_GRAMATICA,
        tipo_habilidade: TIPO_HABILIDADE,
        acertou: acertou
    });

    fetch('../mapa/salvar_progresso_detalhado.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('📥 Resposta progresso:', data);
        
        if (data.sucesso) {
            console.log(`✅ Progresso salvo com sucesso!`);
        } else {
            console.error('❌ Erro:', data.mensagem);
        }
    })
    .catch(error => console.error('❌ Erro na requisição:', error));
}


// ============================================
// FUNÇÕES DE XP (IGUAL ÀS OUTRAS FASES)
// ============================================
function updateXPBar() {
    let percent = Math.min((xpTotalAcumulado / XP_MAXIMO_TOTAL) * 100, 100);
    xpFill.style.width = percent + "%";
    dragon.style.left = `calc(${percent}% - 27px)`;
    xpCurrent.textContent = `${xpTotalAcumulado}/${XP_MAXIMO_TOTAL}`;
    
    console.log(`📊 Barra atualizada - Total: ${xpTotalAcumulado}/${XP_MAXIMO_TOTAL} (${percent.toFixed(1)}%)`);
}

function animateXPGain(amount) {
    if (amount !== 0) {
        xpGained.textContent = (amount > 0 ? '+' : '') + amount;
        xpGained.style.color = amount > 0 ? '#90EE90' : '#FF6B6B';
        xpGained.style.display = 'inline';
    }
    
    dragon.classList.add('gaining-xp');
    
    setTimeout(() => {
        xpGained.style.display = 'none';
        dragon.classList.remove('gaining-xp');
    }, 1500);
}

function giveXP(isCorrect) {
    const xpChange = isCorrect ? phasePoints.correct : phasePoints.wrong;
    
    console.log('⭐ giveXP:', isCorrect ? 'CORRETO ✔' : 'ERRADO ✖', '| Mudança:', xpChange);
    
    // Atualizar XP da fase atual
    xpFaseAtual += xpChange;
    if (xpFaseAtual < 0) xpFaseAtual = 0;
    if (xpFaseAtual > 10) xpFaseAtual = 10;
    
    // Atualizar XP total
    xpTotalAcumulado += xpChange;
    if (xpTotalAcumulado < 0) xpTotalAcumulado = 0;
    if (xpTotalAcumulado > XP_MAXIMO_TOTAL) xpTotalAcumulado = XP_MAXIMO_TOTAL;
    
    xpGanhoNaRodadaAtual = xpChange;
    
    console.log(`📊 XP - Fase: ${xpFaseAtual}/10 | Total: ${xpTotalAcumulado}/${XP_MAXIMO_TOTAL}`);
    
    updateXPBar();
    animateXPGain(xpChange);
}

// ============================================
// SALVAR XP NO BANCO
// ============================================
// ============================================
// SALVAR XP NO BANCO - VERSÃO CORRIGIDA
// ============================================
function salvarXPNoBanco() {
    // ⭐ MUDANÇA: Envia o XP FINAL da fase, não a mudança
    const formData = new FormData();
    formData.append('nomeAluno', NOME_ALUNO);
    formData.append('fase', NUMERO_FASE);
    formData.append('xp', xpFaseAtual); // ✅ Envia o XP total da fase (0-10)

    console.log('📤 Salvando XP:', {
        aluno: NOME_ALUNO,
        fase: NUMERO_FASE,
        xp_final_fase: xpFaseAtual // ✅ Sempre entre 0-10
    });

    fetch('../mapa/salvar_xp.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('📥 Resposta XP:', data);
        
        if (data.sucesso) {
            console.log(`✅ Salvo! XP Fase ${NUMERO_FASE}: ${data.xp_fase}/10 | XP Total: ${data.xp_total}`);
        } else {
            console.error('❌ Erro:', data.mensagem);
        }
    })
    .catch(error => console.error('❌ Erro na requisição:', error));
}
// ============================================
// SALVAR ESTRELAS
// ============================================
function calcularEstrelas() {
    let estrelas = 0;
    
    if (xpFaseAtual >= 8) {
        estrelas = 3;
    } else if (xpFaseAtual >= 5) {
        estrelas = 2;
    } else if (xpFaseAtual >= 2) {
        estrelas = 1;
    }
    
    console.log(`⭐ Estrelas: ${estrelas} (XP fase: ${xpFaseAtual}/10)`);
    return estrelas;
}

function salvarEstrelasFase(estrelas) {
    const formData = new FormData();
    formData.append('nomeAluno', NOME_ALUNO);
    formData.append('fase', NUMERO_FASE);
    formData.append('estrelas', estrelas);

    console.log('⭐ Salvando estrelas:', estrelas);

    fetch('../mapa/salvar_estrelas_fase.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => console.log('⭐ Estrelas salvas:', data))
    .catch(error => console.error('❌ Erro:', error));
}

// ============================================
// LÓGICA DA QUESTÃO
// ============================================
function processAnswer() {
    if (jaRespondeu) return;

    const userAnswer = answerInput.value.trim().toLowerCase();
    
    // RESPOSTAS ACEITAS (ALTERE CONFORME SUA FASE)
    const acceptedAnswers = [
        "she is my teacher.",
        "she is my teacher",
    ].map(ans => ans.toLowerCase());

    let isCorrect = acceptedAnswers.includes(userAnswer);
    jaRespondeu = true;

    // Esconder botão enviar
    sendBtn.style.display = 'none';
    
    if (isCorrect) {
        feedback.textContent = "✔ Resposta correta!";
        feedback.style.color = "#388e3c";
        somAcerto.play(); // ⭐ Toca som de acerto
        giveXP(true);
    } else {
        const correctAnswer = "She is my teacher.";
        feedback.textContent = `✖ Resposta errada! O correto é: ${correctAnswer}`;
        feedback.style.color = "#b71c1c";
        somErro.play(); // ⭐ Toca som de erro
        giveXP(false);
    }

    // Desabilitar input
    answerInput.disabled = true;
    document.querySelector(".keyboard-icon").style.pointerEvents = "none";
    
    // Mostrar botão avançar
    nextBtn.style.display = 'block';

            // ⭐ SALVAR TUDO NA ORDEM CORRETA
        salvarProgressoDetalhado(isCorrect);  // ✅ ADICIONAR ESTA LINHA
        salvarXPNoBanco();
        salvarEstrelasFase(calcularEstrelas());

    // ⭐ SALVAR NO BANCO
    salvarXPNoBanco();
    const estrelas = calcularEstrelas();
    salvarEstrelasFase(estrelas);
}

// Adiciona o som ao botão "Avançar"
nextBtn.addEventListener("click", () => {
    playClickSound();
    avancar();
});

function avancar() {
    // ALTERE PARA A PRÓXIMA FASE
    const proximaFase = NUMERO_FASE + 1;
    if (proximaFase <= 10) {
        window.location.href = 'fase' + proximaFase + '.php';
    } else {
        window.location.href = '../mapa/fases.php';
    }
}

// ============================================
// EVENT LISTENERS
// ============================================
answerInput.addEventListener("keypress", function (event) {
    if (event.key === "Enter") {
        event.preventDefault();
        processAnswer();
    }
});

sendBtn.addEventListener("click", processAnswer);

document.querySelector(".vocabulario-btn").addEventListener("click", () => {
    document.getElementById("overlay").classList.add("show");
});


   // === DICIONÁRIO ===
const dictionaryOverlay = document.getElementById("dictionaryOverlay");
const dictionaryModal = document.getElementById("dictionaryModal");
const openDictionaryBtn = document.getElementById("openDictionaryBtn");

function openDictionary() { 
    playClickSound();
    dictionaryOverlay.classList.add("show"); 
    dictionaryModal.classList.add("show"); 
}

function closeDictionary() { dictionaryOverlay.classList.remove("show"); dictionaryModal.classList.remove("show"); }
window.closeDictionary = closeDictionary;

openDictionaryBtn.addEventListener("click", e => { e.stopPropagation(); openDictionary(); });
dictionaryOverlay.addEventListener("click", e => { if(e.target === dictionaryOverlay) closeDictionary(); });
document.addEventListener("keydown", e => { if(e.key === "Escape") closeDictionary(); });


// === POÇÃO ===
const pocaoOverlay = document.getElementById("pocaoOverlay");
const pocaoModal = document.getElementById("pocaoModal");
const openPocaoBtn = document.getElementById("openPocaoBtn");

function openPocao() { 
    playClickSound();
    pocaoOverlay.classList.add("show"); 
    pocaoModal.classList.add("show"); 
}
function closePocao() { pocaoOverlay.classList.remove("show"); pocaoModal.classList.remove("show"); }
window.closePocao = closePocao;

openPocaoBtn.addEventListener("click", e => { e.stopPropagation(); openPocao(); });
pocaoOverlay.addEventListener("click", e => { if(e.target === pocaoOverlay) closePocao(); });
document.addEventListener("keydown", e => { if(e.key === "Escape") closePocao(); });

// === BOTÃO SAIR - ABRIR MODAL ===
const sairBtn = document.getElementById("sairBtn");
const sairOverlay = document.getElementById("sairOverlay2");
const sairModal = document.getElementById("sairModal2");

sairBtn.addEventListener("click", () => {
    playClickSound();
    sairOverlay.classList.add("show");
    sairModal.classList.add("show");
    sairModal.src = "../atributos/sair.html";
});
// === FECHAR QUANDO CLICAR FORA ===
sairOverlay.addEventListener("click", () => {
  fecharTelaSair();
});

// === FUNÇÃO PARA FECHAR O MODAL ===
function fecharTelaSair() {
  sairOverlay.classList.remove("show");
  sairModal.classList.remove("show");
}

// === RECEBER EVENTO DO IFRAME (RETOMAR) ===
window.addEventListener("message", (event) => {
  if (event.data?.action === "retomarJogo") {
    fecharTelaSair();
  }
});
// ============================================// ============================================
// SOM DOS BOTÕES (ARQUIVO DE ÁUDIO)
// ============================================
const AudioContext = window.AudioContext || window.webkitAudioContext;
const audioContext = new AudioContext();

const clickAudio = document.getElementById("clickSound");

// conecta o áudio ao AudioContext
const track = audioContext.createMediaElementSource(clickAudio);
track.connect(audioContext.destination);

function playClickSound() {
    // necessário por causa das políticas do navegador
    if (audioContext.state === "suspended") {
        audioContext.resume();
    }

    clickAudio.currentTime = 0; // reinicia o som
    clickAudio.play();
}
    </script>
</body>
</html>