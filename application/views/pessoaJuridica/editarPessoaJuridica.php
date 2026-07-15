<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="icon-user"></i>
                </span>
                <h5>Editar Pessoa Jurídica</h5>
            </div>
            <div class="widget-content nopadding">
                <?php if ($custom_error != '') {
                    echo '<div class="alert alert-danger">' . $custom_error . '</div>';
                }?>
                <form action="<?php echo current_url(); ?>" id="formPessoaFisica" method="post" class="form-horizontal" >
                    <div class="control-group">
                        <?php echo form_hidden('id',$result->id) ?>
                        <label for="nome" class="control-label">Nome<span class="required">*</span></label>
                        <div class="controls">
                            <input id="nome" type="text" name="nome" value="<?php echo $result->nome; ?>"  />
                        </div>
                    </div>

                   <div class="control-group">
                        <label for="cnpj" class="control-label">CNPJ</label>
                        <div class="controls">
                            <input id="cnpj" type="text" name="cnpj" value="<?php echo $result->cnpj; ?>"  />
                        </div>
                    </div>                           

                    <div class="control-group">
                       <label for="id_tipo_juridica" class="control-label">Tipo</label>
                            <div class="controls">
                                <select  name="id_tipo_juridica" id="id_tipo_juridica">
                                    <option value="">Escolha um tipo</option>
                                <?php 
                                foreach ($results as $r) {
                                    if($result->id_tipo_juridica == $r->id )
                                        echo "<option value=" .$r->id . " selected>" . $r->descricao . "</option>"; 
                                    else
                                        echo "<option value=" .$r->id . ">" . $r->descricao . "</option>";
                                }
                                ?>
                                </select>
                            </div>
                    </div>                    

                   <div class="control-group">
                        <label for="tel_primeiro" class="control-label">Telefone 1</label>
                        <div class="controls">
                            <input id="telefone_primeiro" type="text" name="tel_primeiro" value="<?php echo $result->tel_primeiro; ?>"  />
                        </div>
                    </div>                    

                   <div class="control-group">
                        <label for="tel_segundo" class="control-label">Telefone 2</label>
                        <div class="controls">
                            <input id="tel_segundo" type="text" name="tel_segundo" value="<?php echo $result->tel_segundo; ?>"  />
                        </div>
                    </div>                      

                   <div class="control-group">
                        <label for="tel_fax" class="control-label">FAX</label>
                        <div class="controls">
                            <input id="tel_fax" type="text" name="tel_fax" value="<?php echo $result->tel_fax; ?>"  />
                        </div>
                    </div> 

                    <div class="control-group">
                        <label for="tel_outro" class="control-label">Telefone Outro</label>
                        <div class="controls">
                            <input id="tel_outro" type="text" name="tel_outro" value="<?php echo $result->tel_outro; ?>"  />
                        </div>
                    </div> 

                    <div class="control-group">
                        <label for="email_principal" class="control-label">Email Principal</label>
                        <div class="controls">
                            <input id="email_principal" type="text" name="email_principal" value="<?php echo $result->email_principal; ?>"  />
                        </div>
                    </div>


                    <div class="control-group">
                        <label for="email_alternativo" class="control-label">Email Alternativo</label>
                        <div class="controls">
                            <input id="email_alternativo" type="text" name="email_alternativo" value="<?php echo $result->email_alternativo; ?>"  />
                        </div>
                    </div> 

                    <div class="control-group">
                        <label for="contato" class="control-label">Contato</label>
                        <div class="controls">
                            <input id="contato" type="text" name="contato" value="<?php echo $result->contato; ?>"  />
                        </div>
                    </div>                                       
                    <div class="control-group">
                        <label for="responsavel" class="control-label">Responsável</label>
                        <div class="controls">
                            <input id="responsavel" type="text" name="responsavel" value="<?php echo $result->responsavel; ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="tratamento" class="control-label">Tratamento</label>
                        <div class="controls">
                            <input id="tratamento" type="text" name="tratamento" value="<?php echo $result->tratamento; ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="posicao_responsavel" class="control-label">Posição</label>
                        <div class="controls">
                            <input id="posicao_responsavel" type="text" name="posicao_responsavel" value="<?php echo $result->posicao_responsavel; ?>"  />
                        </div>
                    </div>                    

                    <div class="control-group">
                        <label for="dt_posse_responsavel" class="control-label">Data Posse</label>
                        <div class="controls">
                            <input id="dt_posse_responsavel" type="text" name="dt_posse_responsavel" value="<?php echo $result->dt_posse_responsavel; ?>"  />
                        </div>
                    </div> 
                    <div class="control-group" class="control-label">
                        <label for="end_cep" class="control-label">CEP</label>
                        <div class="controls">
                            <input id="end_cep" type="text" name="end_cep" value="<?php echo $result->end_cep; ?>"  />
                        </div>
                    </div>

                    <div class="control-group" class="control-label">
                        <label for="end_logradouro" class="control-label">Logradouro</label>
                        <div class="controls">
                            <input id="end_logradouro" type="text" name="end_logradouro" value="<?php echo $result->end_logradouro; ?>"  />
                        </div>
                    </div>                      

                    <div class="control-group" class="control-label">
                        <label for="end_bairro" class="control-label">Bairro</label>
                        <div class="controls">
                            <input id="end_bairro" type="text" name="end_bairro" value="<?php echo $result->end_bairro; ?>"  />
                        </div>
                    </div>                      

                    <div class="control-group" class="control-label">
                        <label for="end_cidade" class="control-label">Cidade</label>
                        <div class="controls">
                            <input id="end_cidade" type="text" name="end_cidade" value="<?php echo $result->end_cidade; ?>"  />
                        </div>
                    </div>                     

                    <div class="control-group" class="control-label">
                        <label for="end_estado" class="control-label">Estado</label>
                        <div class="controls">
                            <input id="end_estado" type="text" name="end_estado" value="<?php echo $result->end_estado; ?>"  />
                        </div>
                    </div>                      

                    <div class="control-group">
                        <label for="end_numero" class="control-label">Número<span class="required">*</span></label>
                        <div class="controls">
                            <input id="end_numero" type="text" name="end_numero" value="<?php echo $result->end_numero; ?>"  />
                        </div>
                    </div>

                   <div class="control-group">
                        <label for="end_numero" class="control-label">Complemento<span >*</span></label>
                        <div class="controls">
                            <input id="end_complemento" type="text" name="end_complemento" value="<?php echo $result->end_complemento; ?>"  />
                        </div>
                    </div>                    
                    
              

                    <div class="form-actions">
                        <div class="span12">
                            <div class="span6 offset3">
                                <button type="submit" class="btn btn-primary"><i class="icon-ok icon-white"></i> Alterar</button>
                                <a href="<?php echo base_url() ?>index.php/pessoaJuridica" id="" class="btn"><i class="icon-arrow-left"></i> Voltar</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<script src="<?php echo base_url()?>assets/js/jquery.validate.js"></script>
<script type="text/javascript">
      $(document).ready(function(){
           $('#formPessoaFisica').validate({
            rules :{
                  nome:{ required: true}
            },
            messages:{
                  nome :{ required: 'Campo Requerido.'}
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
    });

</script>
