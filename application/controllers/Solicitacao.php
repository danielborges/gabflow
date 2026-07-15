<?php

class Solicitacao extends CI_Controller {
    
    /**
     * author: Daniel Borges 
     * email: dprata@gmail.com
     */
    function __construct() {
        parent::__construct();
        
        if( (!session_id()) || (!$this->session->userdata('logado'))) {
            redirect('gabinetevirtual/login');
        }
		
		$this->load->helper(array('form','codegen_helper'));
		$this->load->model('solicitacao_model','',TRUE);
        $this->load->model('pessoaFisica_model','',TRUE);
		$this->data['menuSolicitacao'] = 'Solicitacao';
	}	
	
	function index() {
		$this->gerenciar();
	}

	function gerenciar() {
        
        $this->load->library('pagination');
        
        $where_array = array();

        $id_pesquisa_pfisica = $this->input->get('id_pesquisa_pfisica');
        $status = $this->input->get('status');
        $de = $this->input->get('data');
        $ate = $this->input->get('data2');

        if($id_pesquisa_pfisica){
           $where_array['id_fisica'] = $id_pesquisa_pfisica;
        }
        if($status){
            $where_array['status'] = $status;
        }
        if($de){

            $de = explode('/', $de);
            $de = $de[2].'-'.$de[1].'-'.$de[0];

            $where_array['de'] = $de;
        }
        if($ate){
            $ate = explode('/', $ate);
            $ate = $ate[2].'-'.$ate[1].'-'.$ate[0];

            $where_array['ate'] = $ate;
        }
        
        $config['base_url'] = base_url().'index.php/solicitacao/gerenciar/';
        $config['total_rows'] = $this->solicitacao_model->count('solicitacao');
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
        //log_message('error', 'where_array 2' . $where_array['id_pessoa_pfisica']);	

		$this->data['results'] = $this->solicitacao_model->getSolicitacao('solicitacao','solicitacao.id, descricao, id_expediente, dt_inicio, dt_fim, id_fisica, id_interessado_fis, id_pessoa_juridica, id_interessado_jur, solicitacao.id_bairro, id_tp_solicitacao, id_orgao_encaminhado, id_situacao, id_responsavel, ref_solicitacao, texto_solicitacao, id_usuario', $where_array,$config['per_page'],$this->uri->segment(3));
        $this->data['situacoes'] = $this->solicitacao_model->getSituacaoSolicitacao();
       
	    $this->data['view'] = 'solicitacao/solicitacao';
       	$this->load->view('tema/topo',$this->data);     
		
    }
	
    function adicionar() {

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'aSolicitacao')){
           $this->session->set_flashdata('error','Você não tem permissão para adicionar Solicitação.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';
        
        if ($this->form_validation->run('solicitacao') == false) {
           $this->data['custom_error'] = (validation_errors() ? true : false);
        } else {

            $dataInicial = $this->input->post('dt_inicio');
            $dataFinal = $this->input->post('dt_fim');

            try {
                
                $dataInicial = explode('/', $dataInicial);
                $dataInicial = $dataInicial[2].'-'.$dataInicial[1].'-'.$dataInicial[0];

                if($dataFinal){
                    $dataFinal = explode('/', $dataFinal);
                    $dataFinal = $dataFinal[2].'-'.$dataFinal[1].'-'.$dataFinal[0];
                }else{
                    $dataFinal = date('Y/m/d');
                }

            } catch (Exception $e) {
               $dataInicial = date('Y/m/d'); 
               $dataFinal = date('Y/m/d');
            }

            /*
            $data = array(
                'dt_inicio' => $dataInicial,
                'id_fisica' => $this->input->post('id_fisica'),//set_value('idCliente'),
                'id_usuario' => $this->input->post('id_usuario'),//set_value('idUsuario'),
                'dt_fim' => $dataFinal,
                'descricao' => set_value('descricao'),
                'id_expediente' => set_value('id_expediente'),
                'id_interessado_fis' => set_value('id_interessado_fis'),
                'id_juridica' => set_value('id_juridica'),
                'id_interessado_jur' => set_value('id_interessado_jur'),
                'id_bairro' => set_value('id_bairro'),
                'id_tp_solicitacao' => set_value('id_tp_solicitacao'),
                'id_orgao_encaminhado' => set_value('id_orgao_encaminhado'),
                'id_situacao' => set_value('id_situacao'),
                'id_responsavel' => set_value('id_responsavel'),
                'ref_solicitacao' => set_value('ref_solicitacao'),
                'texto_solicitacao' => set_value('texto_solicitacao'),
                'finalizado' => 0
            );
            */

            $data = array(
                'dt_inicio' => $dataInicial,
                'id_fisica' => $this->input->post('id_fisica'),//set_value('idCliente'),
                'dt_fim' => $dataFinal,
                'descricao' => set_value('descricao'),
                'id_situacao' => set_value('id_situacao'),
                'dt_insercao' => date('Y-m-d'),
                'h_insercao' => date('H.i.s'),
                'id_usuario' => $this->session->userdata('id')
            );


            if ( is_numeric($id = $this->solicitacao_model->add('solicitacao', $data, true)) ) {
                $this->session->set_flashdata('success','Solicitação adicionada com sucesso!');
                redirect('solicitacao/editar/'.$id);

            } else {
                
                $this->data['custom_error'] = '<div class="form_error"><p>An Error Occured.</p></div>';
            }
        }

        $this->data['pessoaFisica'] = '';

        if($this->uri->segment(3) && is_numeric($this->uri->segment(3))) {
            $this->data['pessoaFisica'] = $this->pessoaFisica_model->getById($this->uri->segment(3));
        }
        $this->data['situacoes'] = $this->solicitacao_model->getSituacaoSolicitacao();
        $this->data['view'] = 'solicitacao/adicionarSolicitacao';
        $this->load->view('tema/topo', $this->data);
    }
    
    public function adicionarAjax() {

        $this->load->library('form_validation');

        if ($this->form_validation->run('solicitacao') == false) {
           $json = array("result"=> false);
           echo json_encode($json);
        } else {
            /*
            $data = array(
                'dt_inicio' => set_value('dt_inicio'),
                'id_fisica' => $this->input->post('id_fisica'),//set_value('idCliente'),
                'id_usuario' => $this->input->post('id_usuario'),//set_value('idUsuario'),
                'dt_fim' => set_value('dt_fim'),
                'descricao' => set_value('descricao'),
                'id_expediente' => set_value('id_expediente'),
                'id_interessado_fis' => set_value('id_interessado_fis'),
                'id_juridica' => set_value('id_juridica'),
                'id_interessado_jur' => set_value('id_interessado_jur'),
                'id_bairro' => set_value('id_bairro'),
                'id_tp_solicitacao' => set_value('id_tp_solicitacao'),
                'id_orgao_encaminhado' => set_value('id_orgao_encaminhado'),
                'id_situacao' => set_value('id_situacao'),
                'id_responsavel' => set_value('id_responsavel'),
                'ref_solicitacao' => set_value('ref_solicitacao'),
                'texto_solicitacao' => set_value('texto_solicitacao')
            );
            */

            $data = array(
                'dt_inicio' => set_value('dt_inicio'),
                'id_fisica' => $this->input->post('id_fisica'),//set_value('idCliente'),
                'dt_fim' => set_value('dt_fim'),
                'descricao' => set_value('descricao')
            );



            if ( is_numeric($id = $this->solicitacao_model->add('solicitacao', $data, true)) ) {
                $json = array("result"=> true, "id"=> $id);
                echo json_encode($json);

            } else {
                $json = array("result"=> false);
                echo json_encode($json);
            }
        }
         
    }

    function editar() {

        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))) {
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'eSolicitacao')){
           $this->session->set_flashdata('error','Você não tem permissão para editar Solicitação.');
           redirect('gabinetevirtual');
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        if ($this->form_validation->run('solicitacao') == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {

            $dataInicial = $this->input->post('dt_inicio');
            $dataFinal = $this->input->post('dt_fim');

            try {                
                $dataInicial = explode('/', $dataInicial);
                $dataInicial = $dataInicial[2].'-'.$dataInicial[1].'-'.$dataInicial[0];

                $dataFinal = explode('/', $dataFinal);
                $dataFinal = $dataFinal[2].'-'.$dataFinal[1].'-'.$dataFinal[0];

            } catch (Exception $e) {
               $dataInicial = date('Y/m/d'); 
            }

            $idSituacaoOrigem = $this->input->post('id_situacao_ori');
            $idSituacaoDestino = $this->input->post('id_situacao');
            $idUsuarioResponsavel = $this->input->post('id_usuario_responsavel');
            $transicaoWorkflow = null;
            $prazoSla = array('dt_prazo_sla' => null, 'h_prazo_sla' => null);

            if ($idSituacaoDestino !== $idSituacaoOrigem) {
                $transicaoWorkflow = $this->solicitacao_model->getTransicaoWorkflow($idSituacaoOrigem, $idSituacaoDestino, $this->session->userdata('permissao'));

                if ($transicaoWorkflow === false) {
                    $this->session->set_flashdata('error','Transicao de situacao nao permitida pelo workflow.');
                    redirect(base_url() . 'index.php/solicitacao/editar/'.$this->input->post('id'));
                }

                if ($transicaoWorkflow && (int) $transicaoWorkflow->responsavel_obrigatorio == 1 && !$idUsuarioResponsavel) {
                    $this->session->set_flashdata('error','Responsavel obrigatorio para esta transicao do workflow.');
                    redirect(base_url() . 'index.php/solicitacao/editar/'.$this->input->post('id'));
                }

                if ($transicaoWorkflow && (int) $transicaoWorkflow->sla_horas > 0) {
                    $prazoSla = $this->solicitacao_model->calcularPrazoSla(date('Y-m-d H:i:s'), $transicaoWorkflow->sla_horas);
                }
            }
            /*
            $data = array(
                'dt_inicio' => $dataInicial,
                'id_fisica' => $this->input->post('id_fisica'),//set_value('idCliente'),
                'id_usuario' => $this->input->post('id_usuario'),//set_value('idUsuario'),
                'dt_fim' => $dataFinal,
                'descricao' => $this->input->post('descricao'),
                'id_expediente' => $this->input->post('id_expediente'),
                'id_interessado_fis' => $this->input->post('id_interessado_fis'),
                'id_pessoa_juridica' => $this->input->post('id_pessoa_juridica'),
                'id_interessado_jur' => $this->input->post('id_interessado_jur'),
                'id_bairro' => $this->input->post('id_bairro'),
                'id_tp_solicitacao' => $this->input->post('id_tp_solicitacao'),
                'id_orgao_encaminhado' => $this->input->post('id_orgao_encaminhado'),
                'id_situacao' => $this->input->post('id_situacao'),
                'id_responsavel' => $this->input->post('id_responsavel'),
                'ref_solicitacao' => $this->input->post('ref_solicitacao'),
                'texto_solicitacao' => $this->input->post('texto_solicitacao')
            );
            */
            
            $data = array(
                'dt_inicio' => $dataInicial,
                'dt_fim' => $dataFinal,
                'descricao' => $this->input->post('descricao'),
                'id_situacao' => set_value('id_situacao'),
                'id_usuario_responsavel' => set_value('id_usuario_responsavel'),
                'dt_alteracao' => date('Y-m-d'),
                'h_alteracao' => date('H.i.s'),
                'id_usuario' => $this->session->userdata('id')                
            );

            if ($idSituacaoDestino !== $idSituacaoOrigem) {
                $data['sla_horas'] = ($transicaoWorkflow && $transicaoWorkflow->sla_horas) ? $transicaoWorkflow->sla_horas : null;
                $data['dt_prazo_sla'] = $prazoSla['dt_prazo_sla'];
                $data['h_prazo_sla'] = $prazoSla['h_prazo_sla'];
            }


            if ($this->solicitacao_model->edit('solicitacao', $data, 'id', $this->input->post('id')) == TRUE) {
                $flag = true;
                if ($this->input->post('id_situacao') !== $this->input->post('id_situacao_ori')) {
                    $datat = array(
                        'id_solicitacao' => set_value('id'),
                        'id_situacao_origem' => set_value('id_situacao_ori'),
                        'id_situacao' => set_value('id_situacao'),
                        'id_usuario' => $this->session->userdata('id'),
                        'id_usuario_responsavel' => set_value('id_usuario_responsavel'),
                        'sla_horas' => ($transicaoWorkflow && $transicaoWorkflow->sla_horas) ? $transicaoWorkflow->sla_horas : null,
                        'dt_prazo_sla' => $prazoSla['dt_prazo_sla'],
                        'data' => date('Y-m-d-H.i.s')
                        
                    );
                    $flag = $this->solicitacao_model->inserirTramitacao($datat);
                }
                if($flag)
                    $this->session->set_flashdata('success','Solicitação editada com sucesso!');
                else
                    $this->session->set_flashdata('error','Solicitação editada. Tramitação não gravada!');
                redirect(base_url() . 'index.php/solicitacao/editar/'.$this->input->post('id'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro</p></div>';
            }
        }

        $this->data['result'] = $this->solicitacao_model->getById($this->uri->segment(3));
        $this->data['situacoes'] = $this->solicitacao_model->getSituacaoSolicitacao();
        $this->data['acoesSolicitacao'] = $this->solicitacao_model->getAcoesSolicitacao($this->uri->segment(3));
        $this->data['anexos'] = $this->solicitacao_model->getAnexos($this->uri->segment(3));
        $this->data['tramitacoes'] = $this->solicitacao_model->getTramitacoes($this->uri->segment(3));
        $this->data['view'] = 'solicitacao/editarSolicitacao';
        $this->load->view('tema/topo', $this->data);
   
    }

    public function visualizar() {
 
        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))){
            $this->session->set_flashdata('error','Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vSolicitacao')){
           $this->session->set_flashdata('error','Você não tem permissão para visualizar Solicitação.');
           redirect('gabinetevirtual');
        }

        $this->data['custom_error'] = '';
        $this->load->model('solicitacao_model');
        $this->data['result'] = $this->solicitacao_model->getById($this->uri->segment(3));
        $this->data['view'] = 'solicitacao/visualizarSolicitacao';
        $this->load->view('tema/topo', $this->data);       
    }

    public function imprimir() {
//        log_message('debug', 'teste');

        
        if(!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))){
            $this->session->set_flashdata('error','Solicitação não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('gabinetevirtual');
        }

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'vSolicitacao')){
           $this->session->set_flashdata('error','Você não tem permissão para visualizar Solicitação.');
           redirect('gabinetevirtual');
        }

        $this->data['custom_error'] = '';
        $this->load->model('solicitacao_model');
        $this->data['result'] = $this->solicitacao_model->getById($this->uri->segment(3));

        $this->load->view('solicitacao/imprimirSolicitacao', $this->data);
       
    }
	
    function excluir() {

        if(!$this->permission->checkPermission($this->session->userdata('permissao'),'dSolicitacao')) {
           $this->session->set_flashdata('error','Você não tem permissão para excluir Solicitação.');
           redirect('gabinetevirtual');
        }
        
        $id =  $this->input->post('id');
        if ($id == null) {

            $this->session->set_flashdata('error','Erro ao tentar excluir Solicitação.');            
            redirect(base_url().'index.php/solicitacao/gerenciar/');
        }

        $this->db->where('id', $id);
        $this->db->delete('acoesSolicitacao');        
        $this->db->delete('anexos');

        $this->solicitacao_model->delete('solicitacao','id', $id);             
        

        $this->session->set_flashdata('success','Solicitação excluída com sucesso!');            
        redirect(base_url().'index.php/solicitacao/gerenciar/');        
    }


    public function autoCompletePessoaFisica() {

        if (isset($_GET['term'])){
            $q = strtolower($_GET['term']);
            $this->solicitacao_model->autoCompletePessoaFisica($q);
        }
    }

    public function autoCompleteUsuario() {

        if (isset($_GET['term'])){
            $q = strtolower($_GET['term']);
            $this->solicitacao_model->autoCompleteUsuario($q);
        }
    }

 
    public function anexar() {

        $this->load->library('upload');
        $this->load->library('image_lib');

        $upload_conf = array(
            'upload_path'   => realpath('./assets/anexos'),
            'allowed_types' => 'jpg|png|gif|jpeg|JPG|PNG|GIF|JPEG|pdf|PDF|cdr|CDR|docx|DOCX|txt', // formatos permitidos para anexos de os
            'max_size'      => 0,
            );
    
        $this->upload->initialize( $upload_conf );
        
        foreach($_FILES['userfile'] as $key=>$val) {
            $i = 1;
            foreach($val as $v)
            {
                $field_name = "file_".$i;
                $_FILES[$field_name][$key] = $v;
                $i++;   
            }
        }
        unset($_FILES['userfile']);    

        $error = array();
        $success = array();
        
        foreach($_FILES as $field_name => $file) {
            if ( ! $this->upload->do_upload($field_name))
            {
       
                $error['upload'][] = $this->upload->display_errors();
            }
            else
            {

                $upload_data = $this->upload->data();
                
                if($upload_data['is_image'] == 1) {

                   // set the resize config
                    $resize_conf = array(
    
                        'source_image'  => $upload_data['full_path'], 
                        'new_image'     => $upload_data['file_path'].'thumbs/thumb_'.$upload_data['file_name'],
                        'width'         => 200,
                        'height'        => 125
                        );

                    $this->image_lib->initialize($resize_conf);

                    if ( ! $this->image_lib->resize())
                    {
                        $error['resize'][] = $this->image_lib->display_errors();
                    } else {
                        $success[] = $upload_data;
                        $this->load->model('solicitacao_model');
                        $this->solicitacao_model->anexar($this->input->post('idOsServico'), $upload_data['file_name'] ,base_url().'assets/anexos/','thumb_'.$upload_data['file_name'],realpath('./assets/anexos/'));
                    } 
                } else {
                    $success[] = $upload_data;
                    $this->load->model('solicitacao_model');
                    $this->solicitacao_model->anexar($this->input->post('idOsServico'), $upload_data['file_name'] ,base_url().'assets/anexos/','',realpath('./assets/anexos/'));
                }                
            }
        }


        if(count($error) > 0) {
            echo json_encode(array('result'=> false, 'mensagem' => 'Nenhum arquivo foi anexado.'));
        } else {
            echo json_encode(array('result'=> true, 'mensagem' => 'Arquivo(s) anexado(s) com sucesso .'));
        }     
    }


    public function excluirAnexo($id = null){
        if ($id == null || !is_numeric($id)) {
            echo json_encode(array('result'=> false, 'mensagem' => 'Erro ao tentar excluir anexo.'));
        } else {

            $this->db->where('idAnexos', $id);
            $file = $this->db->get('anexos',1)->row();
            unlink($file->path.'/'.$file->anexo);

            if ($file->thumb != null) {
                unlink($file->path.'/thumbs/'.$file->thumb);    
            }
            
            if ($this->solicitacao_model->delete('anexos','idAnexos',$id) == true) {
                echo json_encode(array('result'=> true, 'mensagem' => 'Anexo excluído com sucesso.'));
            } else {
                echo json_encode(array('result'=> false, 'mensagem' => 'Erro ao tentar excluir anexo.'));
            }            
        }
    }


    public function downloadanexo($id = null) {
        
        if($id != null && is_numeric($id)){
            
            $this->db->where('idAnexos', $id);
            $file = $this->db->get('anexos',1)->row();
            $this->load->library('zip');
            $path = $file->path;
            $this->zip->read_file($path.'/'.$file->anexo); 
            $this->zip->download('file'.date('d-m-Y-H.i.s').'.zip'); 
        }      
    }


    public function adicionarAcao() {
        

        $idSolicitacao = $this->input->post('idSolicitacao');
        $descricao = $this->input->post('acao');
        $dataAcao = $this->input->post('dataAcao');
        $dataAcao = explode('/', $dataAcao);
        $dataAcao = $dataAcao[2].'-'.$dataAcao[1].'-'.$dataAcao[0];
        $idUsuario = $this->session->userdata('id');
        $data = array(
            'id_solicitacao'=> $idSolicitacao,
            'descricao'=> $descricao,
            'data' => $dataAcao,
            'id_usuario' => $idUsuario

        );
        //log_message("error", print_r($data));

        if($this->solicitacao_model->add('solicitacao_acao', $data) == true) {           
            echo json_encode(array('result'=> true));
        } else {
            echo json_encode(array('result'=> false));
        }      
    }

    public function excluirAcao() {
        $id = $this->input->post('idSolicitacaoAcao');
        if($this->solicitacao_model->delete('solicitacao_acao','id',$id) == true) {
            echo json_encode(array('result'=> true));
        } else {
            echo json_encode(array('result'=> false));
        }        
    }   
}
