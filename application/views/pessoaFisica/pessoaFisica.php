<?php if($this->permission->checkPermission($this->session->userdata('permissao'),'aPessoaFisica')){ ?>
    <a href="<?php echo base_url();?>index.php/pessoaFisica/adicionar" class="btn btn-success"><i class="icon-plus icon-white"></i> Adicionar Pessoa Física</a>    
<?php } ?>

<?php
if(!$results){?>

        <div class="widget-box">
        <div class="widget-title">
            <span class="icon">
                <i class="icon-user"></i>
            </span>
            <h5>Pessoas Física</h5>

        </div>

        <div class="widget-content nopadding">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Telefone Residencial</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5">Nenhuma Pessoa Física Cadastrada</td>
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
        <h5>Pessoas Física</h5>

     </div>

<div class="widget-content nopadding">


<table class="table table-bordered ">
    <thead>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>Telefone Residencial</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($results as $r) {
            echo '<tr>';
            echo '<td>'.$r->id.'</td>';
            echo '<td>'.$r->nome.'</td>';
            echo '<td>'.$r->cpf.'</td>';
            echo '<td>'.$r->tel_residencial.'</td>';
            echo '<td>';
            if($this->permission->checkPermission($this->session->userdata('permissao'),'vPessoaFisica')){
                echo '<a href="'.base_url().'index.php/pessoaFisica/visualizar/'.$r->id.'" style="margin-right: 1%" class="btn tip-top" title="Ver mais detalhes"><i class="icon-eye-open"></i></a>'; 
            }
            if($this->permission->checkPermission($this->session->userdata('permissao'),'ePessoaFisica')){
                echo '<a href="'.base_url().'index.php/pessoaFisica/editar/'.$r->id.'" style="margin-right: 1%" class="btn btn-info tip-top" title="Editar Pessoa Física"><i class="icon-pencil icon-white"></i></a>'; 
            }
            if($this->permission->checkPermission($this->session->userdata('permissao'),'dPessoaFisica')){
                echo '<a href="#modal-excluir" role="button" data-toggle="modal" PessoaFisica="'.$r->id.'" style="margin-right: 1%" class="btn btn-danger tip-top" title="Excluir Pessoa Física"><i class="icon-remove icon-white"></i></a>'; 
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
  <form action="<?php echo base_url() ?>index.php/pessoaFisica/excluir" method="post" >
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h5 id="myModalLabel">Excluir Pessoa Física</h5>
  </div>
  <div class="modal-body">
    <input type="hidden" id="idPessoaFisica" name="id" value="" />
    <h5 style="text-align: center">Deseja realmente excluir este cadastro e os dados associados a ele (Solicitações, Contatos, Históricos)?</h5>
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
            var PessoaFisica = $(this).attr('pessoaFisica');
            $('#idPessoaFisica').val(PessoaFisica);
        });
    });
</script>