<link rel="stylesheet" href="<?php echo base_url();?>assets/js/jquery-ui/css/smoothness/jquery-ui-1.9.2.custom.css" />
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery-ui/js/jquery-ui-1.9.2.custom.js"></script>

<div class="span12" style="margin-left: 0">
    <form method="get" action="<?php echo base_url(); ?>index.php/solicitacao/gerenciar">
        <?php if($this->permission->checkPermission($this->session->userdata('permissao'), 'aSolicitacao')){ ?>
            <div class="span3">
                <a href="<?php echo base_url(); ?>index.php/solicitacao/adicionar" class="btn btn-success span12"><i class="icon-plus icon-white"></i> Adicionar Solicitação</a>
            </div>
        <?php } ?>

        <div class="span3">
            <input type="text" name="pesquisa"  id="pesquisa"  placeholder="Nome do solicitante a pesquisar" class="span12" value="" >
             <input id="id_pesquisa_pfisica" class="span12" type="hidden" name="id_pesquisa_pfisica" value=""  />
        </div>
        <div class="span2">
            <select name="status" id="status" class="span12">
                <option value="">Selecione status</option>
                <option value="Aberta">Aberta</option>
                <option value="Em Andamento">Em Andamento</option>
                <option value="Finalizada">Finalizada</option>
                <option value="Cancelada">Cancelada</option>
            </select>

        </div>

        <div class="span3">
            <input type="text" name="data"  id="data"  placeholder="Data Inicial" class="span6 datepicker" value="">
            <input type="text" name="data2"  id="data2"  placeholder="Data Final" class="span6 datepicker" value="" >
        </div>
        <div class="span1">
            <button class="span12 btn"> <i class="icon-search"></i> </button>
        </div>
    </form>
</div>

<?php

if(!$results){?>
    <div class="widget-box">
     <div class="widget-title">
        <span class="icon">
            <i class="icon-tags"></i>
         </span>
        <h5>Solicitações</h5>

     </div>

<div class="widget-content nopadding">


<table class="table table-bordered ">
    <thead>
        <tr style="backgroud-color: #2D335B">
            <th>#</th>
            <th>Solicitante</th>
            <th>Data Inicial</th>
            <th>Data Final</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>

        <tr>
            <td colspan="6">Nenhuma Solicitação Cadastrada</td>
        </tr>
    </tbody>
</table>
</div>
</div>
<?php } else{?>


<div class="widget-box">
     <div class="widget-title">
        <span class="icon">
            <i class="icon-tags"></i>
         </span>
        <h5>Solicitações</h5>

     </div>

<div class="widget-content nopadding">

<table class="table table-bordered ">
    <thead>
        <tr style="backgroud-color: #2D335B">
            <th>#</th>
            <th>Solicitante</th>
            <th>Responsável</th>
            <th>Data Inicial</th>
            <th>Data Final</th>
            <!--<th>Status</th>-->
            <th></th>
        </tr>
    </thead>  
    <tbody>
        <?php foreach ($results as $r) {
            $dt_inicio = date(('d/m/Y'),strtotime($r->dt_inicio));
            $dt_fim = date(('d/m/Y'),strtotime($r->dt_fim));
            /*
            switch ($r->status) {
                case 'Aberta':
                    $cor = '#8A9B0F';
                    break;
                case 'Em Andamento':
                    $cor = '#A7DBD8';
                    break;
                case 'Cancelada':
                    $cor = '#E97F02';
                    break;
                case 'Finalizada':
                    $cor = '#0B486B';
                    break;
                default:
                    $cor = '#E0E4CC';
                    break;
            }*/

            echo '<tr>';
            echo '<td>'.$r->id.'</td>';
            echo '<td>'.$r->nome_pessoa_fisica.'</td>';
            echo '<td>'.substr($r->descricao,0,50).'</td>';
            echo '<td>'.$dt_inicio.'</td>';
            echo '<td>'.$dt_fim.'</td>';
            /*echo '<td><span class="badge" style="background-color: '.$cor.'; border-color: '.$cor.'">'.$r->status.'</span> </td>';   */
            
            echo '<td>';
            if($this->permission->checkPermission($this->session->userdata('permissao'),'vSolicitacao')){
                echo '<a style="margin-right: 1%" href="'.base_url().'index.php/solicitacao/visualizar/'.$r->id.'" class="btn tip-top" title="Ver mais detalhes"><i class="icon-eye-open"></i></a>'; 
                echo '<a style="margin-right: 1%" href="'.base_url().'index.php/solicitacao/imprimir/'.$r->id.'" target="_blank" class="btn btn-inverse tip-top" title="Imprimir"><i class="icon-print"></i></a>'; 
            }
            if($this->permission->checkPermission($this->session->userdata('permissao'),'eSolicitacao')){
                echo '<a style="margin-right: 1%" href="'.base_url().'index.php/solicitacao/editar/'.$r->id.'" class="btn btn-info tip-top" title="Editar Solicitação"><i class="icon-pencil icon-white"></i></a>'; 
            }
            if($this->permission->checkPermission($this->session->userdata('permissao'),'dSolicitacao')){
                echo '<a href="#modal-excluir" role="button" data-toggle="modal" solicitacao="'.$r->id.'" class="btn btn-danger tip-top" title="Excluir Solicitação"><i class="icon-remove icon-white"></i></a>  '; 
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
    
<?php echo $this->pagination->create_links();}?>


<!-- Modal -->
<div id="modal-excluir" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <form action="<?php echo base_url() ?>index.php/solicitacao/excluir" method="post" >
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h5 id="myModalLabel">Excluir Solicitação</h5>
  </div>
  <div class="modal-body">
    <input type="hidden" id="idSolicitacao" name="id" value="" />
    <h5 style="text-align: center">Deseja realmente excluir esta Solicitação?</h5>
  </div>
  <div class="modal-footer">
    <button class="btn" data-dismiss="modal" aria-hidden="true">Cancelar</button>
    <button class="btn btn-danger">Excluir</button>
  </div>
  </form>
</div>


<script type="text/javascript">
$(document).ready(function(){


   $(document).on('click', 'a', function(event) {
        
        var solicitacao = $(this).attr('solicitacao');
        $('#id').val(solicitacao);

    });

   $(document).on('click', '#excluir-notificacao', function(event) {
       event.preventDefault();
       
       $.ajax({
           url: '<?php echo site_url() ?>/solicitacao/excluir_notificacao',
           type: 'GET',
           dataType: 'json',
       })
       .done(function(data) {
           if(data.result == true){
              alert('Solicitação excluída com sucesso');
              location.reload();
           }else{
              alert('Ocorreu um problema ao tentar exlcuir a Solicitação.');
           }  
       });    
   });


      $("#pesquisa").autocomplete({
            source: "<?php echo base_url(); ?>index.php/solicitacao/autoCompletePessoaFisica",
            minLength: 2,
            select: function( event, ui ) {
                 $("#id_pesquisa_pfisica").val(ui.item.id);
            }
      });



   $(".datepicker" ).datepicker({ dateFormat: 'dd/mm/yy' });

});

</script>