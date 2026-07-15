<?php

class TipoSolicitacao extends CI_Controller {
    
    /**
     * author: Daniel Borges    
     * email: dprata@gmail.com
     */    
    function __construct() {
        parent::__construct();
        
        if( (!session_id()) || (!$this->session->userdata('logado'))){
            redirect('gabinetevirtual/login');
        }

        $this->load->helper(array('codegen_helper'));
        $this->load->model('TipoSolicitacao_model','',TRUE);
        $this->data['menuCadAux'] = 'tipoSolicitacao';

	}	
	
	function index() {
		$this->gerenciar();
	}

	function gerenciar() {

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vTipoSolicitacao')) {
           $this->session->set_flashdata('error','Você não tem permissão para visualizar o cadastro de Tipo de Solicitação.');
           redirect('gabinetevirtual');
        }
        $this->load->library('table');
        $this->load->library('pagination');
        
   
        $config['base_url'] = base_url().'index.php/tipoSolicitacao/gerenciar/';
        $config['total_rows'] = $this->TipoSolicitacao_model->count('tipo_solicitacao');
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
        
	    $this->data['results'] = $this->TipoSolicitacao_model->get('tipo_solicitacao','id,descricao','',$config['per_page'],$this->uri->segment(3));      	
       	$this->data['view'] = 'tipoSolicitacao/tipoSolicitacao';
       	$this->load->view('tema/topo',$this->data); 
    }
	
    function adicionar() {
        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'aTipoSolicitacao')){
           $this->session->set_flashdata('error','Você não tem permissão para adicionar Tipo de Solicitação.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        if ($this->form_validation->run('tipoSolicitacao') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = array(
                'descricao' => set_value('descricao')
            );

            if ($this->TipoSolicitacao_model->add('tipo_solicitacao', $data) == TRUE) {
                $this->session->set_flashdata('success','Tipo de Solicitação adicionada com sucesso!');
                redirect(base_url() . 'index.php/tipoSolicitacao/adicionar/');
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro.</p></div>';
            }
        }
        $this->data['view'] = 'tipoSolicitacao/adicionarTipoSolicitacao';
        $this->load->view('tema/topo', $this->data);

    }

    function editar() {      

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))){
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'eTipoSolicitacao')){
           $this->session->set_flashdata('error','Você não tem permissão para editar Tipo de Solicitação.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');

        $this->data['custom_error'] = '';

        if ($this->form_validation->run('tipoSolicitacao') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = array(
                'descricao' => $this->input->post('descricao')
            );

            if ($this->TipoSolicitacao_model->edit('tipo_solicitacao', $data, 'id', $this->input->post('id')) == TRUE) {
                $this->session->set_flashdata('success','Tipo Solicitação editada com sucesso!');
                redirect(base_url() . 'index.php/tipoSolicitacao/editar/'.$this->input->post('id'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro</p></div>';
            }
        }

        $this->data['result'] = $this->TipoSolicitacao_model->getById($this->uri->segment(3));
        $this->data['view'] = 'tipoSolicitacao/editarTipoSolicitacao';
        $this->load->view('tema/topo', $this->data);

    }

    public function visualizar() {

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))){
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vTipoSolicitacao')){
           $this->session->set_flashdata('error','Você não tem permissão para visualizar Tipo de Solicitação.');
           redirect('gabinetevirtual');
        }

        $this->data['custom_error'] = '';
        $this->data['result'] = $this->TipoSolicitacao_model->getById($this->uri->segment(3));
        $this->data['view'] = 'tipoSolicitacao/visualizar';
        $this->load->view('tema/topo', $this->data);

        
    }
	
    public function excluir() {
            
        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'dTipoSolicitacao')) {
           $this->session->set_flashdata('error','Você não tem permissão para excluir Tipo de Solicitação.');
           redirect('gabinetevirtual');
        }
        
        $id =  $this->input->post('id');
        if ($id == null) {
            $this->session->set_flashdata('error','Erro ao tentar excluir Tipo de Solicitação.');            
            redirect(base_url().'index.php/tipoSolicitacao/gerenciar/');
        }

        $this->TipoSolicitacao_model->delete('tipo_solicitacao','id',$id); 

        $this->session->set_flashdata('success','Tipo de Solicitação excluido com sucesso!');            
        redirect(base_url().'index.php/tipoSolicitacao/gerenciar/');
    }
}