<div class="span12" style="margin-left: 0">
    <form action="<?php echo base_url();?>index.php/permissoes/adicionar" id="formPermissao" method="post">

    <div class="span12" style="margin-left: 0">
        
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="icon-lock"></i>
                </span>
                <h5>Cadastro de Permissão</h5>
            </div>
            <div class="widget-content">
                
                <div class="span6">
                    <label>Nome da Permissão</label>
                    <input name="nome" type="text" id="nome" class="span12" />

                </div>
                <div class="span6">
                    <br/>
                    <label>
                        <input name="marcarTodos" type="checkbox" value="1" id="marcarTodos" />
                        <span class="lbl"> Marcar Todos</span>

                    </label>
                    <br/>
                </div>

                <div class="control-group">
                    <label for="documento" class="control-label"></label>
                    <div class="controls">

                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vCliente" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Cliente</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="aCliente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Cliente</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="eCliente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Cliente</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="dCliente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Cliente</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vPessoaFisica" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Pessoa Física</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="aPessoaFisica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Pessoa Física</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="ePessoaFisica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Pessoa Física</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="dPessoaFisica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Pessoa Física</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vPessoaJuridica" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Pessoa Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aPessoaJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Pessoa Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="ePessoaJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Pessoa Jurídica</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="dPessoaJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Pessoa Jurídica</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vPartido" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Partido</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aPartido" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Partido</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="ePartido" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Partido</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="dPartido" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Partido</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vCargo" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Cargo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aCargo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Cargo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eCargo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Cargo</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="dCargo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Cargo</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vProfissao" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Profissão</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aProfissao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Profissão</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eProfissao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Profissão</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="dProfissao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Profissão</span>
                                        </label>
                                    </td>                                 
                                </tr>

                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vSolicitacao" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="aSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="eSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="dSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Solicitação</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vAcaoSolicitacao" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Ação Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="aAcaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Ação Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="eAcaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Ação Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input name="dAcaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Ação Solicitação</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vGrupo" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Grupo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aGrupo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Grupo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eGrupo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Grupo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dGrupo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Grupo</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vExpediente" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Expediente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aExpediente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Expediente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eExpediente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Expediente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dExpediente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Expediente</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vTipoJuridica" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Tipo Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aTipoJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Tipo Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eTipoJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Tipo Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dTipoJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Tipo Jurídica</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vTipoSolicitacao" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Tipo Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aTipoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Tipo Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eTipoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Tipo Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dTipoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Tipo Solicitação</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vSituacaoSolicitacao" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Situação Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aSituacaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Situação Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eSituacaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Situação Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dSituacaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Situação Solicitação</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input name="vProduto" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Produto</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aProduto" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Produto</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eProduto" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Produto</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dProduto" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Produto</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>                                
                                <tr>

                                    <td>
                                        <label>
                                            <input name="vServico" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Serviço</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aServico" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Serviço</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eServico" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Serviço</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dServico" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Serviço</span>
                                        </label>
                                    </td>
                                 
                                </tr>
                                
                                <tr><td colspan="4"></td></tr>
                                <tr>

                                    <td>
                                        <label>
                                            <input name="vOs" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar OS</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aOs" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar OS</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eOs" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar OS</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dOs" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir OS</span>
                                        </label>
                                    </td>
                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                
                                <tr>

                                    <td>
                                        <label>
                                            <input name="vVenda" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Venda</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aVenda" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Venda</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eVenda" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Venda</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dVenda" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Venda</span>
                                        </label>
                                    </td>
                                 
                                </tr>
                                
                                <tr><td colspan="4"></td></tr>

                                <tr>

                                    <td>
                                        <label>
                                            <input name="vArquivo" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Arquivo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aArquivo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Arquivo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eArquivo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Arquivo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dArquivo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Arquivo</span>
                                        </label>
                                    </td>
                                 
                                </tr>
                                
                                <tr><td colspan="4"></td></tr>

                                <tr>

                                    <td>
                                        <label>
                                            <input name="vLancamento" class="marcar" type="checkbox" checked="checked" value="1" />
                                            <span class="lbl"> Visualizar Lançamento</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="aLancamento" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Lançamento</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="eLancamento" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Lançamento</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="dLancamento" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Lançamento</span>
                                        </label>
                                    </td>
                                 
                                </tr>

                                <tr><td colspan="4"></td></tr>

                                <tr>

                                    <td>
                                        <label>
                                            <input name="rCliente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Cliente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="rServico" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Serviço</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="rOs" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório OS</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="rProduto" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Produto</span>
                                        </label>
                                    </td>
                                 
                                </tr>

                                <tr>

                                    <td>
                                        <label>
                                            <input name="rVenda" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Venda</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="rFinanceiro" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Financeiro</span>
                                        </label>
                                    </td>
                                    <td ></td>
                                    <td>
                                        <label>
                                            <input name="vCadAux" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Cadastro Aux.</span>
                                        </label>
                                    </td>
                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>

                                <tr>

                                    <td>
                                        <label>
                                            <input name="cUsuario" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Configurar Usuário</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="cEmitente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Configurar Emitente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="cPermissao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Configurar Permissão</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input name="cBackup" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Backup</span>
                                        </label>
                                    </td>
                                 
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>

              
    
            <div class="form-actions">
                <div class="span12">
                    <div class="span6 offset3">
                        <button type="submit" class="btn btn-success"><i class="icon-plus icon-white"></i> Adicionar</button>
                        <a href="<?php echo base_url() ?>index.php/permissoes" id="" class="btn"><i class="icon-arrow-left"></i> Voltar</a>
                    </div>
                </div>
            </div>
           
            </div>
        </div>

                   
    </div>

</form>

</div>


<script type="text/javascript" src="<?php echo base_url()?>assets/js/validate.js"></script>
<script type="text/javascript">
    $(document).ready(function(){

    $("#marcarTodos").change(function () {
        $("input:checkbox").prop('checked', $(this).prop("checked"));
    });
       

 
    $("#formPermissao").validate({
        rules :{
            nome: {required: true}
        },
        messages:{
            nome: {required: 'Campo obrigatório'}
        }
    });     

        

    });
</script>
