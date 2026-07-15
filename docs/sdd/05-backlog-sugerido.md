# Backlog sugerido

Este backlog lista apenas features ainda nao implementadas. Itens ja entregues foram removidos da lista de sugestoes para manter a priorizacao limpa.

## Alta prioridade

### BKL-007 Dashboard de solicitacoes

Adicionar indicadores de solicitacoes por situacao, responsavel, atraso, origem e periodo.

Valor: substitui foco herdado em OS por metricas do GabFlow.

### BKL-008 Notificacoes

Enviar notificacoes por email para responsavel e solicitante quando uma solicitacao for criada, alterada ou tramitada.

Valor: reduz acompanhamento manual.

### BKL-009 Anexos com seguranca

Revisar upload/download, validar tipos permitidos por modulo, armazenar tamanho/hash e impedir acesso fora da permissao.

Valor: reduz risco de exposicao de arquivos.

### BKL-010 Auditoria

Registrar criacao, edicao, exclusao, login, alteracao de permissao e downloads relevantes em tabela de logs.

Valor: melhora rastreabilidade administrativa.

## Media prioridade

### BKL-011 API interna

Criar endpoints JSON versionados para solicitacoes, pessoas, documentos e relatorios.

Valor: prepara integracoes e futura modernizacao de front-end.

### BKL-012 Busca global melhorada

Adicionar busca por documento, CPF/CNPJ, telefone, protocolo de solicitacao e filtros por modulo.

Valor: torna atendimento mais rapido.

### BKL-013 Protocolo publico de solicitacao

Permitir acompanhamento publico por protocolo seguro, sem expor IDs sequenciais.

Valor: melhora transparencia e autoatendimento.

### BKL-014 Importacao de contatos

Importar pessoas fisicas e juridicas via CSV/XLSX com validacao e relatorio de erros.

Valor: acelera implantacao.

## Baixa prioridade

### BKL-015 Tags e segmentacao

Criar tags configuraveis para pessoas, grupos e solicitacoes.

Valor: facilita filtros e campanhas de relacionamento.

### BKL-016 Kanban de solicitacoes

Exibir solicitacoes por situacao em quadro arrastavel, respeitando workflow.

Valor: melhora operacao visual.

### BKL-017 Modernizacao de UI

Atualizar Bootstrap/jQuery legados e melhorar responsividade mantendo compatibilidade de rotas.

Valor: reduz divida tecnica e melhora uso em dispositivos atuais.

### BKL-018 Permissoes mais granulares

Separar permissoes de relatorio, exportacao, download, atribuir responsavel e mudar situacao.

Valor: melhora governanca.

## Ordem sugerida de implementacao

1. Evoluir dashboard, notificacoes e auditoria.
2. Melhorar seguranca de anexos e permissoes granulares.
3. Criar API interna e busca global.
4. Adicionar protocolo publico e importacao de contatos.
5. Evoluir operacao visual com tags e kanban.
