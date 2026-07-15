<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="icon-user"></i>
                </span>
                <h5>Cadastro de Pessoas Físicas</h5>
            </div>
            <div class="widget-content nopadding">
                <?php if ($custom_error != '') {
                    echo '<div class="alert alert-danger">' . $custom_error . '</div>';
                } ?>
                <form action="<?php echo current_url(); ?>" id="formPessoaFisica" method="post" class="form-horizontal" >
                    <div class="control-group">
                        <label for="tratamento" class="control-label">Tratamento</label>
                        <div class="controls">
                            <input id="tratamento" type="text" name="tratamento" value="<?php echo set_value('tratamento'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="nome" class="control-label">Nome<span class="required">*</span></label>
                        <div class="controls">
                            <input id="nome" type="text" name="nome" value="<?php echo set_value('nome'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="apelido" class="control-label">Apelido</label>
                        <div class="controls">
                            <input id="apelido" type="text" name="apelido" value="<?php echo set_value('apelido'); ?>"  />
                        </div>
                    </div>

                    <div class="control-group">
                        <label for="sexo" class="control-label">Sexo<span class="required">*</span></label>
                        <div class="controls" id=sexo>
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
                            <label class="form-check-label" for="inlineRadio1">Feminino</label>
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                            <label class="form-check-label" for="inlineRadio2">Maculino</label>
                        </div>
                    </div>

                    <div class="control-group">
                        <label for="cpf" class="control-label">CPF</label>
                        <div class="controls">
                            <input id="cpf" type="text" name="cpf" value="<?php echo set_value('cpf'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="titulo_eleitor" class="control-label">Titulo Eleitor</label>
                        <div class="controls">
                            <input id="titulo_eleitor" type="text" name="titulo_eleitor" value="<?php echo set_value('titulo_eleitor'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="tel_residencial" class="control-label">Telefone Residencial<span class="required">*</span></label>
                        <div class="controls">
                            <input id="tel_residencial" type="text" name="tel_residencial" value="<?php echo set_value('tel_residencial'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="tel_celular" class="control-label">Telefone Celular</label>
                        <div class="controls">
                            <input id="tel_celular" type="text" name="tel_celular" value="<?php echo set_value('tel_celular'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="is_whatsapp" class="control-label">Whatsapp</label>
                        <div class="controls">
                            <input id="is_whatsapp" type="checkbox" name="is_whatsapp" value="<?php echo set_value('whatsapp'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="tel_comercial" class="control-label">Telefone Comercial</label>
                        <div class="controls">
                            <input id="tel_comercial" type="text" name="tel_comercial" value="<?php echo set_value('tel_comercial'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="tel_outro" class="control-label">Telefone Outro</label>
                        <div class="controls">
                            <input id="tel_outro" type="text" name="tel_outro" value="<?php echo set_value('tel_outro'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="email_principal" class="control-label">Email Principal<span class="required">*</span></label>
                        <div class="controls">
                            <input id="email_principal" type="email" name="email_principal" value="<?php echo set_value('email_principal'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="email_alternativo" class="control-label">Email Alternativo</label>
                        <div class="controls">
                            <input id="email_alternativo" type="email" name="email_alternativo" value="<?php echo set_value('email_alternativo'); ?>"  />
                        </div>
                    </div>                    
                    <div class="control-group">
                        <label for="profile_fb" class="control-label">Perfil Facebook</label>
                        <div class="controls">        
                            <input id="profile_fb" type="text" name="profile_fb" value="<?php echo set_value('profile_fb'); ?>"  />
                            <span class="icon"><i class="icon-facebook-sign icon-2x"></i></span>
                        </div>
                    </div>
                    
                    <div class="control-group" class="control-label">
                        <label for="end_cep" class="control-label">CEP<span class="required">*</span></label>
                        <div class="controls">
                            <input id="end_cep" type="text" name="end_cep" value="<?php echo set_value('end_cep'); ?>"  />
                        </div>
                    </div>
                    
                    <div class="control-group">
                        <label for="end_numero" class="control-label">Número<span class="required">*</span></label>
                        <div class="controls">
                            <input id="end_numero" type="text" name="end_numero" value="<?php echo set_value('end_numero'); ?>"  />
                        </div>
                    </div>
                    
                    <div class="control-group" class="control-label">
                        <label for="end_logradouro" class="control-label">Logradouro<span class="required">*</span></label>
                        <div class="controls">
                            <input id="end_logradouro" type="text" name="end_logradouro" value="<?php echo set_value('end_logradouro'); ?>"  />
                        </div>
                    </div>

                    <div class="control-group" class="control-label">
                        <label for="end_bairro" class="control-label">Bairro<span class="required">*</span></label>
                        <div class="controls">
                            <input id="end_bairro" type="text" name="end_bairro" value="<?php echo set_value('end_bairro'); ?>"  />
                        </div>
                    </div>

                    <div class="control-group" class="control-label">
                        <label for="end_cidade" class="control-label">Cidade<span class="required">*</span></label>
                        <div class="controls">
                            <input id="end_cidade" type="text" name="end_cidade" value="<?php echo set_value('end_cidade'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group" class="control-label">
                        <label for="end_estado" class="control-label">Estado<span class="required">*</span></label>
                        <div class="controls">
                            <input id="end_estado" type="text" name="end_estado" value="<?php echo set_value('end_estado'); ?>"  />
                        </div>
                    </div>
                    <div class="control-group" class="control-label">
                        <label for="id_profissao" class="control-label">Profissão</label>
                        <div class="controls">
                            <select name="id_profissao" id="id_profissao">
                                <option value="">Escolha uma Profissão</option>
                                <?php
                                    foreach ($profissoes as $r) {
                                        echo "<option value=" .$r->id . ">" . $r->descricao . "</option>";
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="control-group" class="control-label">
                        <label for="obs" class="control-label">Observações</label>
                        <div class="controls">
                            <textarea class="form-control" rows="5" id="obs" name="obs" value="<?php  echo set_value('obs'); ?>"> </textarea>
                        </div>
                    </div>  

                    <div class="form-actions">
                        <div class="span12">
                            <div class="span6 offset3">
                                <button type="submit" class="btn btn-success"><i class="icon-plus icon-white"></i> Adicionar</button>
                                <a href="<?php echo base_url() ?>index.php/pessoaFisica" id="" class="btn"><i class="icon-arrow-left"></i> Voltar</a>
                            </div>
                        </div>
                    </div>
                </form>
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
		$("#tel_residencial").mask("(99) 9999-9999");
		$("#tel_celular").mask("(99) 99999-9999");
        $("#tel_outro").mask("(99) 99999-9999");
        $("#tel_comercial").mask("(99) 99999-9999");
	});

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
    });

</script>