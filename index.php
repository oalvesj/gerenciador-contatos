<?php
require __DIR__ . "/config.php";
require __DIR__ . "/auth.php";
require __DIR__ . "/contatos_lib.php";
exigirLogin();

$tituloPagina = "Meus contatos | Gerenciador de Contatos";
$contatos = carregarContatos($pdo, usuarioLogadoId());

require __DIR__ . "/header.php";
?>

<section class="pagina-topo">
    <div>
        <h1>Meus contatos</h1>
        <p class="subtitulo">Telefone e e-mail ficam criptografados; use o cadeado para proteger.</p>
    </div>
    <button class="btn btn-primario" id="btnAdicionar">+ Adicionar contato</button>
</section>

<div class="barra-busca">
    <input type="text" id="busca" placeholder="Buscar por nome...">
</div>

<div id="lista">
    <?php renderLista($contatos); ?>
</div>

<!-- Modal: adicionar / editar contato -->
<div class="modal" id="modalContato" hidden>
    <div class="modal__caixa">
        <h2 id="modalContatoTitulo">Novo contato</h2>
        <form id="formContato" class="form" enctype="multipart/form-data">
            <input type="hidden" name="acao" value="salvar">
            <input type="hidden" name="id" id="contatoId" value="">

            <label>
                Foto (opcional)
                <input type="file" name="foto" accept="image/*">
            </label>
            <label>
                Nome
                <input type="text" name="nome" id="contatoNome" required>
            </label>
            <label>
                Telefone
                <input type="text" name="telefone" id="contatoTelefone" placeholder="(00) 00000-0000">
            </label>
            <label>
                E-mail
                <input type="email" name="email" id="contatoEmail" placeholder="contato@email.com">
            </label>

            <p class="form-erro" id="erroContato" hidden></p>

            <div class="modal__botoes">
                <button type="button" class="btn btn-secundario js-fechar-modal">Cancelar</button>
                <button type="submit" class="btn btn-primario">Salvar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: senha para desbloquear -->
<div class="modal" id="modalSenha" hidden>
    <div class="modal__caixa">
        <h2>Desbloquear dados</h2>
        <p class="subtitulo">Digite a senha da sua conta para ver telefone e e-mail.</p>
        <form id="formSenha" class="form">
            <input type="hidden" id="senhaContatoId" value="">
            <label>
                Senha
                <input type="password" id="senhaDesbloqueio" required>
            </label>
            <p class="form-erro" id="erroSenha" hidden></p>
            <div class="modal__botoes">
                <button type="button" class="btn btn-secundario js-fechar-modal">Cancelar</button>
                <button type="submit" class="btn btn-primario">Desbloquear</button>
            </div>
        </form>
    </div>
</div>

<div class="toast" id="toast" hidden></div>

<script src="js/app.js"></script>

<?php require __DIR__ . "/footer.php"; ?>
