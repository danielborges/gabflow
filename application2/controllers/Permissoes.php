<?php

class Permissoes extends CI_Controller {

  /**
   * author: 
   * email: 
   */    
  function __construct() {
      parent::__construct();
      if( (!session_id()) || (!$this->session->userdata('logado'))) {
        redirect('gabinetevirtual/login');
      }

      if(!$this->permission->checkPermission($this->session->userdata('permissao'),'cPermissao')){
        $this->session->set_flashdata('error','Você não tem permissão para configurar as permissões no sistema.');
        redirect(base_url());
      }

      $this->load->helper(array('form', 'codegen_helper'));
      $this->load->model('permissoes_model', '', TRUE);
      $this->data['menuConfiguracoes'] = 'Permissões';
  }
	
	function index(){
		$this->gerenciar();
	}

	function gerenciar() {
        
    $this->load->library('pagination');
    
    $config['base_url'] = base_url().'index.php/permissoes/gerenciar/';
    $config['total_rows'] = $this->permissoes_model->count('permissoes');
    $config['per_page'] = 10;
    $config['next_link'] = 'Próxima';
    $config['prev_link'] = 'Anterior';
    $config['full_tag_open'] = '<div class="pagination alternate"><ul>';
    $config['full_tag_close'] = '</ul></div>';
    $config['num_tag_open'] = '<li>';
    $config['num_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li><a style="color: #2D335B"><b>';
    $config['cur_tag_close'] = '</b></a></li>';
    $config['prev_tag_open'] = '<li>';
    $config['prev_tag_close'] = '</li>';
    $config['next_tag_open'] = '<li>';
    $config['next_tag_close'] = '</li>';
    $config['first_link'] = 'Primeira';
    $config['last_link'] = 'Última';
    $config['first_tag_open'] = '<li>';
    $config['first_tag_close'] = '</li>';
    $config['last_tag_open'] = '<li>';
    $config['last_tag_close'] = '</li>';

    $this->pagination->initialize($config); 	

	  $this->data['results'] = $this->permissoes_model->get('permissoes','idPermissao,nome,data,situacao','',$config['per_page'],$this->uri->segment(3));
     
    $this->data['view'] = 'permissoes/permissoes';
   	$this->load->view('tema/topo',$this->data);
  }
	
  function adicionar() {

    $this->load->library('form_validation');
    $this->data['custom_error'] = '';

    $this->form_validation->set_rules('nome', 'Nome', 'trim|required');
   
    if ($this->form_validation->run() == false) {
        $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
    } else {
        
            $nomePermissao = $this->input->post('nome');
            $cadastro = date('Y-m-d');
            $situacao = 1;

            $permissoes = array(

                  'aCliente' => $this->input->post('aCliente'),
                  'eCliente' => $this->input->post('eCliente'),
                  'dCliente' => $this->input->post('dCliente'),
                  'vCliente' => $this->input->post('vCliente'),

                  'aPessoaFisica' => $this->input->post('aPessoaFisica'),
                  'ePessoaFisica' => $this->input->post('ePessoaFisica'),
                  'dPessoaFisica' => $this->input->post('dPessoaFisica'),
                  'vPessoaFisica' => $this->input->post('vPessoaFisica'),

                  'aPessoaJuridica' => $this->input->post('aPessoaJuridica'),
                  'ePessoaJuridica' => $this->input->post('ePessoaJuridica'),
                  'dPessoaJuridica' => $this->input->post('dPessoaJuridica'),
                  'vPessoaJuridica' => $this->input->post('vPessoaJuridica'),                  

                  'aPartido' => $this->input->post('aPartido'),
                  'ePartido' => $this->input->post('ePartido'),
                  'dPartido' => $this->input->post('dPartido'),
                  'vPartido' => $this->input->post('vPartido'),

                  'aCargo' => $this->input->post('aCargo'),
                  'eCargo' => $this->input->post('eCargo'),
                  'dCargo' => $this->input->post('dCargo'),
                  'vCargo' => $this->input->post('vCargo'),

                  'aGrupo' => $this->input->post('aGrupo'),
                  'eGrupo' => $this->input->post('eGrupo'),
                  'dGrupo' => $this->input->post('dGrupo'),
                  'vGrupo' => $this->input->post('vGrupo'),

                  'aExpediente' => $this->input->post('aExpediente'),
                  'eExpediente' => $this->input->post('eExpediente'),
                  'dExpediente' => $this->input->post('dExpediente'),
                  'vExpediente' => $this->input->post('vExpediente'),

                  'aTipoJuridica' => $this->input->post('aTipoJuridica'),
                  'eTipoJuridica' => $this->input->post('eTipoJuridica'),
                  'dTipoJuridica' => $this->input->post('dTipoJuridica'),
                  'vTipoJuridica' => $this->input->post('vTipoJuridica'),

                  'aTipoSolicitacao' => $this->input->post('aTipoSolicitacao'),
                  'eTipoSolicitacao' => $this->input->post('eTipoSolicitacao'),
                  'dTipoSolicitacao' => $this->input->post('dTipoSolicitacao'),
                  'vTipoSolicitacao' => $this->input->post('vTipoSolicitacao'),

                  'aSituacaoSolicitacao' => $this->input->post('aSituacaoSolicitacao'),
                  'eSituacaoSolicitacao' => $this->input->post('eSituacaoSolicitacao'),
                  'dSituacaoSolicitacao' => $this->input->post('dSituacaoSolicitacao'),
                  'vSituacaoSolicitacao' => $this->input->post('vSituacaoSolicitacao'),

                  'aProfissao' => $this->input->post('aProfissao'),
                  'eProfissao' => $this->input->post('eProfissao'),
                  'dProfissao' => $this->input->post('dProfissao'),
                  'vProfissao' => $this->input->post('vProfissao'),
                  
                  'aSolicitacao' => $this->input->post('aSolicitacao'),
                  'eSolicitacao' => $this->input->post('eSolicitacao'),
                  'dSolicitacao' => $this->input->post('dSolicitacao'),
                  'vSolicitacao' => $this->input->post('vSolicitacao'),

                  'aAcaoSolicitacao' => $this->input->post('aAcaoSolicitacao'),
                  'eAcaoSolicitacao' => $this->input->post('eAcaoSolicitacao'),
                  'dAcaoSolicitacao' => $this->input->post('dAcaoSolicitacao'),
                  'vAcaoSolicitacao' => $this->input->post('vAcaoSolicitacao'),

                  'aProduto' => $this->input->post('aProduto'),
                  'eProduto' => $this->input->post('eProduto'),
                  'dProduto' => $this->input->post('dProduto'),
                  'vProduto' => $this->input->post('vProduto'),

                  'aServico' => $this->input->post('aServico'),
                  'eServico' => $this->input->post('eServico'),
                  'dServico' => $this->input->post('dServico'),
                  'vServico' => $this->input->post('vServico'),

                  'aOs' => $this->input->post('aOs'),
                  'eOs' => $this->input->post('eOs'),
                  'dOs' => $this->input->post('dOs'),
                  'vOs' => $this->input->post('vOs'),

                  'aVenda' => $this->input->post('aVenda'),
                  'eVenda' => $this->input->post('eVenda'),
                  'dVenda' => $this->input->post('dVenda'),
                  'vVenda' => $this->input->post('vVenda'),

                  'aArquivo' => $this->input->post('aArquivo'),
                  'eArquivo' => $this->input->post('eArquivo'),
                  'dArquivo' => $this->input->post('dArquivo'),
                  'vArquivo' => $this->input->post('vArquivo'),

                  'aLancamento' => $this->input->post('aLancamento'),
                  'eLancamento' => $this->input->post('eLancamento'),
                  'dLancamento' => $this->input->post('dLancamento'),
                  'vLancamento' => $this->input->post('vLancamento'),

                  'cUsuario' => $this->input->post('cUsuario'),
                  'cEmitente' => $this->input->post('cEmitente'),
                  'cPermissao' => $this->input->post('cPermissao'),
                  'cBackup' => $this->input->post('cBackup'),

                  'rCliente' => $this->input->post('rCliente'),
                  'rProduto' => $this->input->post('rProduto'),
                  'rServico' => $this->input->post('rServico'),
                  'rOs' => $this->input->post('rOs'),
                  'rVenda' => $this->input->post('rVenda'),
                  'rFinanceiro' => $this->input->post('rFinanceiro'),
                  'rPessoaFisica' => $this->input->post('rPessoaFisica'),
                  'rPessoaJuridica' => $this->input->post('rPessoaJuridica'),
                  'rSolicitacao' => $this->input->post('rSolicitacao'),
                  'rUsuario' => $this->input->post('rUsuario'),                  

                  'vCadAux' => $this->input->post('vCadAux')

            );
            $permissoes = serialize($permissoes);

            $data = array(
                'nome' => $nomePermissao,
                'data' => $cadastro,
                'permissoes' => $permissoes,
                'situacao' => $situacao
            );

            if ($this->permissoes_model->add('permissoes', $data) == TRUE) {

                $this->session->set_flashdata('success', 'Permissão adicionada com sucesso!');
                redirect(base_url() . 'index.php/permissoes/adicionar/');
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro.</p></div>';
            }
        }

        $this->data['view'] = 'permissoes/adicionarPermissao';
        $this->load->view('tema/topo', $this->data);

    }

    function editar() {

        
        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        $this->form_validation->set_rules('nome', 'Nome', 'trim|required');
        if ($this->form_validation->run() == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            
            $nomePermissao = $this->input->post('nome');
            $situacao = $this->input->post('situacao');
            $permissoes = array(

                  'aCliente' => $this->input->post('aCliente'),
                  'eCliente' => $this->input->post('eCliente'),
                  'dCliente' => $this->input->post('dCliente'),
                  'vCliente' => $this->input->post('vCliente'),

                  'aPessoaFisica' => $this->input->post('aPessoaFisica'),
                  'ePessoaFisica' => $this->input->post('ePessoaFisica'),
                  'dPessoaFisica' => $this->input->post('dPessoaFisica'),
                  'vPessoaFisica' => $this->input->post('vPessoaFisica'),

                  'aPessoaJuridica' => $this->input->post('aPessoaJuridica'),
                  'ePessoaJuridica' => $this->input->post('ePessoaJuridica'),
                  'dPessoaJuridica' => $this->input->post('dPessoaJuridica'),
                  'vPessoaJuridica' => $this->input->post('vPessoaJuridica'),                   

                  'aPartido' => $this->input->post('aPartido'),
                  'ePartido' => $this->input->post('ePartido'),
                  'dPartido' => $this->input->post('dPartido'),
                  'vPartido' => $this->input->post('vPartido'),

                  'aCargo' => $this->input->post('aCargo'),
                  'eCargo' => $this->input->post('eCargo'),
                  'dCargo' => $this->input->post('dCargo'),
                  'vCargo' => $this->input->post('vCargo'),

                  'aGrupo' => $this->input->post('aGrupo'),
                  'eGrupo' => $this->input->post('eGrupo'),
                  'dGrupo' => $this->input->post('dGrupo'),
                  'vGrupo' => $this->input->post('vGrupo'),

                  'aExpediente' => $this->input->post('aExpediente'),
                  'eExpediente' => $this->input->post('eExpediente'),
                  'dExpediente' => $this->input->post('dExpediente'),
                  'vExpediente' => $this->input->post('vExpediente'),

                  'aTipoJuridica' => $this->input->post('aTipoJuridica'),
                  'eTipoJuridica' => $this->input->post('eTipoJuridica'),
                  'dTipoJuridica' => $this->input->post('dTipoJuridica'),
                  'vTipoJuridica' => $this->input->post('vTipoJuridica'),

                  'aTipoSolicitacao' => $this->input->post('aTipoSolicitacao'),
                  'eTipoSolicitacao' => $this->input->post('eTipoSolicitacao'),
                  'dTipoSolicitacao' => $this->input->post('dTipoSolicitacao'),
                  'vTipoSolicitacao' => $this->input->post('vTipoSolicitacao'),

                  'aSituacaoSolicitacao' => $this->input->post('aSituacaoSolicitacao'),
                  'eSituacaoSolicitacao' => $this->input->post('eSituacaoSolicitacao'),
                  'dSituacaoSolicitacao' => $this->input->post('dSituacaoSolicitacao'),
                  'vSituacaoSolicitacao' => $this->input->post('vSituacaoSolicitacao'),

                  'aProfissao' => $this->input->post('aProfissao'),
                  'eProfissao' => $this->input->post('eProfissao'),
                  'dProfissao' => $this->input->post('dProfissao'),
                  'vProfissao' => $this->input->post('vProfissao'),

                  'aSolicitacao' => $this->input->post('aSolicitacao'),
                  'eSolicitacao' => $this->input->post('eSolicitacao'),
                  'dSolicitacao' => $this->input->post('dSolicitacao'),
                  'vSolicitacao' => $this->input->post('vSolicitacao'),

                  'aAcaoSolicitacao' => $this->input->post('aAcaoSolicitacao'),
                  'eAcaoSolicitacao' => $this->input->post('eAcaoSolicitacao'),
                  'dAcaoSolicitacao' => $this->input->post('dAcaoSolicitacao'),
                  'vAcaoSolicitacao' => $this->input->post('vAcaoSolicitacao'),

                  'aProduto' => $this->input->post('aProduto'),
                  'eProduto' => $this->input->post('eProduto'),
                  'dProduto' => $this->input->post('dProduto'),
                  'vProduto' => $this->input->post('vProduto'),

                  'aServico' => $this->input->post('aServico'),
                  'eServico' => $this->input->post('eServico'),
                  'dServico' => $this->input->post('dServico'),
                  'vServico' => $this->input->post('vServico'),

                  'aOs' => $this->input->post('aOs'),
                  'eOs' => $this->input->post('eOs'),
                  'dOs' => $this->input->post('dOs'),
                  'vOs' => $this->input->post('vOs'),

                  'aVenda' => $this->input->post('aVenda'),
                  'eVenda' => $this->input->post('eVenda'),
                  'dVenda' => $this->input->post('dVenda'),
                  'vVenda' => $this->input->post('vVenda'),

                  'aArquivo' => $this->input->post('aArquivo'),
                  'eArquivo' => $this->input->post('eArquivo'),
                  'dArquivo' => $this->input->post('dArquivo'),
                  'vArquivo' => $this->input->post('vArquivo'),

                  'aLancamento' => $this->input->post('aLancamento'),
                  'eLancamento' => $this->input->post('eLancamento'),
                  'dLancamento' => $this->input->post('dLancamento'),
                  'vLancamento' => $this->input->post('vLancamento'),

                  'cUsuario' => $this->input->post('cUsuario'),
                  'cEmitente' => $this->input->post('cEmitente'),
                  'cPermissao' => $this->input->post('cPermissao'),
                  'cBackup' => $this->input->post('cBackup'),

                  'rCliente' => $this->input->post('rCliente'),
                  'rProduto' => $this->input->post('rProduto'),
                  'rServico' => $this->input->post('rServico'),
                  'rOs' => $this->input->post('rOs'),
                  'rVenda' => $this->input->post('rVenda'),
                  'rFinanceiro' => $this->input->post('rFinanceiro'),
                  'rPessoaFisica' => $this->input->post('rPessoaFisica'),
                  'rPessoaJuridica' => $this->input->post('rPessoaJuridica'),
                  'rSolicitacao' => $this->input->post('rSolicitacao'),
                  'rUsuario' => $this->input->post('rUsuario'),

                  'vCadAux' => $this->input->post('vCadAux')

            );
            $permissoes = serialize($permissoes);

            $data = array(
                'nome' => $nomePermissao,
                'permissoes' => $permissoes,
                'situacao' => $situacao
            );

            if ($this->permissoes_model->edit('permissoes', $data, 'idPermissao', $this->input->post('idPermissao')) == TRUE) {
                $this->session->set_flashdata('success', 'Permissão editada com sucesso!');
                redirect(base_url() . 'index.php/permissoes/editar/'.$this->input->post('idPermissao'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um errro.</p></div>';
            }
        }

        $this->data['result'] = $this->permissoes_model->getById($this->uri->segment(3));

        $this->data['view'] = 'permissoes/editarPermissao';
        $this->load->view('tema/topo', $this->data);

    }
	
    function desativar() {
        
        $id =  $this->input->post('id');
        if ($id == null) {
            $this->session->set_flashdata('error','Erro ao tentar desativar permissão.');            
            redirect(base_url().'index.php/permissoes/gerenciar/');
        }

        $data = array(
          'situacao' => false
        );

        if($this->permissoes_model->edit('permissoes',$data,'idPermissao',$id)) {
          $this->session->set_flashdata('success','Permissão desativada com sucesso!');  
        } else {
          $this->session->set_flashdata('error','Erro ao desativar permissão!');  
        } 
                 
        redirect(base_url().'index.php/permissoes/gerenciar/');
    }
}