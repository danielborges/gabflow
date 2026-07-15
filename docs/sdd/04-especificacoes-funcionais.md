# Especificacoes funcionais

## SDD-001 Login interno

Como usuario interno, quero autenticar com email e senha para acessar o painel administrativo.

### Criterios de aceite

- Dado email e senha validos de usuario ativo, quando envio o login, entao a sessao deve conter `nome`, `email`, `id`, `permissao` e `logado=true`.
- Dado email invalido, senha ausente ou senha incorreta, quando envio o login, entao o sistema deve retornar erro e nao criar sessao autenticada.
- Dado usuario sem `situacao=1`, quando envio credenciais, entao o login deve falhar.

## SDD-002 Controle de permissao

Como administrador, quero controlar quais modulos cada perfil pode acessar.

### Criterios de aceite

- Dado um usuario logado, quando acessa um modulo, entao o controller deve validar a permissao correspondente.
- Dado uma permissao ausente ou com valor diferente de `1`, quando o usuario tenta executar a acao, entao o acesso deve ser bloqueado.
- Dado um perfil com permissoes alteradas, quando o usuario usa o menu, entao so devem aparecer os itens permitidos.

## SDD-003 Painel e busca

Como usuario interno, quero ver indicadores e pesquisar dados para orientar meu trabalho diario.

### Criterios de aceite

- O painel deve listar ate 10 OS abertas.
- O painel deve listar ate 10 produtos com estoque menor ou igual ao estoque minimo.
- O painel deve mostrar totais financeiros de receitas/despesas baixadas e pendentes.
- A busca deve procurar por termo em clientes, OS, produtos, servicos, pessoas fisicas e pessoas juridicas.

## SDD-004 Pessoa fisica

Como usuario interno, quero gerenciar pessoas fisicas para registrar relacionamentos e solicitacoes.

### Criterios de aceite

- Deve ser possivel listar, adicionar, editar, visualizar e excluir pessoa fisica conforme permissao.
- O cadastro deve exigir pelo menos o campo `nome`.
- Deve ser possivel associar grupos, partidos e cargos a uma pessoa fisica.
- A tela de detalhe deve exibir solicitacoes recentes vinculadas.
- Autocomplete deve retornar ate 5 pessoas por nome.

## SDD-005 Pessoa juridica

Como usuario interno, quero gerenciar pessoas juridicas para vincular organizacoes ao relacionamento institucional.

### Criterios de aceite

- Deve ser possivel listar, adicionar, editar, visualizar e excluir pessoa juridica conforme permissao.
- O cadastro deve exigir pelo menos o campo `nome`.
- Deve ser possivel classificar a pessoa juridica por tipo juridico.
- Autocomplete deve retornar ate 5 pessoas juridicas por nome.

## SDD-006 Solicitacao

Como usuario interno, quero registrar e acompanhar solicitacoes para controlar demandas do gabinete.

### Criterios de aceite

- O cadastro deve exigir pessoa fisica, descricao e data de inicio.
- Ao criar uma solicitacao, o sistema deve registrar o usuario criador.
- A listagem deve permitir filtro por pessoa fisica, status e periodo.
- A visualizacao deve mostrar pessoa relacionada, criador, responsavel, anexos, acoes e tramitacoes.
- Deve ser possivel imprimir solicitacao.
- Deve ser possivel adicionar e remover acoes da solicitacao.
- Deve ser possivel anexar, baixar e excluir documentos da solicitacao.

## SDD-007 Arquivos

Como usuario interno, quero gerenciar documentos para manter arquivos gerais e arquivos vinculados a solicitacoes.

### Criterios de aceite

- Deve ser possivel cadastrar documento com nome obrigatorio.
- Deve ser possivel fazer upload de arquivo.
- Deve ser possivel editar metadados do documento.
- Deve ser possivel baixar arquivo cadastrado.
- Deve ser possivel excluir documento conforme permissao.

## SDD-008 Financeiro

Como usuario interno, quero registrar receitas e despesas para acompanhar o financeiro.

### Criterios de aceite

- Receita deve exigir descricao, valor, vencimento, cliente e tipo.
- Despesa deve exigir descricao, valor, vencimento, fornecedor e tipo.
- Lancamento deve permitir edicao, baixa e exclusao conforme permissao.
- Valores baixados e pendentes devem alimentar as estatisticas do painel.

## SDD-009 Configuracoes

Como administrador, quero configurar usuarios, permissoes, emitente e backup.

### Criterios de aceite

- Usuario deve exigir dados pessoais, email unico, CPF unico, senha inicial e permissao.
- Emitente deve exigir dados fiscais/contato e permitir upload de logomarca.
- Backup deve gerar arquivo zip de banco para download.
- Todas as configuracoes devem respeitar permissoes `cUsuario`, `cPermissao`, `cEmitente` e `cBackup`.

## SDD-010 Portal do cliente

Como cliente externo, quero acessar minhas informacoes para consultar compras, OS e abrir atendimento.

### Criterios de aceite

- Cliente deve entrar com email e documento.
- Cliente autenticado deve ver ultimas compras e ultimas OS.
- Cliente deve conseguir atualizar seus dados cadastrais.
- Cliente deve visualizar e imprimir apenas compras e OS pertencentes a ele.
- Cliente deve abrir OS com descricao do produto, defeito e observacoes.
- Ao abrir OS, o sistema deve atribuir responsavel conforme regra de menor carga observada no controller.

## SDD-011 Relatorios

Como usuario interno, quero gerar relatorios para analisar clientes, pessoas, produtos, servicos, OS, vendas e financeiro.

### Criterios de aceite

- Relatorios devem respeitar as permissoes `r*`.
- Relatorios de periodo devem aceitar data inicial e data final.
- Relatorios de estoque/preco devem aceitar faixas quando disponiveis.
- Impressao deve usar views especificas de relatorio.

## SDD-012 Modulos MapOS herdados

Como usuario interno, quero manter OS, vendas, produtos e servicos para preservar funcionalidades legadas.

### Criterios de aceite

- Produtos devem controlar estoque, estoque minimo, entrada e saida.
- OS deve permitir produtos, servicos, anexos, impressao e faturamento.
- Vendas devem permitir produtos, impressao e faturamento.
- Servicos devem possuir nome, descricao e preco.
