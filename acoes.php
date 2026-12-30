<?php
require __DIR__ . "/config.php";
require __DIR__ . "/auth.php";
require __DIR__ . "/contatos_lib.php";

header("Content-Type: application/json");

if (!estaLogado()) {
    echo json_encode(["ok" => false, "erro" => "Sessao expirada."]);
    exit;
}

$usuarioId = usuarioLogadoId();
$acao = $_POST["acao"] ?? $_GET["acao"] ?? "";
$resposta = ["ok" => true, "erro" => ""];

// Devolve a lista re-renderizada (usada por quase todas as acoes)
function montarLista($pdo, $usuarioId, $busca = "")
{
    $contatos = carregarContatos($pdo, $usuarioId, $busca);
    ob_start();
    renderLista($contatos);
    return ob_get_clean();
}

if ($acao === "salvar") {
    $id       = (int) ($_POST["id"] ?? 0);
    $nome     = trim($_POST["nome"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $email    = trim($_POST["email"] ?? "");

    if ($nome === "") {
        $resposta = ["ok" => false, "erro" => "O nome e obrigatorio."];
    } elseif ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $resposta = ["ok" => false, "erro" => "E-mail invalido."];
    } else {
        // Upload de foto (opcional)
        $nomeFoto = null;
        if (!empty($_FILES["foto"]["name"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
            if (in_array($ext, ["jpg", "jpeg", "png", "webp"])) {
                $nomeFoto = uniqid("c_", true) . "." . $ext;
                move_uploaded_file($_FILES["foto"]["tmp_name"], __DIR__ . "/uploads/" . $nomeFoto);
            }
        }

        if ($id > 0) {
            // Edicao: mantem telefone/email antigos se vierem vazios (contato bloqueado)
            $stmt = $pdo->prepare("SELECT * FROM contatos WHERE id = ? AND usuario_id = ?");
            $stmt->execute([$id, $usuarioId]);
            $atual = $stmt->fetch();
            if ($atual) {
                $telCifrado   = $telefone !== "" ? criptografar($telefone) : $atual["telefone"];
                $emailCifrado = $email !== ""    ? criptografar($email)    : $atual["email"];
                $foto         = $nomeFoto ?? $atual["foto"];
                $stmt = $pdo->prepare("UPDATE contatos SET nome = ?, telefone = ?, email = ?, foto = ? WHERE id = ? AND usuario_id = ?");
                $stmt->execute([$nome, $telCifrado, $emailCifrado, $foto, $id, $usuarioId]);
            }
        } else {
            // Novo contato
            $stmt = $pdo->prepare("INSERT INTO contatos (usuario_id, nome, telefone, email, foto) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$usuarioId, $nome, criptografar($telefone), criptografar($email), $nomeFoto]);
        }
        $resposta["html"] = montarLista($pdo, $usuarioId);
    }
}

elseif ($acao === "excluir") {
    $id = (int) ($_POST["id"] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM contatos WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $usuarioId]);
    $resposta["html"] = montarLista($pdo, $usuarioId);
}

elseif ($acao === "bloquear") {
    // Mascara o contato (nao precisa de senha para bloquear)
    $id = (int) ($_POST["id"] ?? 0);
    $_SESSION["bloqueados"] = $_SESSION["bloqueados"] ?? [];
    if (!in_array($id, $_SESSION["bloqueados"])) {
        $_SESSION["bloqueados"][] = $id;
    }
    $resposta["html"] = montarLista($pdo, $usuarioId);
}

elseif ($acao === "desbloquear") {
    // Revela os dados: exige a senha da conta
    $id    = (int) ($_POST["id"] ?? 0);
    $senha = $_POST["senha"] ?? "";

    $stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE id = ?");
    $stmt->execute([$usuarioId]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario["senha"])) {
        $_SESSION["bloqueados"] = array_values(array_diff($_SESSION["bloqueados"] ?? [], [$id]));
        $resposta["html"] = montarLista($pdo, $usuarioId);
    } else {
        $resposta = ["ok" => false, "erro" => "Senha incorreta."];
    }
}

elseif ($acao === "listar") {
    $busca = trim($_GET["busca"] ?? $_POST["busca"] ?? "");
    $resposta["html"] = montarLista($pdo, $usuarioId, $busca);
}

else {
    $resposta = ["ok" => false, "erro" => "Acao invalida."];
}

echo json_encode($resposta);
