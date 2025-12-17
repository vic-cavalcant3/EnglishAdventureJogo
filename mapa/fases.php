<?php
require_once 'config.php';

verificarLogin();

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'] ?? $_SESSION['nome'] ?? 'Jogador';

// DEBUG: Verificar tabelas
error_log("🔍 Verificando tabelas para usuário: $usuario_id ($usuario_nome)");

// Verificar se a tabela fase_estrelas existe e tem dados
try {
    $table_check = $pdo->query("SHOW TABLES LIKE 'fase_estrelas'")->fetch();
    if ($table_check) {
        error_log("✅ Tabela fase_estrelas existe");
        
        // Verificar estrelas deste usuário
        $stmt = $pdo->prepare("SELECT fase, estrelas FROM fase_estrelas WHERE usuario_id = ?");
        $stmt->execute([$usuario_id]);
        $estrelas_usuario = $stmt->fetchAll();
        
        error_log("📊 Estrelas do usuário:");
        foreach ($estrelas_usuario as $estrela) {
            error_log("   Fase {$estrela['fase']}: {$estrela['estrelas']} estrelas");
        }
    } else {
        error_log("❌ Tabela fase_estrelas NÃO existe");
    }
} catch (Exception $e) {
    error_log("❌ Erro ao verificar tabelas: " . $e->getMessage());
}


$fases = [];
for ($i = 1; $i <= 4; $i++) {
    $desbloqueada = faseDesbloqueada($pdo, $usuario_id, $i);
    
    $fases[$i] = [
        'desbloqueada' => $desbloqueada,
        'estrelas' => obterEstrelasPorXP($pdo, $usuario_id, $i, $desbloqueada)
    ];
    
    error_log("🎮 Fase $i - Desbloqueada: " . ($fases[$i]['desbloqueada'] ? 'SIM' : 'NÃO') . ", Estrelas: " . $fases[$i]['estrelas']);
}

// ⭐ ADICIONAR AQUI: Verificar se tem cristal
$tem_cristal = verificarCristal($pdo, $usuario_id);

// Buscar data de conquista se tiver cristal
$data_conquista = null;
if ($tem_cristal) {
    $stmt = $pdo->prepare("
        SELECT data_conquista 
        FROM cristais_conquistados 
        WHERE usuario_id = ? AND cristal_tipo = 'cristal_replay'
    ");
    $stmt->execute([$usuario_id]);
    $cristal_data = $stmt->fetch();
    if ($cristal_data) {
        $data_conquista = date('d/m/Y', strtotime($cristal_data['data_conquista']));
    }
}

error_log("🔮 Cristal da Identidade: " . ($tem_cristal ? "SIM (conquistado em $data_conquista)" : "NÃO"));

$paths = [
    1 => '../Learning/historia/historia.html',
    2 => '../AsRunasDeIdentidade/fase1.php',
    3 => '../AFlorestaEscura/fase1.php',
    4 => '../EspelhosDeMidgard/fase1.php'
];

$coresFases = [
    1 => '#194D6F',
    2 => '#682B10', 
    3 => '#8B2B28',
    4 => '#1D5529'
];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
         <link rel="icon" type="image/png" href="../src/logo.png">
    <title>English Adventure </title>

    <style>

        /* ============================================
   INDICADOR DO CRISTAL DA IDENTIDADE
   ============================================ */

.cristal-badge-container {
    position: fixed;
    top: 80px;
    right: 30px;
    z-index: 999;
    animation: fadeInRight 0.8s ease-out;
}

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.cristal-badge {
    background: linear-gradient(135deg, rgba(147, 112, 219, 0.95) 0%, rgba(138, 43, 226, 0.95) 100%);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 8px 32px rgba(138, 43, 226, 0.4);
    transition: all 0.3s ease;
    cursor: pointer;
}

.cristal-badge:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 12px 40px rgba(138, 43, 226, 0.6);
}

.cristal-icon {
    width: 36px;
    height: 36px;
    animation: float 3s ease-in-out infinite, glow 2s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

@keyframes glow {
    0%, 100% { filter: drop-shadow(0 0 8px rgba(255, 215, 0, 0.6)); }
    50% { filter: drop-shadow(0 0 15px rgba(255, 215, 0, 1)); }
}

.cristal-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.cristal-title {
    font-size: 14px;
    font-weight: 700;
    color: #FFD700;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    letter-spacing: 0.5px;
}

.cristal-subtitle {
    font-size: 11px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.9);
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
}

.cristal-date {
    font-size: 10px;
    font-weight: 400;
    color: rgba(255, 255, 255, 0.7);
    font-style: italic;
}

/* Badge quando NÃO tem cristal */
.cristal-badge.locked {
    background: linear-gradient(135deg, rgba(120, 120, 120, 0.85) 0%, rgba(80, 80, 80, 0.85) 100%);
    border: 2px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
}

.cristal-badge.locked:hover {
    transform: none;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
    cursor: default;
}

.cristal-badge.locked .cristal-icon {
    filter: grayscale(100%) opacity(0.5);
    animation: none;
}

.cristal-badge.locked .cristal-title {
    color: rgba(255, 255, 255, 0.6);
}

.cristal-badge.locked .cristal-subtitle {
    color: rgba(255, 255, 255, 0.5);
}

/* Tooltip */
.cristal-tooltip {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    background: rgba(40, 40, 40, 0.95);
    color: white;
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 12px;
    line-height: 1.5;
    min-width: 250px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease, transform 0.3s ease;
    transform: translateY(-10px);
    z-index: 1000;
}

.cristal-tooltip::before {
    content: '';
    position: absolute;
    top: -6px;
    right: 20px;
    width: 12px;
    height: 12px;
    background: rgba(40, 40, 40, 0.95);
    transform: rotate(45deg);
}

.cristal-badge:hover .cristal-tooltip {
    opacity: 1;
    transform: translateY(0);
}

.cristal-tooltip strong {
    color: #FFD700;
}

/* ============================================
   RESPONSIVIDADE DO CRISTAL BADGE
   ============================================ */

/* Tablets (768px - 1024px) */
@media (max-width: 1024px) {
    .cristal-badge-container {
        top: 70px;
        right: 20px;
    }

    .cristal-badge {
        padding: 10px 16px;
    }

    .cristal-icon {
        width: 32px;
        height: 32px;
    }

    .cristal-title {
        font-size: 13px;
    }

    .cristal-subtitle {
        font-size: 10px;
    }

    .cristal-date {
        font-size: 9px;
    }
}

/* Smartphones landscape (641px - 767px) */
@media (max-width: 767px) {
    .cristal-badge-container {
        top: 70px;
        right: 50%;
        transform: translateX(50%);
    }

    .cristal-badge {
        padding: 8px 14px;
        gap: 10px;
    }

    .cristal-icon {
        width: 28px;
        height: 28px;
    }

    .cristal-title {
        font-size: 12px;
    }

    .cristal-subtitle {
        font-size: 9px;
    }

    .cristal-date {
        font-size: 8px;
    }

    .cristal-tooltip {
        min-width: 200px;
        font-size: 11px;
        right: 50%;
        transform: translateX(50%) translateY(-10px);
    }

    .cristal-badge:hover .cristal-tooltip {
        transform: translateX(50%) translateY(0);
    }

    .cristal-tooltip::before {
        right: calc(50% - 6px);
    }
}

/* Smartphones portrait (320px - 640px) */
@media (max-width: 640px) {
    .cristal-badge-container {
        top: 65px;
    }

    .cristal-badge {
        padding: 8px 12px;
        gap: 8px;
        border-radius: 15px;
    }

    .cristal-icon {
        width: 26px;
        height: 26px;
    }

    .cristal-title {
        font-size: 11px;
    }

    .cristal-subtitle {
        font-size: 9px;
    }

    .cristal-date {
        display: none; /* Esconde a data em telas muito pequenas */
    }

    .cristal-tooltip {
        min-width: 180px;
        font-size: 10px;
        padding: 10px 12px;
    }
}

/* Smartphones muito pequenos (< 375px) */
@media (max-width: 375px) {
    .cristal-badge-container {
        top: 60px;
        right: 10px;
        left: 10px;
        transform: none;
    }

    .cristal-badge {
        padding: 6px 10px;
        gap: 8px;
        justify-content: center;
    }

    .cristal-icon {
        width: 24px;
        height: 24px;
    }

    .cristal-info {
        gap: 1px;
    }

    .cristal-title {
        font-size: 10px;
    }

    .cristal-subtitle {
        font-size: 8px;
    }

    .cristal-tooltip {
        min-width: 160px;
        font-size: 9px;
        padding: 8px 10px;
        left: 0;
        right: 0;
        transform: translateY(-10px);
    }

    .cristal-badge:hover .cristal-tooltip {
        transform: translateY(0);
    }

    .cristal-tooltip::before {
        left: 50%;
        right: auto;
        transform: translateX(-50%) rotate(45deg);
    }
}

/* Landscape mode */
@media screen and (max-height: 500px) and (orientation: landscape) {
    .cristal-badge-container {
        top: 55px;
        right: 15px;
        transform: none;
    }

    .cristal-badge {
        padding: 6px 12px;
        gap: 8px;
    }

    .cristal-icon {
        width: 24px;
        height: 24px;
    }

    .cristal-title {
        font-size: 10px;
    }

    .cristal-subtitle {
        font-size: 9px;
    }

    .cristal-date {
        display: none;
    }
}
/* ----- TRANSIÇÃO ENTRE PÁGINAS ----- */

.fade-page {
    opacity: 0;
    transition: opacity 0.6s ease-in-out;
}

.fade-page.show {
    opacity: 1;
}



        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html,
        body {
            height: 100%;
            overflow: hidden;
          

        }

      
   

        .page-container {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            position: relative;
            background-image: url('../src/imgs/fases.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* HEADER MODERNIZADO */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 24px;
            color: #fff;
            height: 60px;
            width: 100%;
            z-index: 1000;
            position: relative;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
           
        }

        .page-title {
            font-size: 1.8em;
            font-weight: 600;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            color: #FFFFFF;
            letter-spacing: 0.5px;
        }

        .left-icon-container {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .left-icon-container:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .left-icon-container img {
            width: 20px;
            height: 20px;
            filter: brightness(0) invert(1);
        }

        .user-profile-container {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 25px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
        }

        .user-profile-container:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #7C604F;
            font-size: 1em;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .user-name {
            font-size: 0.95em;
            font-weight: 500;
            color: #FFFFFF;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            max-width: 120px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Alternativa mais minimalista */
        .user-profile-minimal {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;

            border-radius: 20px;
            backdrop-filter: blur(8px);
            
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
        }

        .user-profile-minimal:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .user-avatar-minimal {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #7C604F;
            font-size: 0.9em;
            border: 2px solid rgba(255, 255, 255, 0.4);
        }

        .user-name-minimal {
            font-size: 0.9em;
            font-weight: 500;
            color: #FFFFFF;
        }

        /* Alternativa com ícone */
        .user-profile-icon {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
        }

        .user-profile-icon:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-1px);
        }

        .user-icon {
            width: 20px;
            height: 20px;
            filter: brightness(0) invert(1);
            opacity: 0.9;
        }

        .user-name-icon {
            font-size: 0.9em;
            font-weight: 500;
            color: #FFFFFF;
        }

        /* Resto do CSS permanece igual */
        .content-area {
            flex-grow: 1;
            position: relative;
            width: 100%;
        }

        .map-frame-reference {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 65vh;
            height: 65vh;
            max-width: 700px;
            max-height: 700px;
        }

        .phase-marker {
            width: 86px;
            height: 86px;
            position: absolute;
            border-radius: 50%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            z-index: 20;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid rgba(0, 0, 0, 1);
        }

        .phase-marker:hover:not(.locked) {
            transform: scale(1.1);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4);
        }

        .phase-marker.locked {
            background-image: url(../src/imgs/cadeadofase01.png);
            z-index: 50px;
            cursor: not-allowed;
            filter: grayscale(50%);
        }

        .phase-number {
            color: #194D6F;
            font-size: 2.5em;
            font-weight: 600;
        }

        .stars-container {
            position: absolute;
            bottom: 55px;
            left: 52%;
            transform: translateX(-50%);
            display: flex;
        }

        .stars-container .star:nth-child(1) {
            transform: translateY(6px);
        }

        .stars-container .star:nth-child(2) {
            transform: translateY(0);
        }

        .stars-container .star:nth-child(3) {
            transform: translateY(6px);
        }

        .stars-container .star:only-child {
            transform: translateY(2px);
        }

        .star {
            width: 35px;
            height: 35px;
            margin: 0 -4px;
            position: relative;
            bottom: 20px;
            font-size: 14px;
            color: #FFD700;
            text-shadow: 0 0 3px rgba(0, 0, 0, 0.8);
        }

        .marker-1 {
            border: #000 solid 1px;
            bottom: 55%;
            right: 8.5%;
            background-color: #6EACE7;
        }

        .marker-2 {
            color: #682B10;
            border: #000 solid 1px;
            bottom: 37%;
            left: 44.8%;
            background-color: #C6521E;
        }

        .marker-3 {
            border: #000 solid 1px;
            bottom: 7%;
            left: 46.2%;
            background-color: #FD716C;
        }

        .marker-4 {
            border: #000 solid 1px;
            bottom: 7.9%;
            left: 5.7%;
            background-color: #49A55D;
        }

        .lock-overlay {
            position: absolute;
            top: 20%;
            left: 10%;
            width: 80%;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lock-icon img {
            width: 80px;
            height: 80px;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background-image: url('../src/imgs/pergaminho.png');
            background-size: cover;
            background-position: center;
            padding: 60px 80px;
            border-radius: 20px;
            text-align: center;
            max-width: 500px;
            position: relative;
        }

        .modal-content h2 {
            font-size: 2em;
            color: #3d2817;
            margin-bottom: 20px;
        }

        .modal-content p {
            font-size: 1.1em;
            color: #3d2817;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .modal-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .modal-btn {
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1em;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .modal-btn:hover {
            transform: scale(1.05);
        }

        .btn-sim {
            background-color: #4a3326;
            color: white;
        }

        .btn-retomar {
            background-color: transparent;
            color: #4a3326;
            border: 2px solid #4a3326;
        }

        .phase-marker.locked {
            background-color: rgba(120, 120, 120, 0.6) !important;
            border-color: #3a3a3a !important;
        }

        @media (max-width: 1024px) {
            .map-frame-reference {
                width: 80vw;
                height: 80vw;
            }

            .phase-marker {
                width: 90px;
                height: 90px;
            }

            .phase-number {
                font-size: 2em;
            }
        }

        @media (max-width: 600px) {
            .top-bar {
                padding: 10px 16px;
                height: 60px;
            }

            .page-title {
                font-size: 1.4em;
            }

            .user-name {
                max-width: 80px;
                font-size: 0.85em;
            }

            .user-avatar {
                width: 30px;
                height: 30px;
                font-size: 0.85em;
            }

            .map-frame-reference {
                width: 90vw;
                height: 90vw;
            }

            .phase-marker {
                width: 70px;
                height: 70px;
            }

            .phase-number {
                font-size: 1.5em;
            }
        }
        /* ============================================
   RESPONSIVIDADE - LAYOUT DAS FASES
   ============================================ */

/* Tablets e telas médias (768px - 1024px) */
@media (max-width: 1024px) {
    .map-frame-reference {
        width: 80vw;
        height: 80vw;
        max-width: 600px;
        max-height: 600px;
    }

    .phase-marker {
        width: 80px;
        height: 80px;
    }

    .phase-number {
        font-size: 2.2em;
    }

    .star {
        width: 30px;
        height: 30px;
    }
}

/* Smartphones e tablets pequenos (481px - 767px) - FILA INDIANA */
@media (max-width: 767px) {
    .content-area {
        overflow-y: auto;
        overflow-x: hidden;
        padding: 20px 0;
    }

    .map-frame-reference {
        position: relative;
        top: auto;
        left: auto;
        transform: none;
        width: 100%;
        height: auto;
        max-width: 100%;
        max-height: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 30px;
        padding: 20px 0;
    }

    /* Resetar posições absolutas e organizar em fila */
    .phase-marker {
        position: relative !important;
        bottom: auto !important;
        left: auto !important;
        right: auto !important;
        top: auto !important;
        width: 100px;
        height: 100px;
        margin: 0 auto;
    }

    /* Ordem numérica correta */
    .marker-1 { order: 1; }
    .marker-2 { order: 2; }
    .marker-3 { order: 3; }
    .marker-4 { order: 4; }

    .phase-number {
        font-size: 2.5em;
    }

    .stars-container {
        bottom: 65px;
        left: 50%;
    }

    .star {
        width: 32px;
        height: 32px;
    }

    .lock-overlay {
        top: 15%;
        left: 10%;
        width: 80%;
    }

    .lock-icon img {
        width: 70px;
        height: 70px;
    }

    /* Ajustar header */
    .top-bar {
        padding: 10px 20px;
        height: 60px;
    }

    .page-title {
        font-size: 1.3em;
    }

    .user-name-minimal {
        font-size: 0.85em;
    }

    .user-avatar-minimal {
        width: 30px;
        height: 30px;
        font-size: 0.85em;
    }

    .left-icon-container {
        width: 40px;
        height: 40px;
    }

    .left-icon-container img {
        width: 18px;
        height: 18px;
    }
}

/* Smartphones portrait (320px - 480px) */
@media (max-width: 480px) {
    .content-area {
        padding: 15px 0;
    }

    .map-frame-reference {
        gap: 25px;
        padding: 15px 0;
    }

    .phase-marker {
        width: 90px;
        height: 90px;
    }

    .phase-number {
        font-size: 2.2em;
    }

    .stars-container {
        bottom: 60px;
    }

    .star {
        width: 28px;
        height: 28px;
        margin: 0 -5px;
    }

    .lock-icon img {
        width: 60px;
        height: 60px;
    }

    /* Header menor */
    .top-bar {
        padding: 8px 15px;
        height: 55px;
    }

    .page-title {
        font-size: 1.1em;
    }

    .user-profile-minimal {
        padding: 6px 12px;
        gap: 6px;
    }

    .user-avatar-minimal {
        width: 28px;
        height: 28px;
        font-size: 0.8em;
    }

    .user-name-minimal {
        font-size: 0.8em;
        max-width: 70px;
    }

    .left-icon-container {
        width: 38px;
        height: 38px;
    }

    .left-icon-container img {
        width: 16px;
        height: 16px;
    }

    /* Modal responsivo */
    .modal-content {
        padding: 40px 30px;
        max-width: 90%;
        margin: 0 15px;
    }

    .modal-content h2 {
        font-size: 1.5em;
        margin-bottom: 15px;
    }

    .modal-content p {
        font-size: 0.95em;
        margin-bottom: 20px;
    }

    .modal-buttons {
        flex-direction: column;
        gap: 12px;
    }

    .modal-btn {
        width: 100%;
        padding: 12px 20px;
        font-size: 0.9em;
    }
}

/* Telas muito pequenas (< 360px) */
@media (max-width: 360px) {
    .map-frame-reference {
        gap: 20px;
        padding: 10px 0;
    }

    .phase-marker {
        width: 80px;
        height: 80px;
    }

    .phase-number {
        font-size: 2em;
    }

    .stars-container {
        bottom: 55px;
    }

    .star {
        width: 25px;
        height: 25px;
        margin: 0 -6px;
    }

    .lock-icon img {
        width: 50px;
        height: 50px;
    }

    .top-bar {
        padding: 8px 12px;
        height: 50px;
    }

    .page-title {
        font-size: 1em;
    }

    .user-profile-minimal {
        padding: 5px 10px;
    }

    .user-avatar-minimal {
        width: 26px;
        height: 26px;
        font-size: 0.75em;
    }

    .user-name-minimal {
        font-size: 0.75em;
        max-width: 60px;
    }

    .left-icon-container {
        width: 35px;
        height: 35px;
    }

    .modal-content {
        padding: 30px 20px;
    }

    .modal-content h2 {
        font-size: 1.3em;
    }

    .modal-content p {
        font-size: 0.85em;
    }
}

/* Landscape mode para smartphones */
@media screen and (max-height: 500px) and (orientation: landscape) {
    .content-area {
        padding: 10px 0;
    }

    .map-frame-reference {
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        max-width: 90%;
        margin: 0 auto;
    }

    .phase-marker {
        width: 70px;
        height: 70px;
    }

    .phase-number {
        font-size: 1.8em;
    }

    .stars-container {
        bottom: 50px;
    }

    .star {
        width: 22px;
        height: 22px;
    }

    .top-bar {
        height: 50px;
        padding: 8px 15px;
    }

    .page-title {
        font-size: 1em;
    }
}

/* Ajuste específico para não quebrar o layout em desktop */
@media (min-width: 768px) {
    .phase-marker {
        position: absolute;
    }
}
/* ============================================
   HEADER SUPER RESPONSIVO
   ============================================ */

/* HEADER BASE - Desktop */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 24px;
    color: #fff;
    height: 60px;
    width: 100%;
    z-index: 1000;
    position: relative;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
}

.page-title {
    font-size: 1.8em;
    font-weight: 600;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    color: #FFFFFF;
    letter-spacing: 0.5px;
    white-space: nowrap;
    max-width: 50%;
    overflow: hidden;
    text-overflow: ellipsis;
}

.left-icon-container {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    flex-shrink: 0;
}

.left-icon-container:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.left-icon-container img {
    width: 20px;
    height: 20px;
    filter: brightness(0) invert(1);
}

.user-profile-minimal {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 20px;
    backdrop-filter: blur(8px);
    transition: all 0.3s ease;
    cursor: pointer;
    text-decoration: none;
    flex-shrink: 0;
}

.user-profile-minimal:hover {
    background: rgba(255, 255, 255, 0.2);
}

.user-avatar-minimal {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: #7C604F;
    font-size: 0.9em;
    border: 2px solid rgba(255, 255, 255, 0.4);
    flex-shrink: 0;
}

.user-name-minimal {
    font-size: 0.9em;
    font-weight: 500;
    color: #FFFFFF;
    white-space: nowrap;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* ============================================
   RESPONSIVIDADE DO HEADER
   ============================================ */

/* Tablets grandes (1025px - 1200px) */
@media (max-width: 1200px) {
    .page-title {
        font-size: 1.6em;
        max-width: 45%;
    }

    .user-name-minimal {
        max-width: 100px;
    }
}

/* Tablets médios (768px - 1024px) */
@media (max-width: 1024px) {
    .top-bar {
        padding: 10px 20px;
        height: 58px;
    }

    .page-title {
        font-size: 1.5em;
        max-width: 45%;
        letter-spacing: 0.3px;
    }

    .left-icon-container {
        width: 42px;
        height: 42px;
    }

    .left-icon-container img {
        width: 19px;
        height: 19px;
    }

    .user-profile-minimal {
        padding: 7px 14px;
        gap: 7px;
    }

    .user-avatar-minimal {
        width: 30px;
        height: 30px;
        font-size: 0.85em;
    }

    .user-name-minimal {
        font-size: 0.88em;
        max-width: 90px;
    }
}

/* Tablets pequenos e smartphones landscape (641px - 767px) */
@media (max-width: 767px) {
    .top-bar {
        padding: 10px 16px;
        height: 56px;
    }

    .page-title {
        font-size: 1.3em;
        max-width: 40%;
    }

    .left-icon-container {
        width: 40px;
        height: 40px;
        border-radius: 10px;
    }

    .left-icon-container img {
        width: 18px;
        height: 18px;
    }

    .user-profile-minimal {
        padding: 6px 12px;
        gap: 6px;
    }

    .user-avatar-minimal {
        width: 28px;
        height: 28px;
        font-size: 0.8em;
        border-width: 1.5px;
    }

    .user-name-minimal {
        font-size: 0.85em;
        max-width: 80px;
    }
}

/* Smartphones médios (481px - 640px) */
@media (max-width: 640px) {
    .top-bar {
        padding: 8px 14px;
        height: 54px;
    }

    .page-title {
        font-size: 1.15em;
        max-width: 38%;
    }

    .left-icon-container {
        width: 38px;
        height: 38px;
    }

    .left-icon-container img {
        width: 17px;
        height: 17px;
    }

    .user-profile-minimal {
        padding: 5px 10px;
        gap: 5px;
    }

    .user-avatar-minimal {
        width: 26px;
        height: 26px;
        font-size: 0.75em;
    }

    .user-name-minimal {
        font-size: 0.8em;
        max-width: 70px;
    }
}

/* Smartphones pequenos (376px - 480px) */
@media (max-width: 480px) {
    .top-bar {
        padding: 8px 12px;
        height: 52px;
    }

    .page-title {
        font-size: 1.05em;
        max-width: 35%;
        letter-spacing: 0;
    }

    .left-icon-container {
        width: 36px;
        height: 36px;
        border-radius: 9px;
    }

    .left-icon-container img {
        width: 16px;
        height: 16px;
    }

    .user-profile-minimal {
        padding: 5px 9px;
        gap: 4px;
    }

    .user-avatar-minimal {
        width: 25px;
        height: 25px;
        font-size: 0.72em;
    }

    .user-name-minimal {
        font-size: 0.78em;
        max-width: 60px;
    }
}

/* Smartphones muito pequenos (320px - 375px) */
@media (max-width: 375px) {
    .top-bar {
        padding: 6px 10px;
        height: 50px;
    }

    .page-title {
        font-size: 0.95em;
        max-width: 32%;
    }

    .left-icon-container {
        width: 34px;
        height: 34px;
        border-radius: 8px;
    }

    .left-icon-container img {
        width: 15px;
        height: 15px;
    }

    .user-profile-minimal {
        padding: 4px 8px;
        gap: 4px;
        border-radius: 18px;
    }

    .user-avatar-minimal {
        width: 24px;
        height: 24px;
        font-size: 0.7em;
    }

    .user-name-minimal {
        font-size: 0.75em;
        max-width: 55px;
    }
}

/* Telas extra pequenas (< 320px) */
@media (max-width: 320px) {
    .top-bar {
        padding: 6px 8px;
        height: 48px;
    }

    .page-title {
        font-size: 0.85em;
        max-width: 30%;
    }

    .left-icon-container {
        width: 32px;
        height: 32px;
    }

    .left-icon-container img {
        width: 14px;
        height: 14px;
    }

    .user-profile-minimal {
        padding: 4px 7px;
        gap: 3px;
    }

    .user-avatar-minimal {
        width: 22px;
        height: 22px;
        font-size: 0.68em;
    }

    .user-name-minimal {
        font-size: 0.7em;
        max-width: 50px;
    }
}

/* Modo landscape para smartphones */
@media screen and (max-height: 500px) and (orientation: landscape) {
    .top-bar {
        height: 48px;
        padding: 6px 12px;
    }

    .page-title {
        font-size: 1em;
    }

    .left-icon-container {
        width: 34px;
        height: 34px;
    }

    .left-icon-container img {
        width: 15px;
        height: 15px;
    }

    .user-profile-minimal {
        padding: 4px 8px;
        gap: 4px;
    }

    .user-avatar-minimal {
        width: 24px;
        height: 24px;
        font-size: 0.7em;
    }

    .user-name-minimal {
        font-size: 0.75em;
        max-width: 60px;
    }
}

/* Ajuste para evitar sobreposição de elementos */
@media (max-width: 500px) {
    .page-title {
        position: relative;
        left: auto;
        transform: none;
        flex-grow: 1;
        text-align: center;
        margin: 0 10px;
    }

    .top-bar {
        display: grid;
        grid-template-columns: auto 1fr auto;
        gap: 8px;
    }
}

/* Versão ultra compacta para telas muito estreitas */
@media (max-width: 380px) {
    /* Esconder nome do usuário e mostrar apenas avatar */
    .user-name-minimal {
        display: none;
    }

    .user-profile-minimal {
        padding: 5px;
        min-width: 34px;
    }

    .page-title {
        font-size: 0.9em;
        max-width: none;
    }
}
    </style>
</head>

<body class="fade-page">
    <div class="page-container">

        <header class="top-bar">
            <a href="../home/inicialcomconta.php" class="left-icon-container">
                <img src="../src/imgs/botaoVoltar.png" alt="Voltar">
            </a>

            <h1 class="page-title">Comece a jogar</h1>


<!-- ⭐ INDICADOR DO CRISTAL DA IDENTIDADE -->
<div class="cristal-badge-container">
    <div class="cristal-badge <?php echo !$tem_cristal ? 'locked' : ''; ?>">
        <img src="../src/imgs/cristalzinho.png" alt="Cristal" class="cristal-icon">
        <div class="cristal-info">
            <?php if ($tem_cristal): ?>
                <div class="cristal-title">CRISTAL DA IDENTIDADE</div>
                <div class="cristal-subtitle">✓ Conquistado</div>
                <?php if ($data_conquista): ?>
                    <div class="cristal-date">em <?php echo $data_conquista; ?></div>
                <?php endif; ?>
            <?php else: ?>
                <div class="cristal-title">CRISTAL DA IDENTIDADE</div>
                <div class="cristal-subtitle">🔒 Bloqueado</div>
            <?php endif; ?>
        </div>
        
        <!-- Tooltip com informações -->
        <div class="cristal-tooltip">
            <?php if ($tem_cristal): ?>
                <strong>Parabéns!</strong><br>
                Você possui o Cristal da Identidade e pode <strong>rejogar todas as fases</strong> quantas vezes quiser!
            <?php else: ?>
                <strong>Como desbloquear:</strong><br>
                Complete todas as 10 fases do <strong>Jogo 4 (Espelhos de Midgard)</strong> para conquistar o cristal e poder rejogar todas as fases!
            <?php endif; ?>
        </div>
    </div>
</div>
            
         <a href="" class="user-profile-minimal">
                <div class="user-avatar-minimal">
                    <?php echo strtoupper(substr($usuario_nome, 0, 1)); ?>
                </div>
                <span class="user-name-minimal"><?php echo htmlspecialchars($usuario_nome); ?></span>
            </a>  
            


        </header>



        <main class="content-area">
            <div class="map-frame-reference">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                <a href="<?php echo $fases[$i]['desbloqueada'] ? $paths[$i] : 'javascript:void(0)'; ?>"
                    class="phase-marker marker-<?php echo $i; ?> <?php echo !$fases[$i]['desbloqueada'] ? 'locked' : ''; ?>"
                    <?php if (!$fases[$i]['desbloqueada']): ?>
                    onclick="event.preventDefault(); alert('Complete a fase anterior para desbloquear esta fase!');"
                    <?php endif; ?>>


                    <?php if ($fases[$i]['estrelas'] > 0): ?>
                    <div class="stars-container">
                        <?php for ($s = 0; $s < min($fases[$i]['estrelas'], 3); $s++): ?>
                        <img src="../src/imgs/star.png" class="star" alt="">
                        <?php endfor; ?>
                    </div>
                    <?php endif; ?>

                    <span class="phase-number" style="color: <?php echo $coresFases[$i]; ?>;">
                        <?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>
                    </span>

                    <?php if (!$fases[$i]['desbloqueada']): ?>
                    <div class="lock-overlay">
                        <div class="lock-icon">
                            <img src="../src/imgs/cadeadofase01.png" alt="">
                        </div>
                    </div>
                    <?php endif; ?>
                </a>
                <?php endfor; ?>
            </div>
        </main>

    </div>

    <div class="modal-overlay" id="modalSaida">
        <div class="modal-content">
            <h2>Atenção!!</h2>
            <p>Ao abandonar a partida, você não receberá a recompensa final. Você tem certeza que deseja parar de jogar?
            </p>
            <div class="modal-buttons">
                <button class="modal-btn btn-sim" onclick="sairJogo()">SIM</button>
                <button class="modal-btn btn-retomar" onclick="fecharModal()">DESEJO RETOMAR AO JOGO</button>
            </div>
        </div>
    </div>

    <script>
        
// Animação ao ENTRAR na página
document.addEventListener("DOMContentLoaded", () => {
    document.body.classList.add("show");
});

// Animação ao SAIR da página
document.querySelectorAll("a").forEach(link => {
    const url = link.getAttribute("href");

    // Ignorar links que não navegam
    if (!url || url.startsWith("javascript")) return;

    link.addEventListener("click", (e) => {
        e.preventDefault();
        document.body.classList.remove("show"); // fade out

        setTimeout(() => {
            window.location.href = url;
        }, 500); // tempo do fade-out
    });
});


        function fecharModal() {
            document.getElementById('modalSaida').classList.remove('active');
        }

        function sairJogo() {
            window.location.href = '../paginicial/menu.php';
        }

        window.addEventListener('beforeunload', function (e) {
            const estaNaFase = window.location.pathname.includes('fase') &&
                !window.location.pathname.includes('fases.php');

            if (estaNaFase) {
                e.preventDefault();
                e.returnValue = 'Você tem certeza que deseja sair? Seu progresso pode ser perdido.';
                return e.returnValue;
            }
        });
    </script>
</body>

</html>