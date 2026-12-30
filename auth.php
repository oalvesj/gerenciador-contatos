<?php

// ===== Autenticacao =====

function estaLogado()
{
    return isset($_SESSION["usuario_id"]);
}

function exigirLogin()
{
    if (!estaLogado()) {
        header("Location: login.php");
        exit;
    }
}

function usuarioLogadoId()
{
    return $_SESSION["usuario_id"] ?? null;
}

function usuarioLogadoNome()
{
    return $_SESSION["usuario_nome"] ?? "";
}

// Escapa texto para o HTML
function e($texto)
{
    return htmlspecialchars($texto ?? "", ENT_QUOTES, "UTF-8");
}

// ===== Criptografia (telefone e e-mail ficam cifrados no banco) =====

function criptografar($texto)
{
    $iv = openssl_random_pseudo_bytes(16);
    $cifra = openssl_encrypt($texto, "AES-256-CBC", APP_KEY, 0, $iv);
    // guarda o IV junto com o texto cifrado (separados por :)
    return base64_encode($iv) . ":" . $cifra;
}

function descriptografar($dado)
{
    $partes = explode(":", $dado, 2);
    if (count($partes) !== 2) {
        return "";
    }
    $iv = base64_decode($partes[0]);
    return openssl_decrypt($partes[1], "AES-256-CBC", APP_KEY, 0, $iv);
}

// Esta o contato bloqueado (mascarado) nesta sessao?
function estaBloqueado($contatoId)
{
    return in_array($contatoId, $_SESSION["bloqueados"] ?? []);
}
