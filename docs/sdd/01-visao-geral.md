# Visao geral do produto

## Contexto

GabFlow e uma aplicacao web baseada no MapOS 3.1.11, adaptada para um contexto de gestao de gabinete e fluxos de atendimento. O sistema combina CRM/cadastro de pessoas, controle de solicitacoes, arquivos, financeiro e modulos herdados de ordem de servico, vendas, produtos e servicos.

## Atores

- Usuario interno: acessa o painel administrativo em `gabinetevirtual`, gerencia cadastros, solicitacoes, arquivos, financeiro, relatorios e configuracoes conforme permissoes.
- Administrador: possui permissoes de usuario, emitente, permissoes e backup.
- Cliente externo: acessa o portal em `mine`, consulta compras/OS, edita dados e pode abrir OS pelo portal.

## Arquitetura observada

- Framework: CodeIgniter.
- Linguagem: PHP 5.4 ate menor que 7.1, conforme `instruções.txt`.
- Banco: MySQL.
- Rota padrao: `gabinetevirtual`.
- Autenticacao interna: email e senha de `usuarios`, validada em `Gabinetevirtual::verificarLogin`.
- Autenticacao do cliente: email e documento de `clientes`, validada em `Mine::login`.
- Autorizacao: biblioteca `Permission`, com permissoes serializadas na tabela `permissoes`.
- UI: Bootstrap, jQuery, Matrix Admin, Font Awesome.

## Modulos principais

- Painel e busca global.
- Cadastro de pessoas fisicas.
- Cadastro de pessoas juridicas.
- Solicitacoes e tramitacoes.
- Arquivos/documentos.
- Financeiro.
- Relatorios.
- Configuracoes de usuarios, permissoes, emitente e backup.
- Cadastros auxiliares: partido, cargo, profissao, grupo, expediente, tipo juridico, tipo de solicitacao, situacao da solicitacao.
- Modulos herdados: clientes, produtos, servicos, ordens de servico e vendas.
- Portal do cliente: conta, compras, OS e autoatendimento.

## Limites conhecidos

- A antiga arvore duplicada `application2/` foi removida; `application/` e a unica pasta de aplicacao carregada pelo bootstrap.
- Textos visiveis com mojibake de portugues foram corrigidos no BKL-003. Bibliotecas de terceiros e dados binarios nao foram normalizados.
- Alguns controllers referenciam tabelas ausentes no `banco.sql`, como `pessoa_fisica`, `pessoa_juridica`, `solicitacao`, `solicitacao_acao`, `solicitacao_tramitacao`, `grupo`, `cargo`, `partido`, `profissao`, `tipo_juridica`, `tipo_solicitacao` e `situacao_solicitacao`.
- O antigo link quebrado para `contatos` foi removido no BKL-005.
