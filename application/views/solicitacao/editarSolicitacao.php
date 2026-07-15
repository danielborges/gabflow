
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
                <h5>Editar Solicitação</h5>
            </div>
            <div class="widget-content nopadding">

                
                <div class="span12" id="divAcoesTramitacao" style=" margin-left: 0">
                    <ul class="nav nav-tabs">
                        <li class="active" id="tabDetalhes"><a href="#tab1" data-toggle="tab">Detalhes da Solicitação</a></li>
                        <li id="tabAcoes"><a href="#tab2" data-toggle="tab">Ações Realizadas</a></li>
                        <li id="tabTramitacao"><a href="#tab3" data-toggle="tab">Tramitação</a></li>
                        <li id="tabAnexos"><a href="#tab4" data-toggle="tab">Anexos</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab1">

                            <div class="span12" id="divCadastrarSolicitacao">
                                
                                <form action="<?php echo current_url(); ?>" method="post" id="formSolicitacao">
                                    <?php echo form_hidden('id',$result->id_solicitacao) ?>
                                    <?php echo form_hidden('id_situacao_ori',$result->id_situacao) ?>
                                  
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <h3>#Código Solicitação: <?php echo $result->id_solicitacao ?></h3>
                                        
                                        <div class="span6 control-group" style="margin-left: 0">
                                            <label for="pessoaFisica">Solicitante<span class="required">*</span></label>
                                            <input id="pessoaFisica" class="span12" type="text" name="pessoaFisica" readonly value="<?php echo $result->nome ?>"  />
                                            <input id="id_fisica" class="span12" type="hidden" name="id_fisica" value="<?php echo $result->id_fisica ?>"  />
                                        </div>
                                        <div class="span6 control-group">
                                            <label for="responsavel">Responsável<span class="required">*</span></label>
                                            <input id="responsavel" class="span12" type="text" name="responsavel" value="<?php echo $result->nome_usuario_responsavel; ?>"  />                                            
                                            <input id="id_usuario_responsavel" class="span12" type="hidden" name="id_usuario_responsavel" value="<?php echo $result->id_usuario_responsavel; ?>"  />
                                            <input id="id_usuario" class="span12" type="hidden" name="id_usuario" value="<?php echo $result->id_usuario ?>"  />
                                        </div>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span3 control-group">
                                            <label for="id_situacao">Status<span class="required">*</span></label>
                                            <select class="span12" name="id_situacao" id="id_situacao">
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
                                                <input id="dt_inicio" class="span12 datepicker" type="text" name="dt_inicio" value="<?php echo date('d/m/Y', strtotime($result->dt_inicio)); ?>"  />
                                            </div>
                                        </div>



                                        <div class="span3">
                                            <label for="dt_fim">Data Final</label>
                                            <input id="dt_fim" class="span12 datepicker" type="text" name="dt_fim" value="<?php echo date('d/m/Y', strtotime($result->dt_fim)); ?>"  />
                                        </div>
                                        <!--
                                        <div class="span3">
                                            <label for="ref_solicitacao">Garantia</label>
                                            <input id="ref_solicitacao" type="text" class="span12" name="ref_solicitacao" value="<?php echo $result->ref_solicitacao ?>"  />
                                        </div>
                                    -->

                                    </div>

                                    <div class="span12" style="padding: 1%; margin-left: 0">

                                        <div class="span8 control-group">
                                            <label for="descricao">Descrição</label>
                                            <textarea class="span12" name="descricao" id="descricao" cols="30" rows="5"><?php echo $result->descricao?></textarea>
                                        </div>
                                        <!--
                                        <div class="span6">
                                            <label for="defeito">Defeito</label>
                                            <textarea class="span12" name="defeito" id="defeito" cols="30" rows="5"><?php echo $result->ref_solicitacao?></textarea>
                                        </div>
                                        -->
                                    </div>
                                    <!--
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span6">
                                            <label for="texto_solicitacao">Texto Solicitação</label>
                                            <textarea class="span12" name="texto_solicitacao" id="texto_solicitacao" cols="30" rows="5"><?php echo $result->texto_solicitacao ?></textarea>
                                        </div>
                                        <div class="span6">
                                            <label for="laudoTecnico">Laudo Técnico</label>
                                            <textarea class="span12" name="laudoTecnico" id="laudoTecnico" cols="30" rows="5"><?php echo $result->ref_solicitacao ?></textarea>
                                        </div>
                                    </div>
                                    -->
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span6 offset3" style="text-align: center">

                                            <button class="btn btn-primary" id="btnContinuar"><i class="icon-white icon-ok"></i> Alterar</button>
                                            <a href="<?php echo base_url() ?>index.php/solicitacao/visualizar/<?php echo $result->id_solicitacao; ?>" class="btn btn-inverse"><i class="icon-eye-open"></i> Visualizar Solicitação</a>
                                            <a href="<?php echo base_url() ?>index.php/solicitacao" class="btn"><i class="icon-arrow-left"></i> Voltar</a>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>

                        
                        <!--Acoes-->
                        <div class="tab-pane" id="tab2">
                            <div class="span12 well" style="padding: 1%; margin-left: 0">
                                <form id="formAcoes" action="<?php echo base_url() ?>index.php/solicitacao/adicionarAcao" method="post">
                                    <div class="span8 control-group">
                                        <input type="hidden" name="idSolicitacao" id="idSolicitacao" value="<?php echo $result->id_solicitacao?>"/>
                                        <label for="">Ação</label>
                                        <input type="text" class="span12" name="acao" id="acao" placeholder="Digite a ação" />
                                    </div>
                                    <div class="span2 control-group">
                                        <label for="">Data</label>
                       
                                        <input type="text" name="dataAcao"  id="dataAcao"  class="span12 datepicker" value="<?php echo date('d/m/Y');  ?>">
                                    </div>
                                    <div class="span2">
                                        <label for="">.</label>
                                        <button class="btn btn-success span12" id="btnAdicionarAcao"><i class="icon-white icon-plus"></i> Adicionar</button>
                                    </div>
                                </form>
                            </div>
                            <div class="span8" id="divAcoes" style="margin-left: 0">
                                <table class="table table-bordered" id="tblAcoes">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Descrição</th>
                                            <th>Data</th>
                                            <th>Usuário</th>
                                            <th>Ações</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $total = 0;
                                        foreach ($acoesSolicitacao as $a) {
                                            
                                            echo '<tr>';
                                            echo '<td>'.$a->id.'</td>';
                                            echo '<td>'.$a->descricao.'</td>';
                                            echo '<td>'.  date('d/m/Y', strtotime($a->data))  .'</td>';
                                            echo '<td>'. $a->nome .'</td>';
                                            echo '<td><a href="" idAcao="'.$a->id. '" title="Excluir Ação" class="btn btn-danger"><i class="icon-remove icon-white"></i></a></td>';
                                            echo '</tr>';
                                        } ?>
                                       
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <!--Tramitacoes-->
                        <div class="tab-pane" id="tab3">
                            <div class="span12" style="padding: 1%; margin-left: 0">

                                <div class="span8" id="divTramitacoes" style="margin-left: 0">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Origem</th>
                                                <th>Tramitação</th>
                                                <th>Responsavel</th>
                                                <th>SLA</th>
                                                <th>Data</th>
                                                <th>Ação</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                        foreach ($tramitacoes as $t) {
                                            $origem = !empty($t->descricao_origem) ? $t->descricao_origem : '-';
                                            $responsavel = !empty($t->nome_usuario_responsavel) ? $t->nome_usuario_responsavel : '-';
                                            $sla = !empty($t->dt_prazo_sla) ? date('d/m/Y', strtotime($t->dt_prazo_sla)) : '-';
                                            echo '<tr>';
                                            echo '<td>'.$origem.'</td>';
                                            echo '<td>'.$t->descricao.'</td>';
                                            echo '<td>'.$responsavel.'</td>';
                                            echo '<td>'.$sla.'</td>';
                                            echo '<td>'. date('d/m/Y', strtotime($t->data)).'</td>';
                                            echo '<td><span idAcao="'.$t->id.'" title="Excluir Tramitação" class="btn btn-danger"><i class="icon-remove icon-white"></i></span></td>';
                                           
                                            echo '</tr>';
                                        } ?>


                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>


                        <!--Anexos-->

                        <div class="tab-pane" id="tab4">
                            <div class="span12" style="margin-left: 0">
                                <form method="get" action="<?php echo current_url(); ?>">
                                    <?php if($this->permission->checkPermission($this->session->userdata('permissao'),'aArquivo')){ ?>
                                         <div class="span3">
                                            <a href="<?php echo base_url();?>index.php/arquivos/adicionar/<?php echo $result->id_solicitacao;?>" class="btn btn-success span12"><i class="icon-plus icon-white"></i> Adicionar Arquivo</a>
                                        </div>  
                                    <?php } ?>
                                    
                                    <div class="span5">
                                        <input type="text" name="pesquisa"  id="pesquisa"  placeholder="Digite o nome do documento para pesquisar" class="span12" value="<?php echo $this->input->get('pesquisa'); ?>" >        
                                    </div>
                                    <div class="span3">
                                        <input type="text" name="data"  id="data"  placeholder="Data de" class="span6 datepicker" value="<?php echo $this->input->get('data'); ?>">
                                        <input type="text" name="data2"  id="data2"  placeholder="Data até" class="span6 datepicker" value="<?php echo $this->input->get('data2'); ?>" >                
                                    </div>
                                    <div class="span1">
                                        <button class="span12 btn"> <i class="icon-search"></i> </button>
                                    </div>
                                </form>
                            </div>

                            <?php
                            if(!$anexos){?>

                            <div class="span12" style="margin-left: 0">
                                    <div class="widget-box">
                                    <div class="widget-title">
                                        <span class="icon">
                                            <i class="icon-hdd"></i>
                                        </span>
                                        <h5>Arquivos</h5>

                                    </div>

                                    <div class="widget-content nopadding">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Documento</th>
                                                    <th>Data</th>
                                                    <th>Tamanho</th>
                                                    <th>Extensão</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5">Nenhum Arquivo Encontrado</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <?php }else{ ?>

                            <div class="span12" style="margin-left: 0">
                                <div class="widget-box">
                                     <div class="widget-title">
                                        <span class="icon">
                                            <i class="icon-hdd"></i>
                                         </span>
                                        <h5>Arquivos</h5>

                                     </div>

                                <div class="widget-content nopadding">


                                <table class="table table-bordered ">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Documento</th>
                                            <th>Data</th>
                                            <th>Tamanho</th>
                                            <th>Extensão</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($anexos as $a) {
                                            echo '<tr>';
                                            echo '<td>'.$a->idDocumentos.'</td>';
                                            echo '<td>'.$a->documento.'</td>';
                                            echo '<td>'.date('d/m/Y',strtotime($a->cadastro)).'</td>';
                                            echo '<td>'.$a->tamanho.' KB</td>';
                                            echo '<td>'.$a->tipo.'</td>';
                                            echo '<td>';
                                                if($this->permission->checkPermission($this->session->userdata('permissao'),'vArquivo')){
                                                    echo '<a class="btn btn-inverse tip-top" style="margin-right: 1%" target="_blank" href="'.$a->url.'" class="btn tip-top" title="Imprimir"><i class="icon-print"></i></a>'; 
                                                }
                                                if($this->permission->checkPermission($this->session->userdata('permissao'),'vArquivo')){
                                                    echo '<a href="'.base_url().'index.php/arquivos/download/'.$a->idDocumentos.'" class="btn tip-top" style="margin-right: 1%" title="Download"><i class="icon-download-alt"></i></a>'; 
                                                }
                                                if($this->permission->checkPermission($this->session->userdata('permissao'),'eArquivo')){ 
                                                    echo  '<a href="'.base_url().'index.php/arquivos/editar/'.$a->idDocumentos.'" class="btn btn-info tip-top" style="margin-right: 1%" title="Editar"><i class="icon-pencil icon-white"></i></a>';
                                                }
                                                if($this->permission->checkPermission($this->session->userdata('permissao'),'dArquivo')){
                                                     echo '<a href="#modal-excluir" style="margin-right: 1%" role="button" data-toggle="modal" arquivo="'.$a->idDocumentos.'" class="btn btn-danger tip-top" title="Excluir Arquivo"><i class="icon-remove icon-white"></i></a>';
                                                }
                                            echo  '</td>';
                                            echo '</tr>';
                                        }?>
                                        <tr>
                                            
                                        </tr>
                                    </tbody>
                                </table>
                                </div>
                                </div>

                            </div>
                            <?php } // echo $this->pagination->create_links();}?>



                             
                            <!-- Modal -->
                            <div id="modal-excluir" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                              <form action="<?php echo base_url() ?>index.php/arquivos/excluir" method="post" >
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                <h5 id="myModalLabel">Excluir Arquivo</h5>
                              </div>
                              <div class="modal-body">
                                <input type="hidden" id="idDocumento" name="id" value="" />
                                <input type="hidden" id="id_solicitacao" name="id_solicitacao" value="<?php echo $result->id_solicitacao; ?>" />
                                <h5 style="text-align: center">Deseja realmente excluir este arquivo?</h5>
                              </div>
                              <div class="modal-footer">
                                <button class="btn" data-dismiss="modal" aria-hidden="true">Cancelar</button>
                                <button class="btn btn-danger">Excluir</button>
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




 
<!-- Modal visualizar anexo -->
<div id="modal-anexo" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h3 id="myModalLabel">Visualizar Anexo</h3>
  </div>
  <div class="modal-body">
    <div class="span12" id="div-visualizar-anexo" style="text-align: center">
        <div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>
    </div>
  </div>
  <div class="modal-footer">
    <button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
    <a href="" id-imagem="" class="btn btn-inverse" id="download">Download</a>
    <a href="" link="" class="btn btn-danger" id="excluir-anexo">Excluir Anexo</a>
  </div>
</div>




<?php /*
<!-- Modal Faturar-->
<div id="modal-faturar" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<form id="formFaturar" action="<?php echo current_url() ?>" method="post">
<div class="modal-header">
  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
  <h3 id="myModalLabel">Faturar Venda</h3>
</div>
<div class="modal-body">
    
    <div class="span12 alert alert-info" style="margin-left: 0"> Obrigatório o preenchimento dos campos com asterisco.</div>
    <div class="span12" style="margin-left: 0"> 
      <label for="descricao">Descrição</label>
      <input class="span12" id="descricao" type="text" name="descricao" value="Fatura de Venda - #<?php echo $result->idOs; ?> "  />
      
    </div>  
    <div class="span12" style="margin-left: 0"> 
      <div class="span12" style="margin-left: 0"> 
        <label for="cliente">Cliente*</label>
        <input class="span12" id="cliente" type="text" name="cliente" value="<?php echo $result->nomeCliente ?>" />
        <input type="hidden" name="clientes_id" id="clientes_id" value="<?php echo $result->clientes_id ?>">
        <input type="hidden" name="os_id" id="os_id" value="<?php echo $result->idOs; ?>">
      </div>
      
      
    </div>
    <div class="span12" style="margin-left: 0"> 
      <div class="span4" style="margin-left: 0">  
        <label for="valor">Valor*</label>
        <input type="hidden" id="tipo" name="tipo" value="receita" /> 
        <input class="span12 money" id="valor" type="text" name="valor" value="<?php echo number_format($total,2); ?> "  />
      </div>
      <div class="span4" >
        <label for="vencimento">Data Vencimento*</label>
        <input class="span12 datepicker" id="vencimento" type="text" name="vencimento"  />
      </div>
      
    </div>
    
    <div class="span12" style="margin-left: 0"> 
      <div class="span4" style="margin-left: 0">
        <label for="recebido">Recebido?</label>
        &nbsp &nbsp &nbsp &nbsp <input  id="recebido" type="checkbox" name="recebido" value="1" /> 
      </div>
      <div id="divRecebimento" class="span8" style=" display: none">
        <div class="span6">
          <label for="recebimento">Data Recebimento</label>
          <input class="span12 datepicker" id="recebimento" type="text" name="recebimento" /> 
        </div>
        <div class="span6">
          <label for="formaPgto">Forma Pgto</label>
          <select name="formaPgto" id="formaPgto" class="span12">
            <option value="Dinheiro">Dinheiro</option>
            <option value="Cartão de Crédito">Cartão de Crédito</option>
            <option value="Cheque">Cheque</option>
            <option value="Boleto">Boleto</option>
            <option value="Depósito">Depósito</option>
            <option value="Débito">Débito</option>        
          </select> 
      </div>
      
    </div>
    
    
</div>
<div class="modal-footer">
  <button class="btn" data-dismiss="modal" aria-hidden="true" id="btn-cancelar-faturar">Cancelar</button>
  <button class="btn btn-primary">Faturar</button>
</div>
</form>
</div>
*/ ?>


<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery.validate.js"></script>
<script src="<?php echo base_url();?>assets/js/maskmoney.js"></script>

<script type="text/javascript">
$(document).ready(function(){
    
      $("#pessoaFisica").autocomplete({
            source: "<?php echo base_url(); ?>index.php/solicitacao/autoCompletePessoaFisica",
            minLength: 2,
            select: function( event, ui ) {
                 $("#id_fisica").val(ui.item.id);
            }
      });

      $("#responsavel").autocomplete({
            source: "<?php echo base_url(); ?>index.php/solicitacao/autoCompleteUsuario",
            minLength: 2,
            select: function( event, ui ) {
                 $("#id_usuario_responsavel").val(ui.item.id);
            }
      });


      $("#formSolicitacao").validate({
          rules:{
             id_situacao: {required:true},
             pessoaFisica: {required:true},
             descricao: {required:true},
             dt_inicio: {required:true}
          },
          messages:{
             id_situacao : {required: 'Campo Requerido.'},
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

      $("#formAcoes").validate({
          rules:{
             
             acao: {required:true},
             dataAcao: {required:true}
          },
          messages:{
             
             acao: {required: 'Campo Requerido.'},
             dataAcao: {required: 'Campo Requerido.'}
             
          },

          errorClass: "help-inline",
          errorElement: "span",
          highlight:function(element, errorClass, validClass) {
            $(element).parents('.control-group').addClass('error');
          },
          unhighlight: function(element, errorClass, validClass) {
            $(element).parents('.control-group').removeClass('error');
            $(element).parents('.control-group').addClass('success');
          },
          submitHandler: function( form ){
             var idSolicitacao = parseInt($("#idSolicitacao").val());
             var acao = $("#acao").val();
             var dataAcao = $("#dataAcao").val();
             if(idSolicitacao == '' || acao == '' || dataAcao == ''){
                alert('Ação inválida. Selecione novamente !');
             }
             else{
                 var dados = $( form ).serialize();
                $("#divGrupos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                  type: "POST",
                  url: "<?php echo base_url();?>index.php/solicitacao/adicionarAcao",
                  data: dados,
                  dataType: 'json',
                  success: function(data)
                  {
                    if(data.result == true){
                        $( "#divAcoes" ).load("<?php echo current_url();?> #divAcoes" );
                        $("#acao").val('');
                        $("#acao").val('').focus();
                        $("#dataAcao").val("<?php echo date('d/m/Y')?>");

                        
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
            if (typeof $(this).attr('arquivo') !== 'undefined') {
                var arquivo = $(this).attr('arquivo');
                $('#idDocumento').val(arquivo);
            }
            else if (typeof $(this).attr('idAcao') !== 'undefined') {

                var idAcao = $(this).attr('idAcao');

                if((idAcao % 1) == 0){
                    $("#divAcoes").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url();?>index.php/solicitacao/excluirAcao",
                        data: "idSolicitacaoAcao="+idAcao,
                        dataType: 'json',
                        success: function(data)
                        {
                            if (data.result == true) {
                                $( "#divAcoes" ).load("<?php echo current_url();?> #divAcoes" );
                            }
                            else {
                                alert('Ocorreu um erro ao tentar excluir ação.');
                            }
                        }
                    });
                    return false;
                }   
            }

       });      



       $(".datepicker" ).datepicker({ dateFormat: 'dd/mm/yy' });




});

</script>


