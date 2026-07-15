<?php $permissoes = unserialize($result->permissoes);?>
<div class="span12" style="margin-left: 0">
    <form action="<?php echo base_url();?>index.php/permissoes/editar" id="formPermissao" method="post">

    <div class="span12" style="margin-left: 0">
        
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="icon-lock"></i>
                </span>
                <h5>Editar Permissão</h5>
            </div>
            <div class="widget-content">
                
                <div class="span4">
                    <label>Nome da Permissão</label>
                    <input name="nome" type="text" id="nome" class="span12" value="<?php echo $result->nome; ?>" />
                    <input type="hidden" name="idPermissao" value="<?php echo $result->idPermissao; ?>">

                </div>

                <div class="span3">
                    <label>Situação</label>
                    
                    <select name="situacao" id="situacao" class="span12">
                        <?php if($result->situacao == 1){$sim = 'selected'; $nao ='';}else{$sim = ''; $nao ='selected';}?>
                        <option value="1" <?php echo $sim;?>>Ativo</option>
                        <option value="0" <?php echo $nao;?>>Inativo</option>
                    </select>

                </div>
                <div class="span4">
                    <br/>
                    <label>
                        <input name="" type="checkbox" value="1" id="marcarTodos" />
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
                                            <input <?php if(isset($permissoes['vCliente'])){ if($permissoes['vCliente'] == '1'){echo 'checked';}}?> name="vCliente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Cliente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aCliente'])){ if($permissoes['aCliente'] == '1'){echo 'checked';}}?> name="aCliente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Cliente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eCliente'])){ if($permissoes['eCliente'] == '1'){echo 'checked';}}?> name="eCliente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Cliente</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dCliente'])){ if($permissoes['dCliente'] == '1'){echo 'checked';}}?> name="dCliente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Cliente</span>
                                        </label>
                                    </td>
                                 
                                </tr>

                                <tr><td colspan="4"></td></tr>
                                 <tr>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vPessoaFisica'])){ if($permissoes['vPessoaFisica'] == '1'){echo 'checked';}}?> name="vPessoaFisica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Pessoa Fisca</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aPessoaFisica'])){ if($permissoes['aPessoaFisica'] == '1'){echo 'checked';}}?> name="aPessoaFisica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Pessoa Fisca</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['ePessoaFisica'])){ if($permissoes['ePessoaFisica'] == '1'){echo 'checked';}}?> name="ePessoaFisica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Pessoa Fisca</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dPessoaFisica'])){ if($permissoes['dPessoaFisica'] == '1'){echo 'checked';}}?> name="dPessoaFisica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Pessoa Fisca</span>
                                        </label>
                                    </td>
                                 
                                </tr>

                                <tr><td colspan="4"></td></tr>
                                 <tr>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vPessoaJuridica'])){ if($permissoes['vPessoaJuridica'] == '1'){echo 'checked';}}?> name="vPessoaJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Pessoa Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aPessoaJuridica'])){ if($permissoes['aPessoaJuridica'] == '1'){echo 'checked';}}?> name="aPessoaJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Pessoa Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['ePessoaJuridica'])){ if($permissoes['ePessoaJuridica'] == '1'){echo 'checked';}}?> name="ePessoaJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Pessoa Jurídica</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dPessoaJuridica'])){ if($permissoes['dPessoaJuridica'] == '1'){echo 'checked';}}?> name="dPessoaJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Pessoa Jurídica</span>
                                        </label>
                                    </td>
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vPartido'])){ if($permissoes['vPartido'] == '1'){echo 'checked';}}?> name="vPartido" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Partido</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aPartido'])){ if($permissoes['aPartido'] == '1'){echo 'checked';}}?> name="aPartido" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Partido</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['ePartido'])){ if($permissoes['ePartido'] == '1'){echo 'checked';}}?> name="ePartido" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Partido</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dPartido'])){ if($permissoes['dPartido'] == '1'){echo 'checked';}}?> name="dPartido" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Partido</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vCargo'])){ if($permissoes['vCargo'] == '1'){echo 'checked';}}?> name="vCargo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Cargo</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aCargo'])){ if($permissoes['aCargo'] == '1'){echo 'checked';}}?> name="aCargo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Cargo</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eCargo'])){ if($permissoes['eCargo'] == '1'){echo 'checked';}}?> name="eCargo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Cargo</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dCargo'])){ if($permissoes['dCargo'] == '1'){echo 'checked';}}?> name="dCargo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Cargo</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vProfissao'])){ if($permissoes['vProfissao'] == '1'){echo 'checked';}}?> name="vProfissao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Profissão</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aProfissao'])){ if($permissoes['aProfissao'] == '1'){echo 'checked';}}?> name="aProfissao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Profissão</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eProfissao'])){ if($permissoes['eProfissao'] == '1'){echo 'checked';}}?> name="eProfissao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Profissão</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dProfissao'])){ if($permissoes['dProfissao'] == '1'){echo 'checked';}}?> name="dProfissao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Profissão</span>
                                        </label>
                                    </td>                                 
                                </tr>                      
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vSolicitacao'])){ if($permissoes['vSolicitacao'] == '1'){echo 'checked';}}?> name="vSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aSolicitacao'])){ if($permissoes['aSolicitacao'] == '1'){echo 'checked';}}?> name="aSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eSolicitacao'])){ if($permissoes['eSolicitacao'] == '1'){echo 'checked';}}?> name="eSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dSolicitacao'])){ if($permissoes['dSolicitacao'] == '1'){echo 'checked';}}?> name="dSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Solicitação</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vAcaoSolicitacao'])){ if($permissoes['vAcaoSolicitacao'] == '1'){echo 'checked';}}?> name="vAcaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Ação Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aAcaoSolicitacao'])){ if($permissoes['aAcaoSolicitacao'] == '1'){echo 'checked';}}?> name="aAcaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Ação Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eAcaoSolicitacao'])){ if($permissoes['eAcaoSolicitacao'] == '1'){echo 'checked';}}?> name="eAcaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Ação Solicitação</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dAcaoSolicitacao'])){ if($permissoes['dAcaoSolicitacao'] == '1'){echo 'checked';}}?> name="dAcaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Ação Solicitação</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vGrupo'])){ if($permissoes['vGrupo'] == '1'){echo 'checked';}}?> name="vGrupo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Grupo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aGrupo'])){ if($permissoes['aGrupo'] == '1'){echo 'checked';}}?> name="aGrupo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Grupo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eGrupo'])){ if($permissoes['eGrupo'] == '1'){echo 'checked';}}?> name="eGrupo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Grupo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dGrupo'])){ if($permissoes['dGrupo'] == '1'){echo 'checked';}}?> name="dGrupo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Grupo</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vExpediente'])){ if($permissoes['vExpediente'] == '1'){echo 'checked';}}?> name="vExpediente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Expediente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aExpediente'])){ if($permissoes['aExpediente'] == '1'){echo 'checked';}}?> name="aExpediente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Expediente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eExpediente'])){ if($permissoes['eExpediente'] == '1'){echo 'checked';}}?> name="eExpediente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Expediente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dExpediente'])){ if($permissoes['dExpediente'] == '1'){echo 'checked';}}?> name="dExpediente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Expediente</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vTipoJuridica'])){ if($permissoes['vTipoJuridica'] == '1'){echo 'checked';}}?> name="vTipoJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Tipo Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aTipoJuridica'])){ if($permissoes['aTipoJuridica'] == '1'){echo 'checked';}}?> name="aTipoJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Tipo Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eTipoJuridica'])){ if($permissoes['eTipoJuridica'] == '1'){echo 'checked';}}?> name="eTipoJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Tipo Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dTipoJuridica'])){ if($permissoes['dTipoJuridica'] == '1'){echo 'checked';}}?> name="dTipoJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Tipo Jurídica</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vTipoSolicitacao'])){ if($permissoes['vTipoSolicitacao'] == '1'){echo 'checked';}}?> name="vTipoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Tipo Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aTipoSolicitacao'])){ if($permissoes['aTipoSolicitacao'] == '1'){echo 'checked';}}?> name="aTipoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Tipo Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eTipoSolicitacao'])){ if($permissoes['eTipoSolicitacao'] == '1'){echo 'checked';}}?> name="eTipoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Tipo Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dTipoSolicitacao'])){ if($permissoes['dTipoSolicitacao'] == '1'){echo 'checked';}}?> name="dTipoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Tipo Solicitação</span>
                                        </label>
                                    </td>                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vSituacaoSolicitacao'])){ if($permissoes['vSituacaoSolicitacao'] == '1'){echo 'checked';}}?> name="vSituacaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Situação Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aSituacaoSolicitacao'])){ if($permissoes['aSituacaoSolicitacao'] == '1'){echo 'checked';}}?> name="aSituacaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Situação Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eSituacaoSolicitacao'])){ if($permissoes['eSituacaoSolicitacao'] == '1'){echo 'checked';}}?> name="eSituacaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Situação Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dSituacaoSolicitacao'])){ if($permissoes['dSituacaoSolicitacao'] == '1'){echo 'checked';}}?> name="dSituacaoSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Situação Solicitação</span>
                                        </label>
                                    </td>                                 
                                </tr>
<!-- ================================================================================== -->

                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vProduto'])){ if($permissoes['vProduto'] == '1'){echo 'checked';}}?> name="vProduto" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Produto</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aProduto'])){ if($permissoes['aProduto'] == '1'){echo 'checked';}}?> name="aProduto" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Produto</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eProduto'])){ if($permissoes['eProduto'] == '1'){echo 'checked';}}?> name="eProduto" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Produto</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dProduto'])){ if($permissoes['dProduto'] == '1'){echo 'checked';}}?> name="dProduto" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Produto</span>
                                        </label>
                                    </td>
                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                
                                <tr>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vServico'])){ if($permissoes['vServico'] == '1'){echo 'checked';}}?> name="vServico" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Serviço</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aServico'])){ if($permissoes['aServico'] == '1'){echo 'checked';}}?> name="aServico" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Serviço</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eServico'])){ if($permissoes['eServico'] == '1'){echo 'checked';}}?> name="eServico" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Serviço</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dServico'])){ if($permissoes['dServico'] == '1'){echo 'checked';}}?> name="dServico" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Serviço</span>
                                        </label>
                                    </td>
                                 
                                </tr>
                                
                                <tr><td colspan="4"></td></tr>
                                <tr>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vOs'])){ if($permissoes['vOs'] == '1'){echo 'checked';}}?> name="vOs" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar OS</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aOs'])){ if($permissoes['aOs'] == '1'){echo 'checked';}}?> name="aOs" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar OS</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eOs'])){ if($permissoes['eOs'] == '1'){echo 'checked';}}?> name="eOs" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar OS</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dOs'])){ if($permissoes['dOs'] == '1'){echo 'checked';}}?> name="dOs" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir OS</span>
                                        </label>
                                    </td>
                                 
                                </tr>
                                <tr><td colspan="4"></td></tr>
                                
                                <tr>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vVenda'])){ if($permissoes['vVenda'] == '1'){echo 'checked';}}?> name="vVenda" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Venda</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aVenda'])){ if($permissoes['aVenda'] == '1'){echo 'checked';}}?> name="aVenda" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Venda</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eVenda'])){ if($permissoes['eVenda'] == '1'){echo 'checked';}}?> name="eVenda" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Venda</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dVenda'])){ if($permissoes['dVenda'] == '1'){echo 'checked';}}?> name="dVenda" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Venda</span>
                                        </label>
                                    </td>
                                 
                                </tr>
                                
                                <tr><td colspan="4"></td></tr>

                                <tr>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vArquivo'])){ if($permissoes['vArquivo'] == '1'){echo 'checked';}}?> name="vArquivo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Arquivo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aArquivo'])){ if($permissoes['aArquivo'] == '1'){echo 'checked';}}?> name="aArquivo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Arquivo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eArquivo'])){ if($permissoes['eArquivo'] == '1'){echo 'checked';}}?> name="eArquivo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Arquivo</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dArquivo'])){ if($permissoes['dArquivo'] == '1'){echo 'checked';}}?> name="dArquivo" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Arquivo</span>
                                        </label>
                                    </td>
                                 
                                </tr>
                                
                                <tr><td colspan="4"></td></tr>

                                <tr>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vLancamento'])){ if($permissoes['vLancamento'] == '1'){echo 'checked';}}?> name="vLancamento" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Lançamento</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['aLancamento'])){ if($permissoes['aLancamento'] == '1'){echo 'checked';}}?> name="aLancamento" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Adicionar Lançamento</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['eLancamento'])){ if($permissoes['eLancamento'] == '1'){echo 'checked';}}?> name="eLancamento" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Editar Lançamento</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['dLancamento'])){ if($permissoes['dLancamento'] == '1'){echo 'checked';}}?> name="dLancamento" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Excluir Lançamento</span>
                                        </label>
                                    </td>
                                 
                                </tr>

                                <tr><td colspan="4"></td></tr>

                                <tr>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['rCliente'])){ if($permissoes['rCliente'] == '1'){echo 'checked';}}?> name="rCliente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Cliente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['rServico'])){ if($permissoes['rServico'] == '1'){echo 'checked';}}?> name="rServico" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Serviço</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['rOs'])){ if($permissoes['rOs'] == '1'){echo 'checked';}}?> name="rOs" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório OS</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['rProduto'])){ if($permissoes['rProduto'] == '1'){echo 'checked';}}?> name="rProduto" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Produto</span>
                                        </label>
                                    </td>
                                 
                                </tr>



                                <tr><td colspan="4"></td></tr>

                                <tr>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['rPessoaFisica'])){ if($permissoes['rPessoaFisica'] == '1'){echo 'checked';}}?> name="rPessoaFisica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Pessoa Física</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['rPessoaJuridica'])){ if($permissoes['rPessoaJuridica'] == '1'){echo 'checked';}}?> name="rPessoaJuridica" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Pessoa Jurídica</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['rSolicitacao'])){ if($permissoes['rSolicitacao'] == '1'){echo 'checked';}}?> name="rSolicitacao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Solicitação</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['rUsuario'])){ if($permissoes['rUsuario'] == '1'){echo 'checked';}}?> name="rUsuario" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Usuário</span>
                                        </label>
                                    </td>
                                 
                                </tr>


                                <tr><td colspan="4"></td></tr>
                                <tr>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['rVenda'])){ if($permissoes['rVenda'] == '1'){echo 'checked';}}?> name="rVenda" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Venda</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['rFinanceiro'])){ if($permissoes['rFinanceiro'] == '1'){echo 'checked';}}?> name="rFinanceiro" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Relatório Financeiro</span>
                                        </label>
                                    </td>
                                    <td></td>
                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['vCadAux'])){ if($permissoes['vCadAux'] == '1'){echo 'checked';}}?> name="vCadAux" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Visualizar Cadastro Aux.</span>
                                        </label>
                                    </td>
                                </tr>
                                <tr><td colspan="4"></td></tr>

                                <tr>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['cUsuario'])){ if($permissoes['cUsuario'] == '1'){echo 'checked';}}?> name="cUsuario" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Configurar Usuário</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['cEmitente'])){ if($permissoes['cEmitente'] == '1'){echo 'checked';}}?> name="cEmitente" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Configurar Emitente</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['cPermissao'])){ if($permissoes['cPermissao'] == '1'){echo 'checked';}}?> name="cPermissao" class="marcar" type="checkbox" value="1" />
                                            <span class="lbl"> Configurar Permissão</span>
                                        </label>
                                    </td>

                                    <td>
                                        <label>
                                            <input <?php if(isset($permissoes['cBackup'])){ if($permissoes['cBackup'] == '1'){echo 'checked';}}?> name="cBackup" class="marcar" type="checkbox" value="1" />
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
                        <button type="submit" class="btn btn-primary"><i class="icon-ok icon-white"></i> Alterar</button>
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
