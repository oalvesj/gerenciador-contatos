// ===== Helpers =====
const $ = (sel) => document.querySelector(sel);
const lista = $("#lista");

function toast(msg, erro = false) {
  const t = $("#toast");
  t.textContent = msg;
  t.className = "toast" + (erro ? " erro" : " ok");
  t.hidden = false;
  clearTimeout(t._timer);
  t._timer = setTimeout(() => (t.hidden = true), 2500);
}

function abrirModal(id) { $("#" + id).hidden = false; }
function fecharModais() {
  document.querySelectorAll(".modal").forEach((m) => (m.hidden = true));
}

// Envia uma acao para o servidor e atualiza a lista
async function enviar(formData) {
  const resp = await fetch("acoes.php", { method: "POST", body: formData });
  return resp.json();
}

// ===== Adicionar / editar =====
$("#btnAdicionar").addEventListener("click", () => {
  const f = $("#formContato");
  f.reset();
  $("#contatoId").value = "";
  $("#modalContatoTitulo").textContent = "Novo contato";
  $("#erroContato").hidden = true;
  abrirModal("modalContato");
});

$("#formContato").addEventListener("submit", async (ev) => {
  ev.preventDefault();
  const dados = new FormData(ev.target);
  const r = await enviar(dados);
  if (r.ok) {
    lista.innerHTML = r.html;
    fecharModais();
    toast("Contato salvo!");
  } else {
    const erro = $("#erroContato");
    erro.textContent = r.erro;
    erro.hidden = false;
  }
});

// ===== Clique nas acoes da lista (delegacao) =====
lista.addEventListener("click", async (ev) => {
  const artigo = ev.target.closest(".contato");
  if (!artigo) return;
  const id = artigo.dataset.id;

  // Editar
  const btnEditar = ev.target.closest(".js-editar");
  if (btnEditar) {
    const f = $("#formContato");
    f.reset();
    $("#contatoId").value = id;
    $("#contatoNome").value = btnEditar.dataset.nome || "";
    $("#contatoTelefone").value = btnEditar.dataset.telefone || "";
    $("#contatoEmail").value = btnEditar.dataset.email || "";
    $("#modalContatoTitulo").textContent = "Editar contato";
    $("#erroContato").hidden = true;
    abrirModal("modalContato");
    return;
  }

  // Excluir
  if (ev.target.closest(".js-excluir")) {
    if (!confirm("Excluir este contato?")) return;
    const fd = new FormData();
    fd.append("acao", "excluir");
    fd.append("id", id);
    const r = await enviar(fd);
    if (r.ok) { lista.innerHTML = r.html; toast("Contato excluido."); }
    return;
  }

  // Cadeado
  const btnCadeado = ev.target.closest(".js-cadeado");
  if (btnCadeado) {
    if (btnCadeado.classList.contains("bloqueado")) {
      // Esta protegido: pede senha para revelar
      $("#senhaContatoId").value = id;
      $("#senhaDesbloqueio").value = "";
      $("#erroSenha").hidden = true;
      abrirModal("modalSenha");
    } else {
      // Protege (mascara) sem pedir senha
      const fd = new FormData();
      fd.append("acao", "bloquear");
      fd.append("id", id);
      const r = await enviar(fd);
      if (r.ok) { lista.innerHTML = r.html; toast("Dados protegidos."); }
    }
  }
});

// ===== Desbloqueio com senha =====
$("#formSenha").addEventListener("submit", async (ev) => {
  ev.preventDefault();
  const fd = new FormData();
  fd.append("acao", "desbloquear");
  fd.append("id", $("#senhaContatoId").value);
  fd.append("senha", $("#senhaDesbloqueio").value);
  const r = await enviar(fd);
  if (r.ok) {
    lista.innerHTML = r.html;
    fecharModais();
    toast("Dados desbloqueados!");
  } else {
    const erro = $("#erroSenha");
    erro.textContent = r.erro;
    erro.hidden = false;
  }
});

// ===== Busca =====
let timerBusca;
$("#busca").addEventListener("input", (ev) => {
  clearTimeout(timerBusca);
  const termo = ev.target.value;
  timerBusca = setTimeout(async () => {
    const fd = new FormData();
    fd.append("acao", "listar");
    fd.append("busca", termo);
    const r = await enviar(fd);
    if (r.ok) lista.innerHTML = r.html;
  }, 250);
});

// ===== Fechar modais =====
document.querySelectorAll(".js-fechar-modal").forEach((b) =>
  b.addEventListener("click", fecharModais)
);
document.querySelectorAll(".modal").forEach((m) =>
  m.addEventListener("click", (ev) => { if (ev.target === m) fecharModais(); })
);
