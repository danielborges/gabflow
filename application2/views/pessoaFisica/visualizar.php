<div class="widget-box">
    <div class="widget-title">
        <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#tab1">Dados da Pessoa Fisica</a></li>
            <li><a data-toggle="tab" href="#tab2">Solicitações</a></li>
            <div class="buttons">
                    <?php if($this->permission->checkPermission($this->session->userdata('permissao'),'ePessoaFisica')){
                        echo '<a title="Icon Title" class="btn btn-mini btn-info" href="'.base_url().'index.php/pessoaFisica/editar/'.$result->id.'"><i class="icon-pencil icon-white"></i> Editar</a>'; 
                    } ?>
                  
                    
            </div>
        </ul>
    </div>
    <div class="widget-content tab-content">
        <div id="tab1" class="tab-pane active" style="min-height: 300px">

            <div class="accordion" id="collapse-group">
                <div class="accordion-group widget-box">
                    <div class="accordion-heading">
                        <div class="widget-title">
                            <a data-parent="#collapse-group" href="#collapseGOne" data-toggle="collapse">
                                <span class="icon"><i class="icon-list"></i></span><h5>Dados Pessoais</h5>
                            </a>
                        </div>
                    </div>
                    <div class="collapse in accordion-body" id="collapseGOne">
                        <div class="widget-content">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td style="text-align: right; width: 30%"><strong>Nome</strong></td>
                                        <td><?php echo $result->nome ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right; width: 30%"><strong>Sexo</strong></td>
                                        <td><?php echo $result->sexo ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>CPF</strong></td>
                                        <td><?php echo $result->cpf ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>Titulo Eleitor</strong></td>
                                        <td><?php echo $result->titulo_eleitor ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>Data de Nascimento</strong></td>
                                        <td><?php echo date('d/m/Y',  strtotime($result->dt_nascimento)) ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>Data de Cadastro</strong></td>
                                        <td><?php echo date('d/m/Y',  strtotime($result->dt_insercao)) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="accordion-group widget-box">
                    <div class="accordion-heading">
                        <div class="widget-title">
                            <a data-parent="#collapse-group" href="#collapseGTwo" data-toggle="collapse">
                                <span class="icon"><i class="icon-list"></i></span><h5>Contatos</h5>
                            </a>
                        </div>
                    </div>
                    <div class="collapse accordion-body" id="collapseGTwo">
                        <div class="widget-content">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td style="text-align: right; width: 30%"><strong>Telefone</strong></td>
                                        <td><?php echo $result->tel_comercial ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>Celular</strong></td>
                                        <td><?php echo $result->tel_celular ?></td>
                                        <td style="text-align: right"><strong><i class="fab fa-whatsapp"></i></strong></td>
                                        <td><?php echo $result->whatsapp ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>Email</strong></td>
                                        <td><?php echo $result->email_principal ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="accordion-group widget-box">
                    <div class="accordion-heading">
                        <div class="widget-title">
                            <a data-parent="#collapse-group" href="#collapseGThree" data-toggle="collapse">
                                <span class="icon"><i class="icon-list"></i></span><h5>Endereço</h5>
                            </a>
                        </div>
                    </div>
                    <div class="collapse accordion-body" id="collapseGThree">
                        <div class="widget-content">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td style="text-align: right; width: 30%"><strong>Rua</strong></td>
                                        <td><?php echo $result->end_logradouro ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>Número</strong></td>
                                        <td><?php echo $result->end_numero ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>Bairro</strong></td>
                                        <td><?php echo $result->id_bairro ?></td>
                                    </tr>

                                    <tr>
                                        <td style="text-align: right"><strong>CEP</strong></td>
                                        <td><?php echo $result->end_cep ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!--Tab 2-->
        <div id="tab2" class="tab-pane" style="min-height: 300px">
            <?php if($this->permission->checkPermission($this->session->userdata('permissao'),'aSolicitacao')) {
                echo '<a title="Icon Title" class="btn btn-success" href="'.base_url().'index.php/solicitacao/adicionar/'.$result->id.'"><i class="icon-plus icon-white"></i> Adicionar Solicitação</a>'; 
            } ?>

            <?php if (!$results) { ?>
            
                <table class="table table-bordered ">
                    <thead>
                        <tr style="backgroud-color: #2D335B">
                            <th>#</th>
                            <th>Data Inicial</th>
                            <th>Data Final</th>
                            <th>Descricao</th>
                            <th>Defeito</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6">Nenhuma Solicitação Cadastrada</td>
                        </tr>
                    </tbody>
                </table>
                
            <?php } else { ?>

                <table class="table table-bordered ">
                    <thead>
                        <tr style="backgroud-color: #2D335B">
                            <th>#</th>
                            <th>Data Inicial</th>
                            <th>Data Final</th>
                            <th>Descricao</th>
                            <th>Defeito</th>
                            <th></th>
                        </tr>
                    </thead>
                <tbody>
            <?php
                foreach ($results as $r) {
                    $dt_inicio = date(('d/m/Y'), strtotime($r->dt_inicio));
                    $dt_fim = date(('d/m/Y'), strtotime($r->dt_fim));
                    echo '<tr>';
                    echo '<td>' . $r->id . '</td>';
                    echo '<td>' . $dt_inicio . '</td>';
                    echo '<td>' . $dt_fim . '</td>';
                    echo '<td>' . $r->descricao . '</td>';
                    echo '<td>' . $r->id_tp_solicitacao . '</td>';

                    echo '<td>';
                    if($this->permission->checkPermission($this->session->userdata('permissao'),'vSolicitacao')) {
                        echo '<a href="' . base_url() . 'index.php/solicitacao/visualizar/' . $r->id . '" style="margin-right: 1%" class="btn tip-top" title="Ver mais detalhes"><i class="icon-eye-open"></i></a>'; 
                        //echo '<a href="' . base_url() . 'index.php/pessoaFisica/visualizar/' .$r->id . '" style="margin-right: 1%" class="btn tip-top" title="Ver mais detalhes"><i class="icon-eye-open"></i></a>'; 
                    }
                    if($this->permission->checkPermission($this->session->userdata('permissao'),'eSolicitacao')) {
                        echo '<a href="' . base_url() . 'index.php/solicitacao/editar/' . $r->id . '" class="btn btn-info tip-top" title="Editar Solicitação"><i class="icon-pencil icon-white"></i></a>'; 
                    }
                    
                    echo  '</td>';
                    echo '</tr>';
                } ?>
                            <tr>

                            </tr>
                        </tbody>
                    </table>
            <?php  } ?>
        </div>
    </div>
</div>