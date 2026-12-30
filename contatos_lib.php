<?php

// Carrega os contatos do usuario (em ordem alfabetica) ja preparados para exibir.
// telefone/email vem cifrados do banco: aqui descriptografamos, mas se o contato
// estiver "bloqueado" na sessao, mostramos mascarado.
function carregarContatos($pdo, $usuarioId, $busca = "")
{
    $sql = "SELECT * FROM contatos WHERE usuario_id = ?";
    $parametros = [$usuarioId];

    if ($busca !== "") {
        $sql .= " AND nome LIKE ?";
        $parametros[] = "%" . $busca . "%";
    }

    $sql .= " ORDER BY nome COLLATE NOCASE";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);
    $linhas = $stmt->fetchAll();

    $contatos = [];
    foreach ($linhas as $linha) {
        $bloqueado = estaBloqueado($linha["id"]);
        $telefone  = descriptografar($linha["telefone"]);
        $email     = descriptografar($linha["email"]);

        $contatos[] = [
            "id"        => $linha["id"],
            "nome"      => $linha["nome"],
            "foto"      => $linha["foto"],
            "inicial"   => mb_strtoupper(mb_substr($linha["nome"], 0, 1)),
            "bloqueado" => $bloqueado,
            "telefone"  => $bloqueado ? "********" : $telefone,
            "email"     => $bloqueado ? "********" : $email,
        ];
    }
    return $contatos;
}

// Icones em SVG (reaproveitados)
function icone($nome)
{
    $svgs = [
        "cadeado-fechado" => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>',
        "cadeado-aberto"  => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 7.5-2.5"/></svg>',
        "editar"          => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>',
        "excluir"         => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m2 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>',
    ];
    return $svgs[$nome] ?? "";
}

// Renderiza a lista agrupada por letra inicial. Echo direto.
function renderLista($contatos)
{
    if (count($contatos) === 0) {
        echo '<div class="vazio"><p>Nenhum contato encontrado.</p></div>';
        return;
    }

    // Agrupa por letra inicial
    $grupos = [];
    foreach ($contatos as $c) {
        $grupos[$c["inicial"]][] = $c;
    }
    ksort($grupos);

    // Barra do alfabeto (letras com contato ficam ativas)
    echo '<div class="alfabeto">';
    foreach (range("A", "Z") as $letra) {
        $temContato = isset($grupos[$letra]);
        $classe = $temContato ? "alfabeto__letra tem" : "alfabeto__letra";
        if ($temContato) {
            echo '<a href="#grupo-' . $letra . '" class="' . $classe . '">' . $letra . '</a>';
        } else {
            echo '<span class="' . $classe . '">' . $letra . '</span>';
        }
    }
    echo '</div>';

    // Grupos
    foreach ($grupos as $letra => $lista) {
        echo '<section class="grupo" id="grupo-' . e($letra) . '" data-letra="' . e($letra) . '">';
        echo '<h2 class="grupo__letra">' . e($letra) . '</h2>';
        echo '<div class="grupo__itens">';
        foreach ($lista as $c) {
            $inicialAvatar = e($c["inicial"]);
            echo '<article class="contato" data-id="' . (int) $c["id"] . '">';

            // Avatar (foto ou inicial)
            if (!empty($c["foto"])) {
                echo '<div class="contato__foto"><img src="uploads/' . e($c["foto"]) . '" alt="' . e($c["nome"]) . '"></div>';
            } else {
                echo '<div class="contato__foto contato__foto--inicial">' . $inicialAvatar . '</div>';
            }

            echo '<div class="contato__nome">' . e($c["nome"]) . '</div>';
            echo '<div class="contato__tel" data-campo="telefone">' . e($c["telefone"]) . '</div>';
            echo '<div class="contato__email" data-campo="email">' . e($c["email"]) . '</div>';

            // Acoes
            $iconeCadeado = $c["bloqueado"] ? icone("cadeado-fechado") : icone("cadeado-aberto");
            $tituloCadeado = $c["bloqueado"] ? "Desbloquear (pede senha)" : "Bloquear dados";
            echo '<div class="contato__acoes">';
            echo '<button class="acao js-cadeado ' . ($c["bloqueado"] ? "bloqueado" : "") . '" title="' . $tituloCadeado . '">' . $iconeCadeado . '</button>';
            echo '<button class="acao js-editar" title="Editar"'
                . ' data-nome="' . e($c["nome"]) . '"'
                . ' data-telefone="' . e($c["bloqueado"] ? "" : $c["telefone"]) . '"'
                . ' data-email="' . e($c["bloqueado"] ? "" : $c["email"]) . '">' . icone("editar") . '</button>';
            echo '<button class="acao js-excluir" title="Excluir">' . icone("excluir") . '</button>';
            echo '</div>';

            echo '</article>';
        }
        echo '</div>';
        echo '</section>';
    }
}
