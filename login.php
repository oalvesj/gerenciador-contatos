<?php
require __DIR__ . "/config.php";
require __DIR__ . "/auth.php";

if (estaLogado()) {
    header("Location: index.php");
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao      = $_POST["acao"] ?? "";
    $nome      = trim($_POST["nome"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $senha     = $_POST["senha"] ?? "";
    $confirma  = $_POST["confirma"] ?? "";

    if ($acao === "cadastrar") {
        // Validacoes no servidor (alem das do navegador em tempo real)
        if ($nome === "" || $email === "") {
            $erro = "Preencha nome e e-mail.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erro = "E-mail invalido.";
        } elseif (strlen($senha) < 8) {
            $erro = "A senha deve ter pelo menos 8 caracteres.";
        } elseif (!preg_match("/[0-9\W]/", $senha)) {
            $erro = "A senha deve conter um numero ou simbolo.";
        } elseif ($senha !== $confirma) {
            $erro = "As senhas nao conferem.";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $erro = "Esse e-mail ja esta cadastrado.";
            } else {
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
                $stmt->execute([$nome, $email, $hash]);
                $_SESSION["usuario_id"]   = $pdo->lastInsertId();
                $_SESSION["usuario_nome"] = $nome;
                header("Location: index.php");
                exit;
            }
        }
    }

    if ($acao === "entrar") {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        if ($usuario && password_verify($senha, $usuario["senha"])) {
            $_SESSION["usuario_id"]   = $usuario["id"];
            $_SESSION["usuario_nome"] = $usuario["nome"];
            header("Location: index.php");
            exit;
        } else {
            $erro = "E-mail ou senha incorretos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | Gerenciador de Contatos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="tela-login">
    <main class="login-card">
        <h1 class="login-logo">Contatos<span>.</span></h1>
        <p class="login-sub">Crie sua conta ou entre para acessar seus contatos.</p>

        <?php if ($erro): ?>
            <div class="alerta"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post" class="form" id="formAuth">
            <label>
                Nome
                <input type="text" name="nome" id="nome" placeholder="Seu nome" value="<?= e($_POST["nome"] ?? "") ?>">
            </label>
            <label>
                E-mail
                <input type="email" name="email" id="email" placeholder="voce@email.com" value="<?= e($_POST["email"] ?? "") ?>">
            </label>
            <label>
                Senha
                <input type="password" name="senha" id="senha" placeholder="Minimo 8 caracteres">
            </label>
            <label>
                Confirmar senha
                <input type="password" name="confirma" id="confirma" placeholder="Repita a senha">
            </label>

            <ul class="requisitos" id="requisitos">
                <li data-regra="tamanho">Pelo menos 8 caracteres</li>
                <li data-regra="numsimbolo">Um numero ou simbolo</li>
                <li data-regra="iguais">As duas senhas iguais</li>
            </ul>

            <div class="login-botoes">
                <button type="submit" name="acao" value="entrar" class="btn btn-secundario">Entrar</button>
                <button type="submit" name="acao" value="cadastrar" class="btn btn-primario" id="btnCadastrar" disabled>Criar conta</button>
            </div>
        </form>
    </main>

    <script src="js/login.js"></script>
</body>
</html>