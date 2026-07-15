<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GabFlow | Gestao que move resultados</title>
    <meta name="description" content="GabFlow organiza atendimentos, solicitacoes, documentos, responsaveis e prazos em uma plataforma simples para gabinetes e equipes publicas.">
    <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/img/fav.png">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/gabflow-landing.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="<?php echo base_url(); ?>">
            <img src="<?php echo base_url(); ?>assets/img/logo_01.png" alt="GabFlow">
        </a>
        <nav class="site-nav" aria-label="Navegacao principal">
            <a href="#beneficios">Beneficios</a>
            <a href="#planos">Planos</a>
            <a href="#cadastro">Cadastro</a>
            <a class="nav-login" href="<?php echo base_url(); ?>index.php/gabinetevirtual/login">Login</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-copy">
                <span class="eyebrow">GabFlow para gestao de demandas publicas</span>
                <h1>Transforme atendimentos em fluxo, prioridade e resultado.</h1>
                <p>Centralize solicitacoes, pessoas, documentos, responsaveis, prazos e historico em uma plataforma pensada para gabinetes, mandatos e equipes que precisam responder com clareza.</p>
                <div class="hero-actions">
                    <a class="button primary" href="#planos">Escolher plano</a>
                    <a class="button secondary" href="<?php echo base_url(); ?>index.php/gabinetevirtual/login">Acessar login</a>
                </div>
                <ul class="trust-list">
                    <li>Workflow configuravel</li>
                    <li>Historico auditavel</li>
                    <li>Atendimento organizado</li>
                </ul>
            </div>
            <div class="hero-panel" aria-label="Resumo do produto">
                <div class="panel-top">
                    <span>Demandas em movimento</span>
                    <strong>+42%</strong>
                </div>
                <div class="flow-card active">
                    <span class="status-dot blue"></span>
                    <div>
                        <strong>Solicitacao recebida</strong>
                        <small>Triagem e classificacao em minutos</small>
                    </div>
                </div>
                <div class="flow-card">
                    <span class="status-dot cyan"></span>
                    <div>
                        <strong>Responsavel definido</strong>
                        <small>SLA visivel para toda a equipe</small>
                    </div>
                </div>
                <div class="flow-card">
                    <span class="status-dot green"></span>
                    <div>
                        <strong>Resposta com rastreabilidade</strong>
                        <small>Historico completo por solicitacao</small>
                    </div>
                </div>
            </div>
        </section>

        <section id="beneficios" class="section">
            <div class="section-heading">
                <span class="eyebrow">Por que GabFlow</span>
                <h2>Menos planilhas soltas. Mais acompanhamento real.</h2>
            </div>
            <div class="feature-grid">
                <article>
                    <h3>Atendimento centralizado</h3>
                    <p>Cadastre pessoas, vincule documentos e acompanhe cada solicitacao em um unico lugar.</p>
                </article>
                <article>
                    <h3>Fluxo com responsaveis</h3>
                    <p>Organize status, tramitacoes e prazos para que nada fique parado sem dono.</p>
                </article>
                <article>
                    <h3>Gestao para decisao</h3>
                    <p>Prepare sua operacao para indicadores, auditoria, protocolos e relatorios executivos.</p>
                </article>
            </div>
        </section>

        <section class="section split">
            <div>
                <span class="eyebrow">Como funciona</span>
                <h2>Do primeiro contato ao encaminhamento final.</h2>
                <p>O GabFlow foi desenhado para equipes que precisam transformar entradas diarias em uma fila priorizada, transparente e facil de acompanhar.</p>
            </div>
            <ol class="steps">
                <li><strong>Receba e cadastre</strong><span>Solicitacoes, pessoas fisicas, juridicas e documentos.</span></li>
                <li><strong>Distribua e acompanhe</strong><span>Defina responsaveis, prazos e mudancas de situacao.</span></li>
                <li><strong>Responda com historico</strong><span>Consulte tudo que aconteceu antes de decidir o proximo passo.</span></li>
            </ol>
        </section>

        <section id="planos" class="section plans-section">
            <div class="section-heading">
                <span class="eyebrow">Planos</span>
                <h2>Escolha o melhor ponto de partida para sua equipe.</h2>
            </div>
            <div class="plans">
                <article class="plan">
                    <span class="plan-name">Essencial</span>
                    <strong>R$ 249</strong>
                    <small>/mes</small>
                    <p>Para equipes pequenas que querem organizar solicitacoes e contatos.</p>
                    <a class="button secondary" href="#cadastro">Comecar no Essencial</a>
                </article>
                <article class="plan featured">
                    <span class="plan-name">Gestao</span>
                    <strong>R$ 489</strong>
                    <small>/mes</small>
                    <p>Para gabinetes que precisam de fluxo, SLA, responsaveis e historico auditavel.</p>
                    <a class="button primary" href="#cadastro">Escolher Gestao</a>
                </article>
                <article class="plan">
                    <span class="plan-name">Institucional</span>
                    <strong>Sob consulta</strong>
                    <small>implantacao assistida</small>
                    <p>Para orgaos e equipes com demandas de integracao, treinamento e governanca.</p>
                    <a class="button secondary" href="#cadastro">Falar com consultor</a>
                </article>
            </div>
        </section>

        <section id="cadastro" class="section signup">
            <div>
                <span class="eyebrow">Cadastro</span>
                <h2>Pronto para ver o GabFlow em operacao?</h2>
                <p>Informe seus dados e o plano desejado. A equipe comercial pode ativar um ambiente de demonstracao e orientar os proximos passos de pagamento.</p>
            </div>
            <form class="signup-form" action="mailto:comercial@gabflow.com.br" method="post" enctype="text/plain">
                <label>Nome
                    <input type="text" name="nome" placeholder="Seu nome">
                </label>
                <label>E-mail
                    <input type="email" name="email" placeholder="voce@instituicao.gov.br">
                </label>
                <label>Plano de interesse
                    <select name="plano">
                        <option>Gestao</option>
                        <option>Essencial</option>
                        <option>Institucional</option>
                    </select>
                </label>
                <button class="button primary" type="submit">Solicitar cadastro</button>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <span>GabFlow - Gestao que move resultados</span>
        <a href="<?php echo base_url(); ?>index.php/gabinetevirtual/login">Acessar minha conta</a>
    </footer>
</body>
</html>
