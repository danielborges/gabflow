# Modelo de dominio e dados

## Entidades principais

- Usuario: operador interno do sistema, vinculado a um perfil de permissao.
- Permissao: perfil serializado com flags de acesso por modulo e acao.
- Cliente: pessoa/empresa do modulo herdado MapOS e credencial do portal `mine`.
- PessoaFisica: contato politico/social do GabFlow.
- PessoaJuridica: organizacao relacionada a pessoas e solicitacoes.
- Solicitacao: demanda registrada para uma pessoa fisica, com situacao, responsavel, anexos, acoes e tramitacoes.
- Documento: arquivo gerenciado de forma geral ou vinculado a solicitacao.
- Lancamento: receita ou despesa financeira.
- Emitente: dados institucionais usados em documentos/impressao.
- OS: ordem de servico herdada do MapOS.
- Venda: venda herdada do MapOS.
- Produto e Servico: itens usados em OS, vendas e relatorios.
- Cadastros auxiliares: grupo, cargo, partido, profissao, expediente, tipo juridica, tipo solicitacao e situacao solicitacao.

## Tabelas presentes no `banco.sql`

- `ci_sessions`
- `clientes`
- `categorias`
- `contas`
- `lancamentos`
- `permissoes`
- `usuarios`
- `os`
- `produtos`
- `produtos_os`
- `servicos`
- `servicos_os`
- `vendas`
- `itens_de_vendas`
- `anexos`
- `documentos`
- `marcas`
- `equipamentos`
- `equipamentos_os`
- `logs`
- `emitente`

## Relacionamentos versionados

- `usuarios.permissoes_id` -> `permissoes.idPermissao`
- `os.clientes_id` -> `clientes.idClientes`
- `os.usuarios_id` -> `usuarios.idUsuarios`
- `os.lancamento` -> `lancamentos.idLancamentos`
- `produtos_os.os_id` -> `os.idOs`
- `produtos_os.produtos_id` -> `produtos.idProdutos`
- `servicos_os.os_id` -> `os.idOs`
- `servicos_os.servicos_id` -> `servicos.idServicos`
- `vendas.clientes_id` -> `clientes.idClientes`
- `vendas.usuarios_id` -> `usuarios.idUsuarios`
- `vendas.lancamentos_id` -> `lancamentos.idLancamentos`
- `itens_de_vendas.vendas_id` -> `vendas.idVendas`
- `itens_de_vendas.produtos_id` -> `produtos.idProdutos`
- `anexos.os_id` -> `os.idOs`
- `equipamentos.marcas_id` -> `marcas.idMarcas`
- `equipamentos.clientes_id` -> `clientes.idClientes`
- `equipamentos_os.equipamentos_id` -> `equipamentos.idEquipamentos`
- `equipamentos_os.os_id` -> `os.idOs`

## Tabelas do GabFlow

O BKL-001 adicionou o script [create_gabinete_virtual_schema.sql](../../updates/create_gabinete_virtual_schema.sql), que cria o schema complementar usado pelos modulos especificos do GabFlow.

### Tabelas cobertas pelo script complementar

- `acao_solicitacao`
- `cargo`
- `expediente`
- `grupo`
- `partido`
- `pessoa_fisica`
- `pessoa_fisica_cargo`
- `pessoa_fisica_grupo`
- `pessoa_fisica_partido`
- `pessoa_juridica`
- `profissao`
- `situacao_solicitacao`
- `solicitacao`
- `solicitacao_acao`
- `solicitacao_tramitacao`
- `solicitacao_workflow_transicao`
- `tipo_juridica`
- `tipo_solicitacao`
- `tiposUsuario`

### Ajustes em tabelas existentes

- `documentos.id_solicitacao`: usado por `Arquivos_model` e por anexos de solicitacao.

## Campos relevantes por modulo

### Solicitacao

Campos usados pelo codigo:

- `id`
- `id_fisica`
- `id_usuario`
- `id_usuario_responsavel`
- `id_situacao`
- `descricao`
- `dt_inicio`
- `dt_fim`

Relacionamentos inferidos:

- `solicitacao.id_fisica` -> `pessoa_fisica.id`
- `solicitacao.id_usuario` -> `usuarios.idUsuarios`
- `solicitacao.id_usuario_responsavel` -> `usuarios.idUsuarios`
- `solicitacao.id_situacao` -> `situacao_solicitacao.id`

### Pessoa fisica

Campos usados pelo codigo:

- `id`
- `nome`
- `tratamento`
- `tel_celular`

Relacionamentos inferidos:

- `pessoa_fisica_grupo.id_pessoa_fisica` -> `pessoa_fisica.id`
- `pessoa_fisica_grupo.id_grupo` -> `grupo.id`
- `pessoa_fisica_partido.id_pessoa_fisica` -> `pessoa_fisica.id`
- `pessoa_fisica_partido.id_partido` -> `partido.id`
- `pessoa_fisica_cargo.id_pessoa_fisica` -> `pessoa_fisica.id`
- `pessoa_fisica_cargo.id_cargo` -> `cargo.id`
- `pessoa_fisica_cargo.id_pessoa_juridica` -> `pessoa_juridica.id`

### Pessoa juridica

Campos usados pelo codigo:

- `id`
- `nome`
- `id_tipo_juridica`

Relacionamento inferido:

- `pessoa_juridica.id_tipo_juridica` -> `tipo_juridica.id`

## Regras de validacao versionadas

- Cliente: nome, documento, telefone, email valido, rua, numero, bairro, cidade, estado e CEP.
- Servico: nome e preco obrigatorios.
- Produto: descricao, unidade, preco de compra, preco de venda e estoque obrigatorios.
- Usuario: nome, RG, CPF unico, endereco, email unico valido, senha, telefone e situacao.
- OS: data inicial, status, cliente e usuario obrigatorios.
- Pessoa fisica: nome obrigatorio.
- Pessoa juridica: nome obrigatorio.
- Solicitacao: pessoa fisica, descricao e data de inicio obrigatorios.
- Receita: descricao, valor, vencimento, cliente e tipo obrigatorios.
- Despesa: descricao, valor, vencimento, fornecedor e tipo obrigatorios.
- Venda: data da venda, cliente e usuario obrigatorios.

## Decisoes tecnicas recomendadas para SDD

- Versionar migracoes completas das tabelas de GabFlow antes de novas features.
- Manter `application/` como única árvore de aplicação CodeIgniter após a remoção de `application2`.
- Introduzir fixtures minimas para usuario administrador, permissoes e dados dos cadastros auxiliares.
- Criar testes de aceitacao por controller/fluxo antes de alterar comportamento legado.
