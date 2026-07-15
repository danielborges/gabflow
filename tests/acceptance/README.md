# Testes de aceitacao

Esta suite valida contratos criticos do GabFlow sem depender de PHP, MySQL ou servidor web local. Ela foi criada para dar uma primeira rede de seguranca no legado enquanto a aplicacao ainda nao possui PHPUnit/Composer nem ambiente automatizado completo.

## Como executar

No PowerShell, a partir da raiz do projeto:

```powershell
powershell -ExecutionPolicy Bypass -File tests/acceptance/run.ps1
```

## O que a suite cobre

- Bootstrap CodeIgniter usando `application/`.
- Remocao da arvore duplicada `application2/`.
- Nome visivel da aplicacao como GabFlow.
- Login interno e login do cliente.
- Controle de permissoes por modulo.
- Fluxo de solicitacao, anexos, acoes e tramitacoes.
- Financeiro.
- Portal do cliente.
- Schema complementar do GabFlow.
- Documentacao SDD e backlog BKL-001 a BKL-004.

## Limite conhecido

Estes testes sao de aceitacao estatica/contratual. Eles nao substituem testes end-to-end reais contra navegador e banco de dados. Quando houver PHP e MySQL no ambiente de CI, a proxima evolucao natural e adicionar uma camada que execute a aplicacao e valide respostas HTTP.
