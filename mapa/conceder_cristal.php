<?php
require_once 'config.php';

header('Content-Type: application/json');

// Log de início
error_log("=== INÍCIO: conceder_cristal.php ===");
error_log("POST recebido: " . print_r($_POST, true));
error_log("SESSION: " . print_r($_SESSION, true));

// Tentar pegar usuario_id de várias formas
$usuario_id = $_POST['usuario_id'] ?? $_SESSION['usuario_id'] ?? $_SESSION['id'] ?? null;

error_log("Usuario ID detectado: $usuario_id");

if (!$usuario_id) {
    error_log("❌ Nenhum usuario_id encontrado");
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Usuário não identificado',
        'debug' => [
            'post' => $_POST,
            'session_id' => $_SESSION['id'] ?? 'não definido',
            'session_usuario_id' => $_SESSION['usuario_id'] ?? 'não definido'
        ]
    ]);
    exit;
}

try {
    // Tentar conceder o cristal
    error_log("🎯 Chamando concederCristal() para usuario $usuario_id");
    
    $sucesso = concederCristal($pdo, $usuario_id);
    
    if ($sucesso) {
        // Verificar se realmente salvou
        $stmt = $pdo->prepare("
            SELECT * FROM cristais_conquistados 
            WHERE usuario_id = ? AND cristal_tipo = 'cristal_replay'
        ");
        $stmt->execute([$usuario_id]);
        $cristal = $stmt->fetch();
        
        if ($cristal) {
            error_log("✅ SUCESSO TOTAL! Cristal confirmado no banco");
            echo json_encode([
                'sucesso' => true,
                'mensagem' => 'Cristal da Identidade conquistado! 🏆',
                'cristal' => $cristal
            ]);
        } else {
            error_log("⚠️ Função retornou true mas cristal não encontrado no banco");
            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'Cristal não confirmado no banco'
            ]);
        }
    } else {
        error_log("❌ Função concederCristal() retornou false");
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Erro ao conceder cristal'
        ]);
    }
} catch (Exception $e) {
    error_log("❌ EXCEÇÃO: " . $e->getMessage());
    error_log("   Stack: " . $e->getTraceAsString());
    
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro: ' . $e->getMessage(),
        'stack' => $e->getTraceAsString()
    ]);
}

error_log("=== FIM: conceder_cristal.php ===");
?>