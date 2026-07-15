
<link rel="stylesheet" href="<?php echo base_url();?>assets/js/jquery-ui/css/smoothness/jquery-ui-1.9.2.custom.css" />
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery-ui/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery.validate.js"></script>
<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="icon-tags"></i>
                </span>
                <h5>Editar Pessoa Física</h5>
            </div>
            <div class="widget-content nopadding">
                <?php if ($custom_error != '') {
                    echo '<div class="alert alert-danger">' . $custom_error . '</div>';
                } ?>


                <div class="span12" id="divPessoaFisicaGrupos" style=" margin-left: 0">
                    <ul class="nav nav-tabs">
                        <li class="active" id="tabPessoaFisica"><a href="#tab1" data-toggle="tab">Dados da Pessoa Física</a></li>
                        <li id="tabGrupos"><a href="#tab2" data-toggle="tab">Grupos</a></li>
                        <li id="tabCargos"><a href="#tab3" data-toggle="tab">Cargos</a></li>
                        <li id="tabPartidos"><a href="#tab4" data-toggle="tab">Partidos</a></li>
                        <li id="tabSolicitacoes"><a href="#tab5" data-toggle="tab">Solicitações</a></li>
                        <li id="tabContatos"><a href="#tab6" data-toggle="tab">Contatos Realizados</a></li>
                    </ul>
                    <div class="tab-content">
                         <div class="tab-pane active" id="tab1">
                            <form action="<?php echo current_url(); ?>" id="formPessoaFisica" method="post" class="form-horizontal gabflow-person-form" >
                                <div class="control-group2">
                                    <label for="tratamento" class="control-label">Tratamento</label>
                                    <div class="controls">
                                        <input id="tratamento" type="text" name="tratamento" value="<?php echo $result->tratamento; ?>"/>
                                    </div>
                                </div>

                                <div class="control-group2">
                                    <?php echo form_hidden('id',$result->id) ?>
                                    <label for="nome" class="control-label">Nome<span class="required">*</span></label>
                                    <div class="controls">
                                        <input id="nome" type="text" name="nome" value="<?php echo $result->nome; ?>"  />
                                    </div>
                                </div>
                                <div class="control-group2">
                                    <label for="apelido" class="control-label">Apelido</label>
                                    <div class="controls">
                                        <input id="apelido" type="text" name="apelido" value="<?php echo $result->apelido; ?>"  />
                                    </div>
                                </div>

                                <div class="control-group2">
                                    <label for="sexo" class="control-label">Identidade de Gênero</label>
                                    <div class="controls">
                                        <select id="sexo" name="sexo">
                                            <option value="">Selecione uma opção</option>
                                            <option value="Masculino" <?php echo ($result->sexo == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                                            <option value="Feminino" <?php echo ($result->sexo == 'Feminino') ? 'selected' : ''; ?>>Feminino</option>
                                            <option value="Prefiro não responder" <?php echo ($result->sexo == 'Prefiro não responder') ? 'selected' : ''; ?>>Prefiro não responder</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="control-group2">
                                    <label for="cpf" class="control-label">CPF</label>
                                    <div class="controls">
                                        <input id="cpf" type="text" name="cpf" value="<?php echo $result->cpf; ?>"  />
                                    </div>
                                </div>
                                <div class="control-group2">
                                    <label for="titulo_eleitor" class="control-label">Titulo Eleitoral</label>
                                    <div class="controls">
                                        <input id="titulo_eleitor" type="text" name="titulo_eleitor" value="<?php echo $result->titulo_eleitor; ?>"  />
                                    </div>
                                </div>
                                <div class="control-group2 gabflow-field-wide">
                                    <label for="tel_residencial" class="control-label">Telefone<span class="required">*</span></label>
                                    <div class="controls">
                                        <div class="phone-whatsapp-row">
                                            <input id="tel_residencial" type="text" name="tel_residencial" value="<?php echo $result->tel_residencial; ?>" placeholder="(00) 00000-0000" />
                                            <label class="checkbox inline whatsapp-check" for="whatsapp">
                                                <input id="whatsapp" type="checkbox" name="whatsapp" value="1" <?php echo ($result->whatsapp != '') ? 'checked' : ''; ?> />
                                                WhatsApp
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="control-group2">
                                    <label for="email_principal" class="control-label">Email Principal<span></span></label>
                                    <div class="controls">
                                        <input id="email_principal" type="text" name="email_principal" value="<?php echo $result->email_principal; ?>"  />
                                    </div>
                                </div>
                                <div class="control-group2" class="control-label">
                                    <label for="end_cep" class="control-label">CEP<span class="required">*</span></label>
                                    <div class="controls">
                                        <input id="end_cep" type="text" name="end_cep" value="<?php echo $result->end_cep; ?>"  />
                                    </div>
                                </div>
                                                    
                                <div class="control-group2" class="control-label">
                                    <label for="end_logradouro" class="control-label">Rua<span class="required">*</span></label>
                                    <div class="controls">
                                        <input id="end_logradouro" type="text" name="end_logradouro" value="<?php echo $result->end_logradouro; ?>"  />
                                    </div>
                                </div>

                                <div class="control-group2">
                                    <label for="end_numero" class="control-label">Número<span class="required">*</span></label>
                                    <div class="controls">
                                        <input id="end_numero" type="text" name="end_numero" value="<?php echo $result->end_numero; ?>"  />
                                    </div>
                                </div>

                                <div class="control-group" class="control-label">
                                    <label for="end_bairro" class="control-label">Bairro<span class="required">*</span></label>
                                    <div class="controls">
                                        <input id="end_bairro" type="text" name="end_bairro" value="<?php echo $result->end_bairro; ?>"  />
                                    </div>
                                </div>
                                <div class="control-group" class="control-label">
                                    <label for="end_cidade" class="control-label">Cidade<span class="required">*</span></label>
                                    <div class="controls">
                                        <input id="end_cidade" type="text" name="end_cidade" value="<?php echo $result->end_cidade; ?>"  />
                                    </div>
                                </div>
                                <div class="control-group" class="control-label">
                                    <label for="end_estado" class="control-label">Estado<span class="required">*</span></label>
                                    <div class="controls">
                                        <input id="end_estado" type="text" name="end_estado" value="<?php echo $result->end_estado; ?>" />
                                    </div>
                                </div>            
                                <div class="control-group" class="control-label">
                                    <label for="obs" class="control-label">Observações</label>
                                    <div class="controls">
                                        <textarea class="form-control" rows="5" id="obs" name="obs" value="<?php echo $result->obs; ?>" ></textarea>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <div class="span12">
                                        <div class="span6 offset3">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="icon-ok icon-white"></i> Alterar
                                            </button>

                                            <a href="<?php echo base_url() ?>index.php/pessoaFisica" id="" class="btn"><i class="icon-arrow-left"></i> Voltar</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                         </div>
                        <!--Grupos-->
                        <div class="tab-pane" id="tab2">
                            <div class="span12 well" style="padding: 1%; margin-left: 0">   

                                    <div class="span12 well" style="padding: 1%; margin-left: 0">
                                        <form id="formGrupos" action="<?php echo base_url() ?>index.php/pessoaFisica/adicionarGrupo" method="post">
                                            <div class="span8">
                                                <input type="hidden" name="idGrupo" id="idGrupo" />
                                                <input type="hidden" name="idPessoaFisica" id="idPessoaFisica" value="<?php echo $result->id?>" />

                                                <label for="">Grupo</label>
                                                <input type="text" class="span12" name="grupo" id="grupo" placeholder="Digite o nome do grupo" />
                                            </div>

                                            <div class="span2">
                                                <label for="">.</label>
                                                <button class="btn btn-success span12" id="btnAdicionarGrupo"><i class="icon-white icon-plus"></i> Adicionar</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="span12" id="divGrupos" style="margin-left: 0">
                                        <table class="table table-bordered" id="tblGrupos">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Descrição</th>
                                                    <th>Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    foreach ($grupos as $g) {                                                 
                                                        echo '<tr>';
                                                        echo '<td>'.$g->id.'</td>';
                                                        echo '<td>'.$g->descricao.'</td>';
                                                        echo '<td><a href="" idAcao="'.$g->id.'" title="Excluir Grupo" class="btn btn-danger"><i class="icon-remove icon-white"></i></a></td>';
                                                        
                                                        echo '</tr>';
                                                    }
                                                ?>                                               
                                            </tbody>
                                        </table>
                                    </div>
                            </div>
                        </div>

                        <!--Cargos-->
                        <div class="tab-pane" id="tab3">
                            <div class="span12 well" style="padding: 1%; margin-left: 0">   
                                <div class="span12 well" style="padding: 1%; margin-left: 0">   
                                    <form id="formCargos" action="<?php echo base_url() ?>index.php/pessoaFisica/adicionarCargo" class="form-horizontal" method="post">
                                        <input type="hidden" name="idCargo" id="idCargo" />
                                        <input type="hidden" name="idPessoaJuridica" id="idPessoaJuridica" />
                                        <input type="hidden" name="idPessoaFisica" id="idPessoaFisica" value="<?php echo $result->id?>" />

                                        <div class="span11" style="text-align: right">
                                            <button class="btn btn-success" id="btnAdicionarCargo"><i class="icon-white icon-plus"></i> Adicionar</button>
                                        </div>

                                        <div class="control-group2">
                                            <label for="cargo" class="control-label">Cargo</label>
                                            <div class="controls">
                                                <input type="text" name="cargo" id="cargo" placeholder="Digite o nome do cargo" />
                                            </div>
                                        </div>

                                        <div class="control-group2">
                                            <label for="pessoaJuridica" class="control-label">Pessoa Jurídica</label>
                                            <div class="controls">
                                                <input type="text" name="pessoaJuridica" id="pessoaJuridica" placeholder="Digite o nome da Pessoa Jurídica referente ao Cargo" />
                                            </div>
                                        </div>

                                    </form>
                                </div>                                
                                <div class="span12 well" style="padding: 1%; margin-left: 0">   
                                    <div class="span12" id="divCargos" style="margin-left: 0">
                                        <table class="table table-bordered" id="tblCargos">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Cargo</th>
                                                    <th>Empresa</th>
                                                    <th>Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    foreach ($cargos as $c) {                                                 
                                                        echo '<tr>';
                                                        echo '<td>'.$c->id.'</td>';
                                                        echo '<td>'.$c->descricao_cargo.'</td>';
                                                        echo '<td>'.$c->nome_empresa.'</td>';
                                                        echo '<td><a href="" idAcao="'.$c->id.'" title="Excluir Cargo" class="btn btn-danger"><i class="icon-remove icon-white"></i></a></td>';
                                                        
                                                        echo '</tr>';
                                                }?>
                                               
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- Fecha a DIV tab-pane -->

                        <!--Partidos-->
                        <div class="tab-pane" id="tab4">
                            <div class="span12 well" style="padding: 1%; margin-left: 0">   
                                <div class="span12 well" style="padding: 1%; margin-left: 0">
                                    <form id="formPartidos" action="<?php echo base_url() ?>index.php/pessoaFisica/adicionarPartido" method="post">
                                        <div class="span10">
                                            <input type="hidden" name="idPartido" id="idPartido" />
                                            <input type="hidden" name="idPessoaFisica" id="idPessoaFisica" value="<?php echo $result->id?>" />

                                            <label for="">Partido</label>
                                            <input type="text" class="span12" name="partido" id="partido" placeholder="Digite o nome do Partido" />
                                        </div>

                                        <div class="span2">
                                            <label for="">.</label>
                                            <button class="btn btn-success span12" id="btnAdicionarPartido"><i class="icon-white icon-plus"></i> Adicionar</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="span12" id="divPartidos" style="margin-left: 0">
                                    <table class="table table-bordered" id="tblPartidos">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Partido</th>
                                                <th>Sigla</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach ($partidos as $p) {                                             
                                                echo '<tr>';
                                                echo '<td>'.$p->id.'</td>';
                                                echo '<td>'.$p->descricao.'</td>';
                                                echo '<td>'.$p->sigla.'</td>';
                                                echo '<td><a href="" idAcao="'.$p->id.'" title="Excluir Partido" class="btn btn-danger"><i class="icon-remove icon-white"></i></a></td>';
                                                
                                                echo '</tr>';
                                            }?>
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div id="tab5" class="tab-pane" style="min-height: 300px">
                            <?php if($this->permission->checkPermission($this->session->userdata('permissao'),'aSolicitacao')) {
                                echo '<a title="Icon Title" class="btn btn-success" href="'.base_url().'index.php/solicitacao/adicionar/'.$result->id.'"><i class="icon-plus icon-white"></i> Adicionar Solicitação</a>'; 
                            } ?>

                            <?php if (!$solicitacoes) { ?>
                            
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
                                foreach ($solicitacoes as $r) {
                                    $dt_inicio = date(('d/m/Y'), strtotime($r->dt_inicio));
                                    $dt_fim = date(('d/m/Y'), strtotime($r->dt_fim));
                                    echo '<tr>';
                                    echo '<td>' . $r->id . '</td>';
                                    echo '<td>' . $dt_inicio . '</td>';
                                    echo '<td>' . $dt_fim . '</td>';
                                    echo '<td>' . $r->descricao . '</td>';
                                    echo '<td>' . $r->id_tp_solicitacao . '</td>';

                                    echo '<td>';
                                    if ($this->permission->checkPermission($this->session->userdata('permissao'),'vSolicitacao')) {
                                        echo '<a href="' . base_url() . 'index.php/solicitacao/visualizar/' . $r->id . '" style="margin-right: 1%" class="btn tip-top" title="Ver mais detalhes"><i class="icon-eye-open"></i></a>'; 
                                    }

                                    if ($this->permission->checkPermission($this->session->userdata('permissao'),'eSolicitacao')) {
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
            .
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url()?>assets/js/jquery.validate.js"></script>
<script src="<?php echo base_url()?>assets/js/jquery.mask.min.js"></script>

<script type="text/javascript">

    jQuery(function ($) {
        $("#cpf").mask("999.999.999-99");
        $("#titulo_eleitor").mask("999999999999");
        $("#end_cep").mask("99999-999");
        $("#tel_residencial").mask("(99) 99999-9999");
    });

    $(document).ready(function() {
        $('#formPessoaFisica').validate({
            rules :{
                  nome:{ required: true},
                  tel_residencial:{ required: true},
                  email_principal:{ required: true},
                  end_cep:{ required: true}
            },
            messages:{
                  nome :{ required: 'Campo Requerido.'},
                  tel_residencial:{ required: 'Campo Requerido.'},
                  email_principal:{ required: 'Campo Requerido.'},
                  end_cep:{ required: 'Campo Requerido.'}
            },

            errorClass: "help-inline",
            errorElement: "span",
            highlight:function(element, errorClass, validClass) {
                $(element).parents('.control-group2').addClass('error');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).parents('.control-group2').removeClass('error');
                $(element).parents('.control-group2').addClass('success');
            }
        });
    });
</script>

<script type="text/javascript" >

    $(document).ready(function() {

        function limpa_formulario_cep() {
            // Limpa valores do formulário de cep.
            $("#end_logradouro").val("");
            $("#end_bairro").val("");
            $("#end_cidade").val("");
            $("#end_estado").val("");
        }
        
        //Quando o campo cep perde o foco.
        $("#end_cep").blur(function() {
            //Nova variável "cep" somente com dígitos.
            var cep = $(this).val().replace(/\D/g, '');

            //Verifica se campo cep possui valor informado.
            if (cep != "") {
                //Expressão regular para validar o CEP.
                var validacep = /^[0-9]{8}$/;

                //Valida o formato do CEP.
                if(validacep.test(cep)) {
                    //Preenche os campos com "..." enquanto consulta webservice.
                    $("#end_logradouro").val("...");
                    $("#end_bairro").val("...");
                    $("#end_cidade").val("...");
                    $("#end_estado").val("...");

                    //Consulta o webservice viacep.com.br/
                    $.getJSON("https://viacep.com.br/ws/"+ cep +"/json/?callback=?", function(dados) {

                        if (!("erro" in dados)) {
                            //Atualiza os campos com os valores da consulta.
                            $("#end_logradouro").val(dados.logradouro);
                            $("#end_bairro").val(dados.bairro);
                            $("#end_cidade").val(dados.localidade);
                            $("#end_estado").val(dados.uf);
                            document.getElementById("end_numero").focus();
                        } //end if.
                        else {
                            //CEP pesquisado não foi encontrado.
                            limpa_formulario_cep();
                            alert("CEP não encontrado.");
                        }
                    });
                } //end if.
                else {
                    //cep é inválido.
                    limpa_formulario_cep();
                    alert("Formato de CEP inválido.");
                }
            } //end if.
            else {
                //cep sem valor, limpa formulário.
                limpa_formulario_cep();
            }
        });

     $("#grupo").autocomplete({
            source: "<?php echo base_url(); ?>index.php/pessoaFisica/autoCompleteGrupo/<?php echo $result->id; ?>",
            minLength: 2,
            select: function( event, ui ) {
                 $("#idGrupo").val(ui.item.id);               
            }
      });

    $("#cargo").autocomplete({
        source: "<?php echo base_url(); ?>index.php/cargo/autoCompleteCargo/",
        minLength: 2,
        select: function( event, ui ) {
            $("#idCargo").val(ui.item.id);               
        }
    });

    $("#partido").autocomplete({
        source: "<?php echo base_url(); ?>index.php/partido/autoCompletePartido/",
        minLength: 2,
        select: function( event, ui ) {
            $("#idPartido").val(ui.item.id);               
        }
    });

    $("#pessoaJuridica").autocomplete({
        source: "<?php echo base_url(); ?>index.php/pessoaJuridica/autoCompletePessoaJuridica/",
        minLength: 2,
        select: function( event, ui ) {
            $("#idPessoaJuridica").val(ui.item.id);               
        }
    });

    $("#formGrupos").validate({
        rules:{
            grupo: {required:true}
        },
        messages:{
            grupo: {required: 'Insira o grupo'}
        },
        submitHandler: function( form ) {
            var idGrupo = parseInt($("#idGrupo").val());
            var grupo = $("#grupo").val();

            if(idGrupo == '' || grupo == '') {
                alert('Grupo inválido. Selecione novamente !');
            }
            else{
                var dados = $( form ).serialize();
                $("#divGrupos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url();?>index.php/pessoaFisica/adicionarGrupo",
                    data: dados,
                    dataType: 'json',
                    success: function(data) {
                        if(data.result == true) {
                            $( "#divGrupos" ).load("<?php echo current_url();?> #divGrupos" );
                            $("#grupo").val('');
                            $("#IdGrupo").val('');
                            $("#grupo").val('').focus();
                        }
                        else{
                            alert('Ocorreu um erro ao tentar adicionar grupo.');
                        }
                    }
                });

                return false;
            }
        }
    });

    $("#formPartidos").validate({
        rules:{
            partido: {required:true}
        },
        messages:{
            partido: {required: 'Insira o partido'}
        },
        submitHandler: function( form ) {
            var idPartido = parseInt($("#idPartido").val());
            var partido = $("#partido").val();

            if (idPartido == '' || partido == '') {
                alert('Partido inválido. Selecione novamente!');
            } else {
                var dados = $( form ).serialize();

                $("#divPartidos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url();?>index.php/pessoaFisica/adicionarPartido",
                    data: dados,
                    dataType: 'json',
                    success: function(data) {
                        if (data.result == true) {
                            $("#divPartidos").load("<?php echo current_url();?> #divPartidos" );
                            $("#partido").val('');
                            $("#idPartido").val('');
                            $("#partido").val('').focus();
                        } else {
                            alert('Ocorreu um erro ao tentar adicionar o partido.');
                        }
                    }
                });
                return false;
            }
        }
    });

    $("#formCargos").validate({   
        rules:{
            cargo: {required:true},
            pessoaJuridica: {required:true}
        },
        messages:{
            cargo: {required: 'Insira o cargo'},
            pessoaJuridica: {required: 'Insira a empresa correspondente ao Cargo'}
        },
        submitHandler: function( form ) {
            var idCargo = parseInt($("#idCargo").val());
            var idPessoaJuridica = parseInt($("#idPessoaJuridica").val());

            if(idCargo == '' || idPessoaJuridica == '') {
                alert('Cargo ou Empresa inválida. Selecione novamente!');
            }
            else{
                var dados = $( form ).serialize();

                $("#divCargos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url();?>index.php/pessoaFisica/adicionarCargo",
                    data: dados,
                    dataType: 'json',
                    success: function(data) {
                        if (data.result == true) {
                            $("#divCargos").load("<?php echo current_url();?> #divCargos" );
                            $("#cargo").val('');
                            $("#idCargo").val('');
                            $("#pessoaJuridica").val('');
                            $("#idPessoaJuridica").val('');
                            $("#cargo").val('').focus();
                        } else {
                            alert('Ocorreu um erro ao tentar adicionar o cargo.');
                        }
                    }
                });
                return false;
            }
        }
    });



    $(document).on('click', 'a', function(event) {

            var idPessoaGrupo = $(this).attr('idAcao');

            if((idPessoaGrupo % 1) == 0) {
                $("#divGrupos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url();?>index.php/pessoaFisica/excluirGrupo",
                    data: "idPessoaGrupo="+idPessoaGrupo,
                    dataType: 'json',
                    success: function(data)
                    {
                        if (data.result == true) {
                            $( "#divGrupos" ).load("<?php echo current_url();?> #divGrupos" );
                        }
                        else {
                            alert('Ocorreu um erro ao tentar excluir grupo.');
                        }
                    }
                });
                return false;
            }            
       });
    });

</script>
