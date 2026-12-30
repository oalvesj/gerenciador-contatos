# Gerenciador de Contatos

Aplicacao web em PHP para gerenciar contatos com autenticacao de usuarios e protecao de dados sensiveis. Telefone e e-mail ficam criptografados no banco e so sao revelados apos desbloqueio com a senha da conta. Desafio da formacao PHP da Rocketseat, com identidade visual propria.

## Funcionalidades

- Cadastro e login com senha criptografada (password_hash / password_verify)
- Validacao de senha em tempo real: minimo 8 caracteres, numero ou simbolo e confirmacao igual; o botao "Criar conta" so habilita quando tudo e atendido
- Lista de contatos agrupada por letra inicial, em ordem alfabetica, com indice do alfabeto
- Adicionar, editar e excluir contatos sem recarregar a pagina (AJAX)
- Upload de foto do contato
- Busca por nome com estado vazio
- Criptografia dos dados sensiveis (telefone e e-mail) com AES-256-CBC
- Cadeado por contato: protege/mascara os dados (********); para revelar, um modal pede a senha da conta. Senha incorreta nao revela. O estado persiste durante a sessao.

## Tecnologias

- PHP 8 (sem framework)
- SQLite com PDO (consultas preparadas)
- OpenSSL (criptografia AES-256-CBC de telefone e e-mail)
- Sessoes do PHP para autenticacao e estado de bloqueio
- JavaScript puro (validacao em tempo real, AJAX, modais)
- HTML e CSS proprios (tema violeta/coral, fontes Plus Jakarta Sans e Inter)

## Seguranca

- Senhas de usuario nunca sao guardadas em texto: usam hash (bcrypt via password_hash)
- Telefone e e-mail sao guardados cifrados no banco
- Revelar dados protegidos exige a senha da conta (verificada no servidor)
- Todas as consultas usam prepared statements

## Como rodar

1. Tenha o PHP 8+ instalado (com as extensoes pdo_sqlite e openssl, habilitadas por padrao).
2. Na pasta do projeto, rode o servidor embutido:

   ```bash
   php -S localhost:8080
   ```

3. Acesse http://localhost:8080/login.php, crie sua conta e comece a cadastrar contatos.

O banco `database.sqlite` e as tabelas sao criados automaticamente na primeira execucao. As fotos enviadas ficam na pasta `uploads/`.

## Estrutura

- `config.php` - banco, sessao e chave de criptografia
- `auth.php` - autenticacao e funcoes de criptografia
- `login.php` / `logout.php` - entrada e saida
- `index.php` - pagina principal (lista + modais)
- `contatos_lib.php` - carregar e renderizar a lista agrupada
- `acoes.php` - endpoint AJAX (salvar, excluir, bloquear, desbloquear, buscar)
- `header.php` / `footer.php` - layout compartilhado
- `js/login.js` - validacao de senha em tempo real
- `js/app.js` - AJAX, modais e cadeado
- `css/style.css` - estilos
