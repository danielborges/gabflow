# GabFlow - Pacote de Spec Driven Development

Este pacote resume a leitura inicial do codigo legado e organiza o conhecimento em documentos consumiveis para desenvolvimento guiado por especificacao.

## Documentos

- [Visao geral do produto](./01-visao-geral.md): contexto, atores, arquitetura e limites conhecidos.
- [Features existentes](./02-features-existentes.md): inventario funcional encontrado nos controllers, views, models e SQL.
- [Modelo de dominio e dados](./03-modelo-dominio-dados.md): entidades, relacionamentos, tabelas versionadas e lacunas de schema.
- [Especificacoes funcionais](./04-especificacoes-funcionais.md): specs em formato objetivo, com criterios de aceite.
- [Backlog sugerido](./05-backlog-sugerido.md): novas features e melhorias priorizadas para evolucao do GabFlow.

## Fontes analisadas

- `README.md` e `instruções.txt`
- `application/config/routes.php`
- `application/config/form_validation.php`
- `application/controllers/*.php`
- `application/models/*.php`
- `application/views/tema/topo.php`
- `banco.sql` e `updates/*.sql`

## Observacoes

- A aplicacao usa CodeIgniter em PHP e MySQL.
- A aplicação CodeIgniter usa apenas `application/`, conforme `index.php`. A antiga árvore duplicada `application2/` foi removida no BKL-002.
- O dump `banco.sql` cobre o nucleo MapOS, mas alguns modulos de GabFlow usados no codigo dependem de tabelas nao presentes no dump versionado.
