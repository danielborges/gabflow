<?php

class PessoaJuridica extends CI_Controller {
    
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
            $this->load->model('pessoaJuridica_model','',TRUE);
            $this->data['menuPessoaJuridica'] = 'pessoaJuridica';

	}	
	
	function index() {
		$this->gerenciar();
	}

	function gerenciar() {

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vPessoaJuridica')){
           $this->session->set_flashdata('error','Você não tem permissão para visualizar Pessoa Jurídica.');
           redirect('gabinetevirtual');
        }
        $this->load->library('table');
        $this->load->library('pagination');
        
   
        $config['base_url'] = base_url().'index.php/pessoaJuridica/gerenciar/';
        $config['total_rows'] = $this->pessoaJuridica_model->count('pessoa_juridica');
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
        
	    $this->data['results'] = $this->pessoaJuridica_model->get('pessoa_juridica','id, nome, cnpj, tel_primeiro','',$config['per_page'],$this->uri->segment(3));
        
       	
       	$this->data['view'] = 'pessoaJuridica/pessoaJuridica';
       	$this->load->view('tema/topo',$this->data);
		
    }

	
    function adicionar() {
        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'aPessoaJuridica')){
           $this->session->set_flashdata('error','Você não tem permissão para adicionar Pessoa Juridica.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        if ($this->form_validation->run('pessoaJuridica') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = array(
                'nome' => set_value('nome'),
                'cnpj' => set_value('cnpj'),
                'id_tipo_juridica' => set_value('id_tipo_juridica'),
                'tel_primeiro' => set_value('tel_primeiro'),
                'tel_segundo' => set_value('tel_segundo'),
                'tel_fax' => set_value('tel_fax'),
                'tel_outro' => set_value('tel_outro'),
                'email_principal' => set_value('email_principal'),
                'email_alternativo' => set_value('email_alternativo'),
                'contato' => set_value('contato'),
                'responsavel' => set_value('responsavel'),
                'tratamento' => set_value('tratamento'),
                'posicao_responsavel' => set_value('posicao_responsavel'),
                'dt_posse_responsavel' => set_value('dt_posse_responsavel'),
                'end_logradouro' => set_value('end_logradouro'),                
                'end_bairro' => set_value('end_bairro'),
                'end_cidade' => set_value('end_cidade'),
                'end_estado' => set_value('end_estado'),
                'end_numero' => set_value('end_numero'),
                'end_complemento' => set_value('end_complemento'),
                'end_cep' => set_value('end_cep'),
                'dt_insercao' => date('Y-m-d')
            );

            if ($this->pessoaJuridica_model->add('pessoa_juridica', $data) == TRUE) {
                $this->session->set_flashdata('success','Pessoa Juridica adicionada com sucesso!');
                redirect(base_url() . 'index.php/pessoaJuridica/adicionar/');
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro.</p></div>';
            }
        }
        $this->data['results'] = $this->pessoaJuridica_model->getTipoJuridica();
        $this->data['view'] = 'pessoaJuridica/adicionarPessoaJuridica';
        $this->load->view('tema/topo', $this->data);

    }

    function editar() {     

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))) {
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'ePessoaJuridica')) {
           $this->session->set_flashdata('error','Você não tem permissão para editar Pessoa Jurídica.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');

        $this->data['custom_error'] = '';

        if ($this->form_validation->run('pessoaJuridica') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = array(
                'nome' => $this->input->post('nome'),
                'cnpj' => $this->input->post('cnpj'),
                'id_tipo_juridica' =>  $this->input->post('id_tipo_juridica'),
                'tel_primeiro' => $this->input->post('tel_primeiro'),
                'tel_segundo' => $this->input->post('tel_segundo'),
                'tel_fax' => $this->input->post('tel_fax'),
                'tel_outro' => $this->input->post('tel_outro'),
                'email_principal' => $this->input->post('email_principal'),
                'email_alternativo' => $this->input->post('email_alternativo'),
                'contato' => $this->input->post('contato'),
                'responsavel' => $this->input->post('responsavel'),
                'tratamento' => $this->input->post('tratamento'),
                'posicao_responsavel' => $this->input->post('posicao_responsavel'),
                'dt_posse_responsavel' => $this->input->post('dt_posse_responsavel'),
                'end_logradouro' => $this->input->post('end_logradouro'),
                'end_bairro' => $this->input->post('end_bairro'),
                'end_cidade' => $this->input->post('end_cidade'),
                'end_estado' => $this->input->post('end_estado'),
                'end_complemento' => $this->input->post('end_complemento'),
                'end_cep' => $this->input->post('end_cep')
            );

            if ($this->pessoaJuridica_model->edit('pessoa_juridica', $data, 'id', $this->input->post('id')) == TRUE) {
                $this->session->set_flashdata('success','Pessoa Jurídica editada com sucesso!');
                redirect(base_url() . 'index.php/pessoaJuridica/editar/'.$this->input->post('id'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro</p></div>';
            }
        }

        $this->data['result'] = $this->pessoaJuridica_model->getById($this->uri->segment(3));
        $this->data['results'] = $this->pessoaJuridica_model->getTipoJuridica();
        $this->data['view'] = 'pessoaJuridica/editarPessoaJuridica';
        $this->load->view('tema/topo', $this->data);

    }

    public function visualizar() {

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))){
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vPessoaJuridica')){
           $this->session->set_flashdata('error','Você não tem permissão para visualizar Pessoa Jurídica.');
           redirect('gabinetevirtual');
        }

        $this->data['custom_error'] = '';
        $this->data['result'] = $this->pessoaJuridica_model->getById($this->uri->segment(3));
        $this->data['tipos'] = $this->pessoaJuridica_model->getTipoJuridica();
        $this->data['results'] = $this->pessoaJuridica_model->getSolicitacaoByPessoaJuridica($this->uri->segment(3));
        $this->data['view'] = 'pessoaJuridica/visualizar';
        $this->load->view('tema/topo', $this->data);

        
    }
	
    public function excluir() {
       
        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'dPessoaJuridica')) {
           $this->session->set_flashdata('error','Você não tem permissão para excluir Pessoa Jurídica .');
           redirect('gabinetevirtual');
        }
        
        $id =  $this->input->post('id');
        if ($id == null) {
            $this->session->set_flashdata('error','Erro ao tentar excluir Pessoa Jurídica.');            
            redirect(base_url().'index.php/pessoaJuridica/gerenciar/');
        }

/*
        // excluindo Solicitações vinculadas ao PessoaFisica
        $this->db->where('id_pessoa_fisica', $id);
        $solicitacao = $this->db->get('solicitacao')->result();

        if($solicitacao != null){

            foreach ($solicitacao as $o) {
                $this->db->where('os_id', $o->idOs);
                $this->db->delete('servicos_os');

                $this->db->where('os_id', $o->idOs);
                $this->db->delete('produtos_os');


                $this->db->where('idOs', $o->idOs);
                $this->db->delete('os');
            }
        }

        // excluindo Vendas vinculadas ao PessoaFisica
        $this->db->where('id_pessoaFisica', $id);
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
        $this->db->delete('lancamentos');
*/
        $this->pessoaJuridica_model->delete('pessoa_juridica','id', $id); 

        $this->session->set_flashdata('success','Pessoa Jurídica excluida com sucesso!');            
        redirect(base_url().'index.php/pessoaJuridica/gerenciar/');
    }

    public function autoCompletePessoaJuridica() {        
        if (isset($_GET['term'])) {
            $q = strtolower($_GET['term']);
            $this->pessoaJuridica_model->autoCompletePessoaJuridica($q);
        }
    }
}