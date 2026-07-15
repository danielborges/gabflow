<?php

class Partido extends CI_Controller {
    
    /**
     * author: Daniel Borges    
     * email: dprata@gmail.com
     */    
    function __construct() {
        parent::__construct();
        
        if((!session_id()) || (!$this->session->userdata('logado'))) {
            redirect('gabinetevirtual/login');
        }

        $this->load->helper(array('codegen_helper'));
        $this->load->model('Partido_model','',TRUE);
        $this->data['menuCadAux'] = 'partido';
	}	
	
	function index() {
		$this->gerenciar();
	}

	function gerenciar() {

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vPartido')) {
           $this->session->set_flashdata('error','Você não tem permissão para visualizar o cadastro de Partidos.');
           redirect('gabinetevirtual');
        }

        $this->load->library('table');
        $this->load->library('pagination');        
   
        $config['base_url'] = base_url().'index.php/partido/gerenciar/';
        $config['total_rows'] = $this->Partido_model->count('partido');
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
        
	    $this->data['results'] = $this->Partido_model->get('partido','id, descricao, sigla, logo','',$config['per_page'],$this->uri->segment(3));      	
       	$this->data['view'] = 'partido/partido';
       	$this->load->view('tema/topo',$this->data); 
    }
	
    function adicionar() {
        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'aPartido')) {
           $this->session->set_flashdata('error','Você não tem permissão para adicionar Partidos.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        if ($this->form_validation->run('partido') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = array(
                'descricao' => set_value('descricao'),
                'sigla' => set_value('sigla'),
                'logo' => set_value('logo')
            );

            if ($this->Partido_model->add('Partido', $data) == TRUE) {
                $this->session->set_flashdata('success','Partido adicionada com sucesso!');
                redirect(base_url() . 'index.php/partido/adicionar/');
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro.</p></div>';
            }
        }
        $this->data['view'] = 'partido/adicionarPartido';
        $this->load->view('tema/topo', $this->data);

    }

    function editar() {      

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))){
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'ePartido')){
           $this->session->set_flashdata('error','Você não tem permissão para editar Partido.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');

        $this->data['custom_error'] = '';

        if ($this->form_validation->run('partido') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = array(
                'descricao' => $this->input->post('descricao'),
                'sigla' => $this->input->post('sigla'),
                'logo' => $this->input->post('logo')
            );

            if ($this->Partido_model->edit('partido', $data, 'id', $this->input->post('id')) == TRUE) {
                $this->session->set_flashdata('success','Partido editado com sucesso!');
                redirect(base_url() . 'index.php/partido/editar/'.$this->input->post('id'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro</p></div>';
            }
        }

        $this->data['result'] = $this->Partido_model->getById($this->uri->segment(3));
        $this->data['view'] = 'partido/editarPartido';
        $this->load->view('tema/topo', $this->data);
    }

    public function visualizar() {

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))){
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vPartido')){
           $this->session->set_flashdata('error','Você não tem permissão para visualizar Partido.');
           redirect('gabinetevirtual');
        }

        $this->data['custom_error'] = '';
        $this->data['result'] = $this->Partido_model->getById($this->uri->segment(3));
        $this->data['view'] = 'partido/visualizar';
        $this->load->view('tema/topo', $this->data);       
    }
	
    public function excluir() {
            
        if (!$this->permission->checkPermission($this->session->userdata('permissao'),'dPartido')) {
           $this->session->set_flashdata('error','Você não tem permissão para excluir Partido.');
           redirect('gabinetevirtual');
        }
        
        $id =  $this->input->post('id');
        
        if ($id == null) {
            $this->session->set_flashdata('error','Erro ao tentar excluir Partido.');            
            redirect(base_url().'index.php/partido/gerenciar/');
        }

        // TODO - verificar se o partido está vinculado à alguma PF ou PJ
        /*$this->db->where('id', $id);
        $os = $this->db->get('os')->result();

        if($os != null) {

            foreach ($os as $o) {
                $this->db->where('os_id', $o->idOs);
                $this->db->delete('servicos_os');

                $this->db->where('os_id', $o->idOs);
                $this->db->delete('produtos_os');


                $this->db->where('idOs', $o->idOs);
                $this->db->delete('os');
            }
        }

        // excluindo Vendas vinculadas ao PessoaFisica
        $this->db->where('id_partido', $id);
        $vendas = $this->db->get('vendas')->result();

        if($vendas != null){

            foreach ($vendas as $v) {
                $this->db->where('vendas_id', $v->idVendas);
                $this->db->delete('itens_de_vendas');


                $this->db->where('idVendas', $v->idVendas);
                $this->db->delete('vendas');
            }
        }

        //excluindo receitas vinculadas ao PessoaFisica
        $this->db->where('PessoaFisica_id', $id);
        $this->db->delete('lancamentos');*/

        $this->partido_model->delete('Partido', 'id', $id); 

        $this->session->set_flashdata('success','Partido excluido com sucesso!');            
        redirect(base_url().'index.php/partido/gerenciar/');
    }

    public function autoCompletePartido() {        
        if (isset($_GET['term'])) {
            $q = strtolower($_GET['term']);
            $this->Partido_model->autoCompletePartido($q);
        }
    }
}