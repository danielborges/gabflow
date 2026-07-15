<?php if($this->permission->checkPermission($this->session->userdata('permissao'),'aTipoSolicitacao')){ ?>
    <a href="<?php echo base_url();?>index.php/tipoSolicitacao/adicionar" class="btn btn-success"><i class="icon-plus icon-white"></i> Adicionar Tipo Solicitação</a>    
<?php } ?>

<?php
if(!$results){?>

        <div class="widget-box">
        <div class="widget-title">
            <span class="icon">
                <i class="icon-user"></i>
            </span>
            <h5>Tipos Solicitação</h5>
        </div>

        <div class="widget-content nopadding">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Descrição</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5">Nenhum Tipo de Solicitação Cadastrado</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

<?php }else{
	

?>
<div class="widget-box">
     <div class="widget-title">
        <span class="icon">
            <i class="icon-user"></i>
         </span>
        <h5>Tipos Solicitação</h5>
     </div>

<div class="widget-content nopadding">


<table class="table table-bordered ">
    <thead>
        <tr>
            <th>#</th>
            <th>Descrição</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($results as $r) {
            echo '<tr>';
            echo '<td>'.$r->id.'</td>';
            echo '<td>'.$r->descricao.'</td>';
            echo '<td>';
            if($this->permission->checkPermission($this->session->userdata('permissao'),'vTipoSolicitacao')){
                echo '<a href="'.base_url().'index.php/tipoSolicitacao/visualizar/'.$r->id.'" style="margin-right: 1%" class="btn tip-top" title="Ver mais detalhes"><i class="icon-eye-open"></i></a>'; 
            }
            if($this->permission->checkPermission($this->session->userdata('permissao'),'eTipoSolicitacao')){
                echo '<a href="'.base_url().'index.php/tipoSolicitacao/editar/'.$r->id.'" style="margin-right: 1%" class="btn btn-info tip-top" title="Editar Tipo Solicitação"><i class="icon-pencil icon-white"></i></a>'; 
            }
            if($this->permission->checkPermission($this->session->userdata('permissao'),'dTipoSolicitacao')){
                echo '<a href="#modal-excluir" role="button" data-toggle="modal" TipoSolicitacao="'.$r->id.'" style="margin-right: 1%" class="btn btn-danger tip-top" title="Excluir Tipo Solicitação"><i class="icon-remove icon-white"></i></a>'; 
            }              
            echo '</td>';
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
  <form action="<?php echo base_url() ?>index.php/tipoSolicitacao/excluir" method="post" >
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h5 id="myModalLabel">Excluir Tipo Solicitação</h5>
  </div>
  <div class="modal-body">
    <input type="hidden" id="id" name="id" value="" />
    <h5 style="text-align: center">Deseja realmente excluir este tipo de Solicitação?</h5>
  </div>
  <div class="modal-footer">
    <button class="btn" data-dismiss="modal" aria-hidden="true">Cancelar</button>
    <button class="btn btn-danger">Excluir</button>
  </div>
  </form>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $(document).on('click', 'a', function(event) {        
            var TipoSolicitacao = $(this).attr('TipoSolicitacao');
            $('#id').val(TipoSolicitacao); 
        });
    });
</script>