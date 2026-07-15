<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="icon-user"></i>
                </span>
                <h5>Editar Partido</h5>
            </div>
            <div class="widget-content nopadding">
                <?php if ($custom_error != '') {
                    echo '<div class="alert alert-danger">' . $custom_error . '</div>';
                } ?>
                <form action="<?php echo current_url(); ?>" id="formPartido" method="post" class="form-horizontal" >
                    <div class="control-group">
                        <?php echo form_hidden('id',$result->id) ?>
                        <label for="descricao" class="control-label">Descrição<span class="required">*</span></label>
                        <div class="controls">
                            <input id="descricao" type="text" name="descricao" value="<?php echo $result->descricao; ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="sigla" class="control-label">Sigla<span class="required">*</span></label>
                        <div class="controls">
                            <input id="sigla" type="text" name="sigla" value="<?php echo $result->sigla; ?>"  />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="logo" class="control-label">Logo</label>
                        <div class="controls">
                            <input id="logo" type="file" name="logo" value="<?php echo $result->logo; ?>"  />
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="span12">
                            <div class="span6 offset3">
                                <button type="submit" class="btn btn-primary"><i class="icon-ok icon-white"></i> Alterar</button>
                                <a href="<?php echo base_url() ?>index.php/Partido" id="" class="btn"><i class="icon-arrow-left"></i> Voltar</a>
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
           $('#formPartido').validate({
            rules :{
                  descricao:{ required: true},
                  sigla:{ required: true}
            },
            messages:{
                  descricao :{ required: 'Campo Requerido.'},
                  sigla :{ required: 'Campo Requerido.'}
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

            function limpa_formulario() {
                // Limpa valores do formulário
                $("#descricao").val("");
                $("#sigla").val("");
            }
            
        });

</script>