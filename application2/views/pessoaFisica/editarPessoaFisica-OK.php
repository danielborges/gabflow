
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
                    </ul>
                    <div class="tab-content">
                         <div class="tab-pane active" id="tab1">


                                <form action="<?php echo current_url(); ?>" id="formPessoaFisica" method="post" class="form-horizontal" >
                                    <div class="control-group">
                                        <?php echo form_hidden('id',$result->id) ?>
                                        <label for="nome" class="control-label">Nome<span class="required">*</span></label>
                                        <div class="controls">
                                            <input id="nome" type="text" name="nome" value="<?php echo $result->nome; ?>"  />
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label for="cpf" class="control-label">CPF</label>
                                        <div class="controls">
                                            <input id="cpf" type="text" name="cpf" value="<?php echo $result->cpf; ?>"  />
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label for="titulo_eleitor" class="control-label">Titulo Eleitoral</label>
                                        <div class="controls">
                                            <input id="titulo_eleitor" type="text" name="titulo_eleitor" value="<?php echo $result->titulo_eleitor; ?>"  />
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label for="tel_residencial" class="control-label">Telefone Residencial<span class="required">*</span></label>
                                        <div class="controls">
                                            <input id="tel_residencial" type="text" name="tel_residencial" value="<?php echo $result->tel_residencial; ?>"  />
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label for="tel_celular" class="control-label">Telefone Celular</label>
                                        <div class="controls">
                                            <input id="tel_celular" type="text" name="tel_celular" value="<?php echo $result->tel_celular; ?>"  />
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label for="email_principal" class="control-label">Email Principal<span></span></label>
                                        <div class="controls">
                                            <input id="email_principal" type="text" name="email_principal" value="<?php echo $result->email_principal; ?>"  />
                                        </div>
                                    </div>
                                    <div class="control-group" class="control-label">
                                        <label for="end_cep" class="control-label">CEP<span class="required">*</span></label>
                                        <div class="controls">
                                            <input id="end_cep" type="text" name="end_cep" value="<?php echo $result->end_cep; ?>"  />
                                        </div>
                                    </div>
                                                        
                                    <div class="control-group" class="control-label">
                                        <label for="end_logradouro" class="control-label">Rua<span class="required">*</span></label>
                                        <div class="controls">
                                            <input id="end_logradouro" type="text" name="end_logradouro" value="<?php echo $result->end_logradouro; ?>"  />
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label for="end_numero" class="control-label">Número<span class="required">*</span></label>
                                        <div class="controls">
                                            <input id="end_numero" type="text" name="end_numero" value="<?php echo $result->end_numero; ?>"  />
                                        </div>
                                    </div>

                                    <div class="control-group" class="control-label">
                                        <label for="bairro" class="control-label">Bairro<span class="required">*</span></label>
                                        <div class="controls">
                                            <input id="bairro" type="text" name="bairro" value="<?php echo $result->id_bairro; ?>"  />
                                        </div>
                                    </div>                  

                                    <div class="form-actions">
                                        <div class="span12">
                                            <div class="span6 offset3">
                                                <button type="submit" class="btn btn-primary"><i class="icon-ok icon-white"></i> Alterar</button>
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

                                                <label for="">Produto</label>
                                                <input type="text" class="span12" name="grupo" id="grupo" placeholder="Digite o nome do grupo" />
                                            </div>

                                            <div class="span2">
                                                <label for="">.</label>
                                                <button class="btn btn-success span12" id="btnAdicionarGrupo"><i class="icon-white icon-plus"></i> Adicionar</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="span8" id="divGrupos" style="margin-left: 0">
                                        <table class="table table-bordered" id="tblGrupos">
                                            <thead>
                                                <tr>
                                                    <th width="10%">#</th>
                                                    <th width="90%">Descrição</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                //print_r($grupos);
                                                foreach ($grupos as $g) {
                                                    
                                                   
                                                    echo '<tr>';
                                                    echo '<td>'.$g->id.'</td>';
                                                    echo '<td>'.$g->descricao.'</td>';
                                                    echo '<td><a href="" idAcao="'.$g->id.'" title="Excluir Grupo" class="btn btn-danger"><i class="icon-remove icon-white"></i></a></td>';
                                                    
                                                    echo '</tr>';
                                                }?>
                                               
                                            </tbody>
                                        </table>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script src="<?php echo base_url()?>assets/js/jquery.validate.js"></script>
<script type="text/javascript">
      $(document).ready(function(){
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
                $(element).parents('.control-group').addClass('error');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).parents('.control-group').removeClass('error');
                $(element).parents('.control-group').addClass('success');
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
        $("#cep").blur(function() {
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


      $("#formGrupos").validate({
          rules:{
             grupo: {required:true}
          },
          messages:{
             grupo: {required: 'Insira o grupo'}
          },
          submitHandler: function( form ){
             var idGrupo = parseInt($("#idGrupo").val());
             var grupo = $("#idGrupo").val();
             if(idGrupo == '' || grupo == ''){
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
                  success: function(data)
                  {
                    if(data.result == true){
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


       $(document).on('click', 'a', function(event) {
            var idPessoaGrupo = $(this).attr('idAcao');

            if((idPessoaGrupo % 1) == 0){
                $("#divGrupos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                  type: "POST",
                  url: "<?php echo base_url();?>index.php/pessoaFisica/excluirGrupo",
                  data: "idPessoaGrupo="+idPessoaGrupo,
                  dataType: 'json',
                  success: function(data)
                  {
                    if(data.result == true){
                        $( "#divGrupos" ).load("<?php echo current_url();?> #divGrupos" );
                        
                    }
                    else{
                        alert('Ocorreu um erro ao tentar excluir grupo.');
                    }
                  }
                  });
                  return false;
            }
            
       });


    });

</script>
