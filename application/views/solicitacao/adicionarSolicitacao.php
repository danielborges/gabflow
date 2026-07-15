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
                <h5>Cadastro de Solicitação</h5>
            </div>
            <div class="widget-content nopadding">                

                <div class="span12" id="divProdutosServicos" style=" margin-left: 0">
                    <ul class="nav nav-tabs">
                        <li class="active" id="tabDetalhes"><a href="#tab1" data-toggle="tab">Detalhes da Solicitação</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab1">

                            <div class="span12" id="divCadastrarSolicitacao">
                                <?php if($custom_error == true){ ?>
                                <div class="span12 alert alert-danger" id="divInfo" style="padding: 1%;">Dados incompletos, verifique os campos com asterisco ou se selecionou corretamente pessoa física e responsável.</div>
                                <?php } ?>
                                <form action="<?php echo current_url(); ?>" method="post" id="formSolicitacao">

                                    <div class="span12" style="padding: 1%">
                                        <div class="span6 control-group">
                                            <label for="pessoaFisica">Pessoa Física<span class="required">*</span></label>
                                            <?php if ($pessoaFisica <> '') { ?>
                                                <input id="pessoaFisica" class="span12" type="text" name="pessoaFisica" value="<?php echo $pessoaFisica->nome; ?>"  readonly/>
                                                <input id="id_fisica" class="span12" type="hidden" name="id_fisica" value="<?php echo $pessoaFisica->id; ?>"  />
                                        <?php } else { ?>
                                                <input id="pessoaFisica" class="span12" type="text" name="pessoaFisica" value=""/>
                                                <input id="id_fisica" class="span12" type="hidden" name="id_fisica" value=""/>
                                        <?php } ?>
                                        </div>
                                        <div class="span6">
                                            <label for="responsavel">Responsável<span class="required">*</span></label>
                                            <input id="responsavel" class="span12" type="text" name="responsavel" value=""  />
                                            <input id="usuarios_id" class="span12" type="hidden" name="usuarios_id" value=""  />
                                        </div>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span3 control-group">
                                            <label for="id_situacao">Status<span class="required">*</span></label>
                                            <select class="span12 control-group" name="id_situacao" id="id_situacao">
                                                <option value="">Escolha um status</option>
                                                <?php
                                                foreach ($situacoes as $s) {
                                                    if($result->id_situacao == $s->id )
                                                        echo "<option value=" .$s->id . " selected>" . $s->descricao . "</option>"; 
                                                    else
                                                        echo "<option value=" .$s->id . ">" . $s->descricao . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
           

                                        <div class="span3 control-group">
                                            <label for="dt_inicio">Data Inicial<span class="required">*</span></label>
                                            <div class="controls">
                                                <input id="dt_inicio" class="span12 datepicker" type="text" name="dt_inicio" value="<?php echo date('d/m/Y'); ?>"  />
                                            </div>
                                        </div>


                                        <div class="span3">
                                            <label for="dt_fim">Data Final</label>
                                            <input id="dt_fim" class="span12 datepicker" type="text" name="dt_fim" value=""  />
                                        </div>

                                        <div class="span3">
                                            <label for="ref_solicitacao">Referência</label>
                                            <input id="ref_solicitacao" type="text" class="span12" name="ref_solicitacao" value=""  />
                                        </div>
                                    </div>

                                    <div class="span12" style="padding: 1%; margin-left: 0">

                                        <div class="span6 control-group">
                                            <label for="descricao">Descrição</label>
                                            <textarea class="span12" name="descricao" id="descricao" cols="30" rows="5"></textarea>
                                        </div>
                                        <div class="span6">
                                            <label for="texto_solicitacao">Texto da Solicitação</label>
                                            <textarea class="span12" name="texto_solicitacao" id="texto_solicitacao" cols="30" rows="5"></textarea>
                                        </div>

                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span6">
                                            <label for="observacoes">Observações</label>
                                            <textarea class="span12" name="observacoes" id="observacoes" cols="30" rows="5"></textarea>
                                        </div>
                                        <div class="span6">
                                            <label for="laudoTecnico">Laudo Técnico</label>
                                            <textarea class="span12" name="laudoTecnico" id="laudoTecnico" cols="30" rows="5"></textarea>
                                        </div>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span6 offset3" style="text-align: center">
                                            <button class="btn btn-success" id="btnContinuar"><i class="icon-share-alt icon-white"></i> Continuar</button>
                                            <a href="<?php echo base_url() ?>index.php/solicitacao" class="btn"><i class="icon-arrow-left"></i> Voltar</a>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>

                    </div>
                </div>  
            .           
        </div>        
    </div>
</div>
</div>



<script type="text/javascript">
$(document).ready(function(){

      $("#pessoaFisica").autocomplete({
            source: "<?php echo base_url(); ?>index.php/pessoaFisica/autoCompletePessoaFisica",
            minLength: 1,
            select: function( event, ui ) {
                $("#id_fisica").val(ui.item.id);
            }
      });

      $("#responsavel").autocomplete({
            source: "<?php echo base_url(); ?>index.php/os/autoCompleteUsuario",
            minLength: 1,
            select: function( event, ui ) {
                 $("#usuarios_id").val(ui.item.id);
            }
      });    
      

      $("#formSolicitacao").validate({
          rules:{
             id_situacao:  {required:true},
             pessoaFisica: {required:true},
             dt_inicio: {required:true},
             descricao: {required:true}
          },
          messages:{
             id_situacao: {required: 'Campo Requerido.'},
             pessoaFisica: {required: 'Campo Requerido.'},
             descricao: {required: 'Campo Requerido.'},
             dt_inicio: {required: 'Campo Requerido.'}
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

    $(".datepicker" ).datepicker({ dateFormat: 'dd/mm/yy' });
   
});

</script>

