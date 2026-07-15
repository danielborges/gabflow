param(
    [string]$Root = (Resolve-Path (Join-Path $PSScriptRoot "..\..")).Path
)

$ErrorActionPreference = "Stop"

$script:Passed = 0
$script:Failed = 0
$script:Failures = New-Object System.Collections.Generic.List[string]

function Get-Text {
    param([string]$Path)
    $fullPath = Join-Path $Root $Path
    if (-not (Test-Path -LiteralPath $fullPath)) {
        throw "Arquivo nao encontrado: $Path"
    }
    return Get-Content -LiteralPath $fullPath -Raw -Encoding UTF8
}

function Assert-True {
    param(
        [bool]$Condition,
        [string]$Message
    )

    if (-not $Condition) {
        throw $Message
    }
}

function Assert-FileExists {
    param([string]$Path)
    Assert-True (Test-Path -LiteralPath (Join-Path $Root $Path)) "Arquivo esperado nao existe: $Path"
}

function Assert-Contains {
    param(
        [string]$Path,
        [string]$Pattern,
        [string]$Message
    )

    $content = Get-Text $Path
    Assert-True ($content -match $Pattern) $Message
}

function Test-Case {
    param(
        [string]$Name,
        [scriptblock]$Body
    )

    try {
        & $Body
        $script:Passed++
        Write-Host "[PASS] $Name" -ForegroundColor Green
    }
    catch {
        $script:Failed++
        $script:Failures.Add("[FAIL] $Name - $($_.Exception.Message)")
        Write-Host "[FAIL] $Name" -ForegroundColor Red
        Write-Host "       $($_.Exception.Message)" -ForegroundColor Red
    }
}

Test-Case "Bootstrap usa application como unica pasta ativa" {
    Assert-Contains "index.php" "\`$application_folder\s*=\s*'application';" "index.php deve apontar para application/"
    Assert-True (-not (Test-Path -LiteralPath (Join-Path $Root "application2"))) "application2/ nao deve existir apos BKL-002"
}

Test-Case "Identidade visual usa GabFlow" {
    Assert-Contains "application/views/tema/topo.php" "<title>GabFlow</title>" "Titulo principal deve ser GabFlow"
    Assert-Contains "application/views/tema/topo.php" "&copy; GabFlow" "Rodape deve usar GabFlow"
    Assert-Contains "application/views/gabinetevirtual/login.php" "<title>GabFlow</title>" "Login deve usar GabFlow"
}

Test-Case "Login interno valida email, senha e cria sessao autenticada" {
    Assert-Contains "application/controllers/Gabinetevirtual.php" "set_rules\('email','E-mail','valid_email\|required\|trim'\)" "Login interno deve validar email"
    Assert-Contains "application/controllers/Gabinetevirtual.php" "set_rules\('senha','Senha','required\|trim'\)" "Login interno deve validar senha"
    Assert-Contains "application/models/Gabinetevirtual_model.php" "where\('situacao',\s*1\)" "Login deve aceitar somente usuarios ativos"
    Assert-Contains "application/controllers/Gabinetevirtual.php" "'logado'\s*=>\s*TRUE" "Login deve marcar sessao como logada"
}

Test-Case "Portal do cliente valida email/documento e protege dados por cliente" {
    Assert-Contains "application/controllers/Mine.php" "set_rules\('email','Email','valid_email\|required\|trim'\)" "Portal deve validar email"
    Assert-Contains "application/controllers/Mine.php" "set_rules\('documento','Documento','required\|trim'\)" "Portal deve validar documento"
    Assert-Contains "application/controllers/Mine.php" "'conectado'\s*=>\s*TRUE" "Portal deve criar sessao conectada"
    Assert-Contains "application/controllers/Mine.php" "idClientes\s*!=\s*\`$this->session->userdata\('cliente_id'\)" "Portal deve impedir acesso a OS de outro cliente"
    Assert-Contains "application/controllers/Mine.php" "clientes_id\s*!=\s*\`$this->session->userdata\('cliente_id'\)" "Portal deve impedir acesso a compra de outro cliente"
}

Test-Case "Biblioteca de permissao interpreta perfis serializados" {
    Assert-Contains "application/libraries/Permission.php" "function checkPermission" "Biblioteca deve expor checkPermission"
    Assert-Contains "application/libraries/Permission.php" "unserialize" "Permissoes devem carregar perfil serializado"
    Assert-Contains "application/libraries/Permission.php" "\`$this->Permission\[0\]\[\`$atividade\]\s*==\s*1" "Permissao deve aceitar somente flag 1"
}

Test-Case "Controllers criticos exigem permissao por acao" {
    $requirements = @(
        @{ File = "application/controllers/Solicitacao.php"; Permissions = @("aSolicitacao", "eSolicitacao", "vSolicitacao", "dSolicitacao") },
        @{ File = "application/controllers/Financeiro.php"; Permissions = @("aLancamento", "eLancamento", "vLancamento", "dLancamento") },
        @{ File = "application/controllers/Arquivos.php"; Permissions = @("aArquivo", "eArquivo", "vArquivo", "dArquivo") },
        @{ File = "application/controllers/Usuarios.php"; Permissions = @("cUsuario") },
        @{ File = "application/controllers/Permissoes.php"; Permissions = @("cPermissao") }
    )

    foreach ($item in $requirements) {
        $content = Get-Text $item.File
        foreach ($permission in $item.Permissions) {
            Assert-True ($content -match [regex]::Escape("'$permission'")) "$($item.File) deve verificar $permission"
        }
    }
}

Test-Case "Solicitacao cobre cadastro, edicao, anexos, acoes e tramitacao" {
    Assert-Contains "application/config/form_validation.php" "'solicitacao'\s*=>\s*array" "Validacao de solicitacao deve existir"
    Assert-Contains "application/controllers/Solicitacao.php" "function adicionar\(" "Solicitacao deve ter cadastro"
    Assert-Contains "application/controllers/Solicitacao.php" "function editar\(" "Solicitacao deve ter edicao"
    Assert-Contains "application/controllers/Solicitacao.php" "public function anexar\(" "Solicitacao deve ter anexos"
    Assert-Contains "application/controllers/Solicitacao.php" "public function adicionarAcao\(" "Solicitacao deve registrar acoes"
    Assert-Contains "application/models/Solicitacao_model.php" "inserirTramitacao" "Solicitacao deve registrar tramitacao"
    Assert-Contains "application/models/Solicitacao_model.php" "getTramitacoes" "Solicitacao deve consultar tramitacoes"
}

Test-Case "Workflow formal valida transicoes, responsavel, SLA e auditoria" {
    Assert-Contains "application/models/Solicitacao_model.php" "function getTransicaoWorkflow" "Model deve buscar transicao de workflow"
    Assert-Contains "application/models/Solicitacao_model.php" "function countTransicoesWorkflow" "Model deve identificar workflow ativo"
    Assert-Contains "application/models/Solicitacao_model.php" "function calcularPrazoSla" "Model deve calcular prazo de SLA"
    Assert-Contains "application/models/Solicitacao_model.php" "solicitacao_workflow_transicao" "Model deve usar tabela de workflow"
    Assert-Contains "application/controllers/Solicitacao.php" "getTransicaoWorkflow" "Edicao deve validar transicao configurada"
    Assert-Contains "application/controllers/Solicitacao.php" "responsavel_obrigatorio" "Edicao deve respeitar responsavel obrigatorio"
    Assert-Contains "application/controllers/Solicitacao.php" "id_situacao_origem" "Tramitacao deve registrar situacao de origem"
    Assert-Contains "application/controllers/Solicitacao.php" "dt_prazo_sla" "Tramitacao deve registrar prazo de SLA"
    Assert-Contains "application/views/solicitacao/editarSolicitacao.php" "descricao_origem" "Historico deve exibir origem da tramitacao"
    Assert-Contains "application/views/solicitacao/editarSolicitacao.php" "dt_prazo_sla" "Historico deve exibir SLA quando houver"
}

Test-Case "Financeiro cobre receitas, despesas, edicao e exclusao" {
    Assert-Contains "application/controllers/Financeiro.php" "function adicionarReceita\(" "Financeiro deve cadastrar receita"
    Assert-Contains "application/controllers/Financeiro.php" "function adicionarDespesa\(" "Financeiro deve cadastrar despesa"
    Assert-Contains "application/controllers/Financeiro.php" "public function editar\(" "Financeiro deve editar lancamento"
    Assert-Contains "application/controllers/Financeiro.php" "public function excluirLancamento\(" "Financeiro deve excluir lancamento"
    Assert-Contains "application/config/form_validation.php" "'receita'\s*=>\s*array" "Validacao de receita deve existir"
    Assert-Contains "application/config/form_validation.php" "'despesa'\s*=>\s*array" "Validacao de despesa deve existir"
}

Test-Case "Schema complementar do GabFlow cobre tabelas criticas" {
    Assert-FileExists "updates/create_gabinete_virtual_schema.sql"
    $schema = Get-Text "updates/create_gabinete_virtual_schema.sql"
    $tables = @(
        "pessoa_fisica",
        "pessoa_juridica",
        "solicitacao",
        "solicitacao_acao",
        "solicitacao_tramitacao",
        "solicitacao_workflow_transicao",
        "situacao_solicitacao",
        "documentos",
        "id_situacao_origem",
        "id_situacao_destino",
        "id_usuario_responsavel",
        "sla_horas",
        "dt_prazo_sla"
    )

    foreach ($table in $tables) {
        Assert-True ($schema -match [regex]::Escape($table)) "Schema complementar deve mencionar $table"
    }
}

Test-Case "Nao existem atalhos visiveis para rotas de contatos sem controller" {
    Assert-True (-not (Test-Path -LiteralPath (Join-Path $Root "application/controllers/Contatos.php"))) "Nao deve existir controller Contatos parcial"
    Assert-Contains "application/views/tema/topo.php" "index\.php/solicitacao" "Menu principal deve manter solicitacoes"

    $menu = Get-Text "application/views/tema/topo.php"
    $dashboard = Get-Text "application/views/gabinetevirtual/painel.php"
    Assert-True ($menu -notmatch "index\.php/contatos?") "Menu principal nao deve apontar para contato/contatos"
    Assert-True ($dashboard -notmatch "index\.php/contatos?") "Dashboard nao deve apontar para contato/contatos"
    Assert-True ($dashboard -match "index\.php/arquivos") "Dashboard deve apontar para Arquivos no atalho ajustado"
}

Test-Case "Backlog SDD lista apenas features pendentes" {
    $backlog = Get-Text "docs/sdd/05-backlog-sugerido.md"
    foreach ($item in @("BKL-001", "BKL-002", "BKL-003", "BKL-004", "BKL-005", "BKL-006")) {
        Assert-True ($backlog -notmatch "$item") "Backlog sugerido nao deve listar feature ja implementada: $item"
    }
    foreach ($item in @("BKL-007", "BKL-008", "BKL-009", "BKL-010", "BKL-011", "BKL-012", "BKL-013", "BKL-014", "BKL-015", "BKL-016", "BKL-017", "BKL-018")) {
        Assert-True ($backlog -match "$item") "Backlog deve manter feature pendente: $item"
    }
    Assert-True ($backlog -notmatch "Status: implementado") "Backlog sugerido nao deve conter itens com status implementado"
}

Write-Host ""
Write-Host "Resultado: $script:Passed aprovados, $script:Failed falharam."

if ($script:Failed -gt 0) {
    Write-Host ""
    foreach ($failure in $script:Failures) {
        Write-Host $failure -ForegroundColor Red
    }
    exit 1
}

exit 0
