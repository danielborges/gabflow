<?php

class PessoaFisica extends CI_Controller {
    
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
        $this->load->model('pessoaFisica_model','',TRUE);
        $this->data['menuPessoaFisica'] = 'pessoaFisica';
	}	
	
	function index() {
		$this->gerenciar();
	}

    private function nullableInt($value) {
        return is_numeric($value) ? (int) $value : null;
    }

	function gerenciar() {

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vPessoaFisica')){
           $this->session->set_flashdata('error','Você não tem permissão para visualizar Pessoas Fisica.');
           redirect('gabinetevirtual');
        }
        $this->load->library('table');
        $this->load->library('pagination');
           
        $config['base_url'] = base_url().'index.php/pessoaFisica/gerenciar/';
        $config['total_rows'] = $this->pessoaFisica_model->count('pessoa_fisica');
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
        
	    $this->data['results'] = $this->pessoaFisica_model->get('pessoa_fisica','id, nome, cpf, titulo_eleitor, dt_nascimento, tratamento, end_logradouro, end_numero, end_complemento, end_bairro, end_cidade, end_estado, id_bairro, end_cep, tp_endereco, email_principal, email_alternativo, profile_fb, sexo, id_partido, id_profissao, ocupacao_atual, apelido, obs, tel_residencial, tel_comercial, tel_outro, tel_celular, whatsapp, contato_preferencial','',$config['per_page'],$this->uri->segment(3));
       	
       	$this->data['view'] = 'pessoaFisica/pessoaFisica';
       	$this->load->view('tema/topo',$this->data);		
    }

	
    function adicionar() {
        if (!$this->permission->checkPermission($this->session->userdata('permissao'),'aPessoaFisica')) {
           $this->session->set_flashdata('error','Você não tem permissão para adicionar Pessoas Fisica.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        if ($this->form_validation->run('pessoaFisica') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = array(
                'tratamento' => set_value('tratamento'),
                'nome' => set_value('nome'),
                'apelido' => set_value('apelido'),
                'sexo' => set_value('sexo'),
                'cpf' => set_value('cpf'),
                'titulo_eleitor' => set_value('titulo_eleitor'),
                'dt_nascimento' => set_value('dt_nascimento'),
                'tel_residencial' => set_value('tel_residencial'),
                'tel_celular' => '',
                'tel_comercial' => '',
                'tel_outro' => '',
                'whatsapp' => $this->input->post('whatsapp') ? 'Sim' : '',
                'email_principal' => set_value('email_principal'),
                'email_alternativo' => set_value('email_alternativo'),                
                'profile_fb' => set_value('profile_fb'),
                'end_logradouro' => set_value('end_logradouro'),
                'end_numero' => set_value('end_numero'),
                'end_bairro' => set_value('end_bairro'),
                'end_cidade' => set_value('end_cidade'),
                'end_estado' => set_value('end_estado'),
                'id_bairro' => $this->nullableInt(set_value('id_bairro')),
                'end_cep' => set_value('end_cep'),
                'ocupacao_atual' => set_value('ocupacao_atual'),
                'id_profissao' => $this->nullableInt(set_value('id_profissao')),
                'obs' => set_value('obs'),
                'contato_preferencial' => set_value('contato_preferencial'),
                'dt_insercao' => date('Y-m-d')
            );

            if ($this->pessoaFisica_model->add('pessoa_fisica', $data) == TRUE) {
                $this->session->set_flashdata('success','Pessoa Fisica adicionada com sucesso!');
                redirect(base_url() . 'index.php/pessoaFisica/adicionar/');
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro.</p></div>';
            }
        }

        $this->data['profissoes'] = $this->pessoaFisica_model->getProfissao();

        $this->data['view'] = 'pessoaFisica/adicionarPessoaFisica';
        $this->load->view('tema/topo', $this->data);

    }

    function editar() {     

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))) {
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'ePessoaFisica')) {
           $this->session->set_flashdata('error','Você não tem permissão para editar Pessoa Fisica.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');

        $this->data['custom_error'] = '';

        if ($this->form_validation->run('pessoaFisica') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = array(
                'tratamento' => $this->input->post('tratamento'),
                'nome' => $this->input->post('nome'),
                'apelido' => $this->input->post('apelido'),
                'sexo' => $this->input->post('sexo'),
                'cpf' => $this->input->post('cpf'),
                'titulo_eleitor' => $this->input->post('titulo_eleitor'), 
                'tel_residencial' => $this->input->post('tel_residencial'),
                'tel_celular' => '',
                'tel_comercial' => '',
                'tel_outro' => '',
                'whatsapp' => $this->input->post('whatsapp') ? 'Sim' : '',
                'obs' => $this->input->post('obs'),
                'email_principal' => $this->input->post('email_principal'),
                'email_alternativo' => $this->input->post('email_alternativo'),
                'profile_fb' => $this->input->post('profile_fb'),
                'contato_preferencial' => $this->input->post('contato_preferencial'),              
                'end_logradouro' => $this->input->post('end_logradouro'),
                'end_numero' => $this->input->post('end_numero'),
                'end_bairro' => $this->input->post('end_bairro'),
                'end_cidade' => $this->input->post('end_cidade'),
                'end_estado' => $this->input->post('end_estado'),
                'end_cep' => $this->input->post('end_cep')
            );

            if ($this->pessoaFisica_model->edit('pessoa_fisica', $data, 'id', $this->input->post('id')) == TRUE) {
                $this->session->set_flashdata('success','Pessoa Fisica editada com sucesso!');
                redirect(base_url() . 'index.php/pessoaFisica/editar/'.$this->input->post('id'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro</p></div>';
            }
        }

        $this->data['grupos'] = $this->pessoaFisica_model->getGrupos($this->uri->segment(3));
        $this->data['cargos'] = $this->pessoaFisica_model->getCargos($this->uri->segment(3));
        $this->data['partidos'] = $this->pessoaFisica_model->getPartidos($this->uri->segment(3));
        $this->data['solicitacoes'] = $this->pessoaFisica_model->getSolicitacaoByPessoaFisica($this->uri->segment(3));

        $this->data['result'] = $this->pessoaFisica_model->getById($this->uri->segment(3));
        $this->data['view'] = 'pessoaFisica/editarPessoaFisica';
        $this->load->view('tema/topo', $this->data);
    }

    public function visualizar() {

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))){
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vPessoaFisica')){
           $this->session->set_flashdata('error','Você não tem permissão para visualizar Pessoa Fisica.');
           redirect('gabinetevirtual');
        }

        $this->data['custom_error'] = '';
        $this->data['result'] = $this->pessoaFisica_model->getById($this->uri->segment(3));
        $this->data['results'] = $this->pessoaFisica_model->getSolicitacaoByPessoaFisica($this->uri->segment(3));
        $this->data['view'] = 'pessoaFisica/visualizar';
        $this->load->view('tema/topo', $this->data);        
    }
	
    public function excluir() {
       
        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'dPessoaFisica')) {
           $this->session->set_flashdata('error','Você não tem permissão para excluir Pessoa Fisica .');
           redirect('gabinetevirtual');
        }
        
        $id =  $this->input->post('id');
        if ($id == null) {
            $this->session->set_flashdata('error','Erro ao tentar excluir Pessoa Fisica.');            
            redirect(base_url().'index.php/pessoaFisica/gerenciar/');
        }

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

        $this->PessoaFisica_model->delete('PessoaFisica','id', $id); 

        $this->session->set_flashdata('success','Pessoa Fisica excluida com sucesso!');            
        redirect(base_url().'index.php/pessoaFisica/gerenciar/');
    }

    public function autoCompletePessoaFisica() {        
        if (isset($_GET['term'])) {
            $q = strtolower($_GET['term']);
            $this->pessoaFisica_model->autoCompletePessoaFisica($q);
        }
    }

    public function autoCompleteGrupo() {
        $id_fisica = '';

        if($this->uri->segment(3) || is_numeric($this->uri->segment(3)))
            $id_fisica = $this->uri->segment(3);

        if (isset($_GET['term'])) {
            $q = strtolower($_GET['term']);
            $this->pessoaFisica_model->autoCompleteGrupo($q, $id_fisica);
        }

    }

    public function autoCompleteCargo() {
        $id_fisica = '';

        if($this->uri->segment(3) || is_numeric($this->uri->segment(3)))
            $id_fisica = $this->uri->segment(3);
        
        if (isset($_GET['term'])) {
            $q = strtolower($_GET['term']);
            $this->pessoaFisica_model->autoCompleteCargo($q, $id_fisica);
        }
    }

    public function adicionarGrupo() {
        
        $idGrupo = $this->input->post('idGrupo');
        $idPessoaFisica = $this->input->post('idPessoaFisica');

        $data = array(
            'id_pessoa_fisica'=> $idPessoaFisica,
            'id_grupo'=> $idGrupo
        );

        if($this->pessoaFisica_model->add('pessoa_fisica_grupo', $data) == true) {           
            echo json_encode(array('result'=> true));
        } else {
            echo json_encode(array('result'=> false));
        }      
    }

    public function adicionarPartido() {
        
        $idPartido = $this->input->post('idPartido');
        $idPessoaFisica = $this->input->post('idPessoaFisica');

        $data = array(
            'id_pessoa_fisica'=> $idPessoaFisica,
            'id_partido'=> $idPartido
        );

        if($this->pessoaFisica_model->add('pessoa_fisica_partido', $data) == true) {           
            echo json_encode(array('result'=> true));
        } else {
            echo json_encode(array('result'=> false));
        }      
    }

    public function adicionarCargo() {
        
        $idCargo = $this->input->post('idCargo');
        $idPessoaFisica = $this->input->post('idPessoaFisica');
        $idPessoaJuridica = $this->input->post('idPessoaJuridica');

        log_message("error",  "ID_CARGO: ".$idCargo );

        $data = array(
            'id_pessoa_fisica'=> $idPessoaFisica,
            'id_cargo'=> $idCargo,
            'id_pessoa_juridica'=> $idPessoaJuridica
        );

        if($this->pessoaFisica_model->add('pessoa_fisica_cargo', $data) == true) {           
            echo json_encode(array('result'=> true));
        } else {
            echo json_encode(array('result'=> false));
        }      
    }

    function excluirGrupo() {
        
        $ID = $this->input->post('idPessoaGrupo');
        if($this->pessoaFisica_model->delete('pessoa_fisica_grupo','id',$ID) == true) {
            echo json_encode(array('result'=> true));
        } else {
            echo json_encode(array('result'=> false));
        }
    }
}
