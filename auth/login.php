<?php
session_start();
// Configuração do banco de dados
$host = 'localhost';
$dbname = 'englishadventure';
$username = 'root';
$password = '';

$erro = '';
$sucesso = '';

// Processar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    
    if (empty($email) || empty($senha)) {
        $erro = "Por favor, preencha todos os campos.";
    } else {
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Buscar usuário por email - CORRIGIDO: sehha em vez de senha
            $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($usuario) {
                // Verificar senha
                if (password_verify($senha, $usuario['senha'])) {
                    // Login bem-sucedido
                    $_SESSION['id'] = $usuario['id'];
                    $_SESSION['nome'] = $usuario['nome'];
                    $_SESSION['email'] = $email;
                    
                    header('Location: ../home/inicialcomconta.php');
                    exit();
                } else {
                    $erro = "Email ou senha incorretos.";
                }
            } else {
                $erro = "Email ou senha incorretos.";
            }
        } catch(PDOException $e) {
            $erro = "Erro ao conectar ao banco de dados: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../AsRunasDeIdentidade/imgs/logo.png">
    <title>English Adventure</title>

    <style>
      /* =========================
   VARIÁVEIS
========================= */
:root {
    --cor-principal: #562617;
    --cor-secundaria: #60403c;
    --cor-fundo-card: rgba(255, 255, 255, 0.3);
    --cor-texto-principal: #562617;
    --cor-texto-titulos: #562617;
    --cor-criar-borda: #562617;
    --cor-botao-criar: #F78070;
    --cor-input-borda: #ccc;
}

/* =========================
   RESET
========================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* =========================
   ANIMAÇÕES
========================= */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
}

/* =========================
   BODY
========================= */
body {
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;

    background-image: url(../src/imgs/barcoNOrio.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center bottom;

    animation: fadeIn 0.5s ease-in-out;
    padding: 20px;
}

/* =========================
   BOTÃO VOLTAR
========================= */
.botao-voltar-personalizado {
    position: absolute;
    top: 15px;
    left: 15px;

    display: flex;
    align-items: center;
    justify-content: center;

    text-decoration: none;
}

.icone-voltar-img {
    width: 22px;
    height: 22px;
}

/* =========================
   CONTAINER PRINCIPAL
========================= */
.main-container {
   
    width: 100%;
    max-width: 1200px;

    display: flex;
    flex-direction: column;
    align-items: flex-end;
    justify-content: center;

    padding-right: 8%;
}

/* =========================
   TÍTULO E TEXTO
========================= */
.card-title {
    font-size: 2.5rem;
    color: var(--cor-texto-titulos);
    font-weight: 700;
    max-width: 450px;
   margin-right: 9%;
}

.greeting-description {
    font-size: 1.1rem;
    color: var(--cor-texto-principal);
    font-weight: 700;

    max-width: 480px;
    margin-bottom: 30px;
}

/* =========================
   CARD
========================= */
 
.signup-card {
    width: 100%;
    max-width: 650px;

    transform: translateX(120px); /* 👉 joga só o card pra direita */
 box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 40px;
    border-radius: 15px;
    background: var(--cor-fundo-card);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
}

/* =========================
   MENSAGENS
========================= */
.mensagem-erro,
.mensagem-sucesso {
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    text-align: center;
    font-size: 0.9rem;
}

.mensagem-erro {
    background: #f8d7da;
    color: #721c24;
}

.mensagem-sucesso {
    background: #d4edda;
    color: #155724;
}

/* =========================
   INPUTS
========================= */
.input-group {
    margin-bottom: 20px;
    position: relative;
}

.input-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
}

.input-group input {
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid var(--cor-input-borda);
    font-size: 1rem;
}

/* =========================
   OLHO SENHA
========================= */
.password-toggle {
    position: absolute;
    right: 12px;
    top: 52px;
    background: none;
    border: none;
    cursor: pointer;
}

.password-toggle img {
    width: 20px;
}

/* =========================
   LINKS
========================= */
.forgot-password-link,
.signup-link {
    display: block;
    margin-top: 15px;
    text-align: center;
    color: var(--cor-principal);
    font-weight: 500;
}

/* =========================
   BOTÃO ENTRAR
========================= */
.btn-enter {
    width: 100%;
    padding: 15px;
    margin-top: 25px;

    border-radius: 8px;
    border: 2px solid var(--cor-criar-borda);

    background: var(--cor-botao-criar);
    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
}

/* =========================
   RESPONSIVO
========================= */
@media (max-width: 900px) {
    .main-container {
        align-items: center;
        padding-right: 0;
    }

    .signup-card {
        transform: translateX(0); /* volta pro meio */
    }

    .card-title,
    .greeting-description {
        text-align: center;
        margin-right: 0;
    }
}

@media (max-width: 480px) {
    .signup-card {
        padding: 25px;
        transform: none;        /* remove qualquer deslocamento */
        margin: 0 auto;         /* garante centro */
    }

    .card-title {
        font-size: 2rem;
        text-align: center;
    }
}


    </style>
</head>
<body>
    
    <a href="../index.php" class="botao-voltar-personalizado">
        <img src="../src/imgs/botaoVoltar.png" alt="Voltar" class="icone-voltar-img">
    </a>

    <div class="main-container">
        
        <h2 class="card-title">Olá de novo!</h2>
        <p class="greeting-description">Coloque seus dados para começarmos a aventura juntos!</p>

        <div class="signup-card">
            <?php if ($erro): ?>
                <div class="mensagem-erro"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['mensagem_sucesso'])): ?>
                <div class="mensagem-sucesso"><?php echo htmlspecialchars($_SESSION['mensagem_sucesso']); unset($_SESSION['mensagem_sucesso']); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="input-group">
                    <label for="email">Digite o email</label>
                    <input type="email" id="email" name="email" placeholder="" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="input-group">
                    <label for="senha">Digite a senha</label>
                    <input type="password" id="senha" name="senha" placeholder="" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('senha')">
                        <img src="../src/imgs/fluent_eye-off-16-regular.png" alt="Mostrar senha" id="senha-icon">
                    </button>
                </div>
                
                <a href="redefinirsenha.php" class="forgot-password-link">Esqueci a senha</a>
                
                <button type="submit" class="btn-enter">Entrar</button>
            </form>

            <a href="cadastro.php" class="signup-link">Cadastrar</a>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + '-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.src = '../src/imgs/iconoir_eye.png';
                icon.alt = 'Ocultar senha';
            } else {
                input.type = 'password';
                icon.src = '../src/imgs/fluent_eye-off-16-regular.png';
                icon.alt = 'Mostrar senha';
            }
        }
    </script>
</body>
</html>