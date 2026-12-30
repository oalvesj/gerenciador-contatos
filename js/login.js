// Validacao de senha em tempo real (apenas para "Criar conta")

const senha = document.getElementById("senha");
const confirma = document.getElementById("confirma");
const btnCadastrar = document.getElementById("btnCadastrar");
const requisitos = document.getElementById("requisitos");

function validar() {
  const v = senha.value;
  const regras = {
    tamanho: v.length >= 8,
    numsimbolo: /[0-9\W]/.test(v),
    iguais: v !== "" && v === confirma.value,
  };

  let todasOk = true;
  for (const regra in regras) {
    const item = requisitos.querySelector(`[data-regra="${regra}"]`);
    if (regras[regra]) {
      item.classList.add("ok");
      item.classList.remove("erro");
    } else {
      item.classList.add("erro");
      item.classList.remove("ok");
      todasOk = false;
    }
  }

  // Habilita o botao de cadastro so quando tudo estiver certo
  btnCadastrar.disabled = !todasOk;
}

senha.addEventListener("input", validar);
confirma.addEventListener("input", validar);
validar();