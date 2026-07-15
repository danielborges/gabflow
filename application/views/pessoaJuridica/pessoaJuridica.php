<?php if($this->permission->checkPermission($this->session->userdata('permissao'),'aPessoaJuridica')){ ?>
    <a href="<?php echo base_url();?>index.php/pessoaJuridica/adicionar" class="btn btn-success"><i class="icon-plus icon-white"></i> Adicionar Pessoa Jurídica</a>    
<?php } ?>

<?php
if(!$results){?>

        <div class="widget-box">
        <div class="widget-title">
            <span class="icon">
                <i class="icon-user"></i>
            </span>
            <h5>Pessoas Jurídicas</h5>

        </div>

        <div class="widget-content nopadding">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>CNPJ</th>
                        <th>Telefone</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5">Nenhuma Pessoa Jurídica Cadastrada</td>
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
        <h5>Pessoas Jurídicas</h5>

     </div>

<div class="widget-content nopadding">


<table class="table table-bordered ">
    <thead>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>CNPJ</th>
            <th>Telefone</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($results as $r) {
            echo '<tr>';
            echo '<td>'.$r->id.'</td>';
            echo '<td>'.$r->nome.'</td>';
            echo '<td>'.$r->cnpj.'</td>';
            echo '<td>'.$r->tel_primeiro.'</td>';
            echo '<td>';
            if($this->permission->checkPermission($this->session->userdata('permissao'),'vPessoaJuridica')){
                echo '<a href="'.base_url().'index.php/pessoaJuridica/visualizar/'.$r->id.'" style="margin-right: 1%" class="btn tip-top" title="Ver mais detalhes"><i class="icon-eye-open"></i></a>'; 
            }
            if($this->permission->checkPermission($this->session->userdata('permissao'),'ePessoaJuridica')){
                echo '<a href="'.base_url().'index.php/pessoaJuridica/editar/'.$r->id.'" style="margin-right: 1%" class="btn btn-info tip-top" title="Editar Pessoa Jurídica"><i class="icon-pencil icon-white"></i></a>'; 
            }
            if($this->permission->checkPermission($this->session->userdata('permissao'),'dPessoaJuridica')){
                echo '<a href="#modal-excluir" role="button" data-toggle="modal" PessoaJuridica="'.$r->id.'" style="margin-right: 1%" class="btn btn-danger tip-top" title="Excluir Pessoa Jurídica"><i class="icon-remove icon-white"></i></a>'; 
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
  <form action="<?php echo base_url() ?>index.php/pessoaJuridica/excluir" method="post" >
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h5 id="myModalLabel">Excluir Pessoa Jurídica</h5>
  </div>
  <div class="modal-body">
    <input type="hidden" id="idPessoaJuridica" name="id" value="" />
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
            var pessoaJuridica = $(this).attr('pessoaJuridica');
            $('#idPessoaJuridica').val(pessoaJuridica);
        });
    });
</script>