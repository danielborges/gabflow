<?php

class Cargo extends CI_Controller {
    
    /**
     * author: Daniel Borges    
     * email: dprata@gmail.com
     */   
    function __construct() {
        parent::__construct();
        
        if( (!session_id()) || (!$this->session->userdata('logado'))) {
            redirect('gabinetevirtual/login');
        }
        $this->load->helper(array('codegen_helper'));
        $this->load->model('Cargo_model','',TRUE);
        $this->data['menuCadAux'] = 'cargo';

	}	
	
	function index() {
		$this->gerenciar();
	}

	function gerenciar() {

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vCargo')) {
           $this->session->set_flashdata('error','Você não tem permissão para visualizar o cadastro de Cargo.');
           redirect('gabinetevirtual');
        }
        $this->load->library('table');
        $this->load->library('pagination');        
   
        $config['base_url'] = base_url().'index.php/cargo/gerenciar/';
        $config['total_rows'] = $this->Cargo_model->count('cargo');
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
        
	    $this->data['results'] = $this->Cargo_model->get('cargo','id, descricao','',$config['per_page'],$this->uri->segment(3));      	
       	$this->data['view'] = 'cargo/cargo';
       	$this->load->view('tema/topo',$this->data); 
    }
	
    function adicionar() {
        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'aCargo')){
           $this->session->set_flashdata('error','Você não tem permissão para adicionar Cargo.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        if ($this->form_validation->run('cargo') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = array(
                'descricao' => set_value('descricao')
            );

            if ($this->Cargo_model->add('Cargo', $data) == TRUE) {
                $this->session->set_flashdata('success','Cargo adicionado com sucesso!');
                redirect(base_url() . 'index.php/cargo/adicionar/');
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro.</p></div>';
            }
        }
        $this->data['view'] = 'cargo/adicionarCargo';
        $this->load->view('tema/topo', $this->data);

    }

    function editar() {      

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))){
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'eCargo')){
           $this->session->set_flashdata('error','Você não tem permissão para editar Cargo.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');

        $this->data['custom_error'] = '';

        if ($this->form_validation->run('cargo') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = array(
                'descricao' => $this->input->post('descricao')
            );

            if ($this->Cargo_model->edit('cargo', $data, 'id', $this->input->post('id')) == TRUE) {
                $this->session->set_flashdata('success','Cargo editado com sucesso!');
                redirect(base_url() . 'index.php/cargo/editar/'.$this->input->post('id'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro</p></div>';
            }
        }


        $this->data['result'] = $this->Cargo_model->getById($this->uri->segment(3));
        $this->data['view'] = 'cargo/editarCargo';
        $this->load->view('tema/topo', $this->data);

    }

    public function visualizar() {

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))){
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vCargo')){
           $this->session->set_flashdata('error','Você não tem permissão para visualizar Tipo de Pessoa Jurídica.');
           redirect('gabinetevirtual');
        }

        $this->data['custom_error'] = '';
        $this->data['result'] = $this->Cargo_model->getById($this->uri->segment(3));
        $this->data['view'] = 'cargo/visualizar';
        $this->load->view('tema/topo', $this->data);

        
    }
	
    public function excluir() {
            
        if (!$this->permission->checkPermission($this->session->userdata('permissao'),'dCargo')) {
           $this->session->set_flashdata('error','Você não tem permissão para excluir Tipo de Pessoa Jurídica.');
           redirect('gabinetevirtual');
        }
        
        $id =  $this->input->post('id');
        if ($id == null) {
            $this->session->set_flashdata('error','Erro ao tentar excluir Tipo de Pessoa Jurídica.');            
            redirect(base_url().'index.php/cargo/gerenciar/');
        }

        $this->Cargo_model->delete('Cargo','id', $id); 

        $this->session->set_flashdata('success','Tipo de Pessoa Jurídica excluido com sucesso!');            
        redirect(base_url().'index.php/cargo/gerenciar/');
    }

    public function autoCompleteCargo() {        
        if (isset($_GET['term'])) {
            $q = strtolower($_GET['term']);
            $this->Cargo_model->autoCompleteCargo($q);
        }
    }
}