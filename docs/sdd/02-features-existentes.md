# Features existentes

## Autenticacao e sessao

- Login interno por email e senha.
- Logout interno.
- Validacao de usuario ativo.
- Sessao interna com nome, email, id, permissao e flag `logado`.
- Alteracao de senha na area "Minha Conta".
- Login do cliente por email e documento.
- Logout do cliente.
- Sessao do cliente com nome, id do cliente e flag `conectado`.

## Autorizacao

- Controle por perfis em `permissoes`.
- Permissoes por acao, usando prefixos:
  - `v`: visualizar.
  - `a`: adicionar.
  - `e`: editar.
  - `d`: deletar/desabilitar.
  - `c`: configuracoes especiais.
  - `r`: relatorios.
- Gerenciamento de grupos de permissao.
- Desativacao de permissao.

## Painel administrativo

- Dashboard com OS abertas.
- Alerta de produtos abaixo do estoque minimo.
- Estatisticas de OS por status.
- Estatisticas financeiras de receitas/despesas baixadas e pendentes.
- Busca global por termo em clientes, OS, produtos, servicos, pessoa fisica e pessoa juridica.

## Pessoas e relacionamento

- Cadastro, listagem, edicao, visualizacao e exclusao de pessoa fisica.
- Cadastro, listagem, edicao, visualizacao e exclusao de pessoa juridica.
- Autocomplete de pessoa fisica.
- Autocomplete de pessoa juridica.
- Associacao de pessoa fisica com grupos.
- Associacao de pessoa fisica com cargos e pessoa juridica.
- Associacao de pessoa fisica com partido.
- Consulta das solicitacoes vinculadas a uma pessoa fisica ou juridica.

## Solicitacoes

- Listagem e filtro de solicitacoes.
- Criacao de solicitacao.
- Criacao via endpoint Ajax.
- Edicao de solicitacao.
- Visualizacao detalhada.
- Impressao.
- Exclusao.
- Autocomplete de pessoa fisica.
- Autocomplete de usuario.
- Anexacao de documentos.
- Download de anexo.
- Exclusao de anexo.
- Registro de acoes em solicitacao.
- Exclusao de acao.
- Historico de tramitacoes por situacao.
- Vinculo com responsavel, usuario criador, pessoa fisica e situacao.

## Arquivos/documentos

- Listagem de documentos.
- Cadastro de documento.
- Edicao.
- Download.
- Exclusao.
- Upload de arquivo.
- Associacao opcional de arquivo a solicitacao.

## Financeiro

- Listagem de lancamentos.
- Adicao de receita.
- Adicao de despesa.
- Edicao de lancamento.
- Exclusao de lancamento.
- Baixa por data de pagamento.
- Relatorios e filtros por periodo.
- Vinculo opcional com cliente e venda.

## Cadastros auxiliares

- Partido: CRUD e autocomplete.
- Cargo: CRUD e autocomplete.
- Profissao: CRUD.
- Grupo: CRUD.
- Expediente: CRUD.
- Tipo de pessoa juridica: CRUD.
- Tipo de solicitacao: CRUD.
- Situacao de solicitacao: CRUD.

## Usuarios e configuracoes

- Listagem de usuarios.
- Cadastro de usuario com perfil/permissao.
- Edicao de usuario.
- Exclusao de usuario.
- Cadastro e edicao de emitente.
- Upload e troca de logomarca do emitente.
- Backup do banco em zip.

## Relatorios

- Clientes.
- Pessoa fisica.
- Produtos.
- Servicos.
- Ordens de servico.
- Financeiro.
- Vendas.
- Relatorios rapidos e customizados por periodo/faixa conforme controller `Relatorios`.

## Modulos herdados do MapOS

- Clientes: CRUD e visualizacao de historico de OS/vendas.
- Produtos: CRUD, estoque, estoque minimo, entrada e saida.
- Servicos: CRUD.
- Ordens de servico: CRUD, impressao, faturamento, produtos, servicos, anexos e autocomplete.
- Vendas: CRUD, impressao, faturamento, produtos e autocomplete.

## Portal do cliente

- Login por email e documento.
- Painel com ultimas compras e ultimas OS.
- Consulta e edicao de dados cadastrais.
- Listagem paginada de compras.
- Visualizacao e impressao de compra.
- Listagem paginada de OS.
- Visualizacao e impressao de OS.
- Abertura de OS pelo cliente.
- Detalhamento de OS aberta pelo cliente.
- Cadastro publico de cliente.
- Link publico de OS por codigo calculado em `minha_ordem_de_servico`.

## Gaps funcionais observados

- O antigo menu "Contatos" sem controller foi removido no BKL-005.
- Alguns relatorios referenciados no menu usam permissoes que podem nao estar no seed inicial de `banco.sql`.
- O SQL versionado nao contem todas as tabelas necessarias aos modulos especificos de GabFlow.
- Nao ha API REST formal.
- Nao ha testes automatizados versionados.
