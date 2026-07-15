<?php
class Solicitacao_model extends CI_Model {

    /**
     * author: Daniel Borges 
     * email: dprata@gmail.com
     */
    
    function __construct() {
        parent::__construct();
    }

    
    function get($table,$fields,$where='',$perpage=0,$start=0,$one=false,$array='array'){
        
        $this->db->select($fields.',pessoa_fisica.nome');
        $this->db->from($table);
        $this->db->join('pessoa_fisica','pessoa_fisica.id = solicitacao.id_pessoa_fisica');
        $this->db->limit($perpage,$start);
        $this->db->order_by('id','desc');
        if($where){
            $this->db->where($where);
        }
        
        $query = $this->db->get();
        
        $result =  !$one  ? $query->result() : $query->row();
        return $result;
    }


    function getSolicitacao($table, $fields, $where='', $perpage=0, $start=0, $one=false, $array='array') {

       // $lista_pessoaFisicas = array();
        //log_message('error', 'where555 ' . $where['id_fisica']);

        if($where) {
            if(array_key_exists('id_fisica', $where)) {
                /*
                $this->db->select('id_fisica');
                $this->db->like('nome', $where['pesquisa']);
                $this->db->limit(5);
                $pessoaFisicas = $this->db->get('pessoa_fisica')->result();

                foreach ($pessoaFisicas as $c) {
                    array_push($lista_pessoaFisicas, $c->id_fisica);
                }
                */
                 $this->db->where('id_fisica' ,$where['id_fisica']);
            }
        }

        $this->db->select($fields.',pessoa_fisica.nome as nome_pessoa_fisica, usuarios.nome');
        $this->db->from($table);
        $this->db->join('pessoa_fisica','pessoa_fisica.id = solicitacao.id_fisica');
        $this->db->join('usuarios','usuarios.idUsuarios = solicitacao.id_usuario','left');

        // condicionais da pesquisa

        // condicional de status
        if(array_key_exists('status',$where)){
            $this->db->where('id_situacao',$where['status']);
        }

        // condicional de pessoa física
        /*if(array_key_exists('pesquisa',$where)) {
            if($lista_clientes != null){
                $this->db->where_in('solicitacao.id_fisica', $lista_pessoaFisicas);
            }
        }*/

        // condicional data inicial
        if(array_key_exists('de',$where)){
            $this->db->where('dt_inicio >=' ,$where['de']);
        }
        // condicional data final
        if(array_key_exists('ate',$where)){

            $this->db->where('dt_fim <=', $where['ate']);
        }
        
        $this->db->limit($perpage,$start);


        $this->db->order_by('solicitacao.id','desc');
        $query = $this->db->get();

        $result =  !$one  ? $query->result() : $query->row();
        return $result;
    }

    function getById($id){
        $this->db->select('s.id as id_solicitacao, s.*, pf.*, u.telefone, u.email, u.nome as nomeusuario, resp.idUsuarios as id_usuario_responsavel, resp.nome as nome_usuario_responsavel, resp.telefone as telefone_responsavel, resp.email as email_responsavel');
        //$this->db->select('solicitacao.*, pessoa_fisica.*');
        $this->db->from('solicitacao as s');
        $this->db->join('pessoa_fisica as pf','pf.id = s.id_fisica');
        $this->db->join('usuarios as u','u.idUsuarios = s.id_usuario', 'left outer');
        $this->db->join('usuarios as resp','resp.idUsuarios = s.id_usuario_responsavel', 'left outer');
        $this->db->where('s.id',$id);
        $this->db->limit(1);
        return $this->db->get()->row();
    }

    
    function add($table,$data,$returnId = false){

        $this->db->insert($table, $data);         
        if ($this->db->affected_rows() == '1')
		{
            if($returnId == true){
                return $this->db->insert_id($table);
            }
			return TRUE;
		}
		
		return FALSE;       
    }
    
    function edit($table,$data,$fieldID,$ID){
        $this->db->where($fieldID,$ID);
        $this->db->update($table, $data);

        if ($this->db->affected_rows() >= 0)
		{
			return TRUE;
		}
		
		return FALSE;       
    }
    
    function delete($table,$fieldID,$ID){
        $this->db->where($fieldID,$ID);
        $this->db->delete($table);
        if ($this->db->affected_rows() == '1')
		{
			return TRUE;
		}
		
		return FALSE;        
    }   

    function count($table){
	   return $this->db->count_all($table);
    }
    

    public function autoCompletePessoaFisica($q) {

        $this->db->select('*');
        $this->db->limit(5);
        $this->db->like('nome', $q);
        $query = $this->db->get('pessoa_fisica');
        if($query->num_rows() > 0){
            foreach ($query->result_array() as $row){
                $row_set[] = array('label'=>$row['nome'].' | Telefone: '.$row['tel_celular'],'id'=>$row['id']);
            }
            echo json_encode($row_set);
        }
    }

    public function autoCompleteUsuario($q) {

        $this->db->select('*');
        $this->db->limit(5);
        $this->db->like('nome', $q);
        $this->db->where('situacao',1);
        $query = $this->db->get('usuarios');
        if($query->num_rows() > 0){
            foreach ($query->result_array() as $row){
                $row_set[] = array('label'=>$row['nome'].' | Telefone: '.$row['telefone'],'id'=>$row['idUsuarios']);
            }
            echo json_encode($row_set);
        }
    }



    public function autoCompleteServico($q){

        $this->db->select('*');
        $this->db->limit(5);
        $this->db->like('nome', $q);
        $query = $this->db->get('servicos');
        if($query->num_rows() > 0){
            foreach ($query->result_array() as $row){
                $row_set[] = array('label'=>$row['nome'].' | Preço: R$ '.$row['preco'],'id'=>$row['idServicos'],'preco'=>$row['preco']);
            }
            echo json_encode($row_set);
        }
    }

    public function getAcoesSolicitacao($id) {
        
        $this->db->select('s.*, u.nome');
        $this->db->from('solicitacao_acao  as s');
        $this->db->join('usuarios as u', 's.id_usuario = u.idUsuarios', 'LEFT');
       // $this->db->join('produtos','produtos.idProdutos = produtos_os.produtos_id');
        $this->db->where('s.id_solicitacao',$id);
        return $this->db->get()->result();
    }

    public function anexar($os, $anexo, $url, $thumb, $path){
        
        $this->db->set('anexo',$anexo);
        $this->db->set('url',$url);
        $this->db->set('thumb',$thumb);
        $this->db->set('path',$path);
        $this->db->set('os_id',$os);

        return $this->db->insert('anexos');
    }

    public function getAnexos($id_solicitacao,$perpage=0,$start=0){
        $this->db->from('documentos as d');
        $this->db->join('solicitacao as s', 's.id = d.id_solicitacao');
        $this->db->where('id_solicitacao',$id_solicitacao);
        $this->db->select('d.*');
        $this->db->order_by('id','desc');





        return $this->db->get()->result();
    }

    public function getSituacaoSolicitacao() {
        $this->db->from('situacao_solicitacao');
        $this->db->order_by('descricao','asc');
       
        
        $query = $this->db->get();
        
        $result = $query->result();

        return $result;        
    }

    public function getTramitacoes($id_solicitacao) {
        $this->db->from('solicitacao_tramitacao as st');
        $this->db->join('situacao_solicitacao as ss', 'st.id_situacao = ss.id');
        $this->db->join('situacao_solicitacao as origem', 'st.id_situacao_origem = origem.id', 'left');
        $this->db->join('usuarios as u', 'st.id_usuario = u.idUsuarios', 'left');
        $this->db->join('usuarios as resp', 'st.id_usuario_responsavel = resp.idUsuarios', 'left');
        $this->db->where('id_solicitacao',$id_solicitacao);
        $this->db->select('ss.descricao, origem.descricao as descricao_origem, u.nome as nome_usuario, resp.nome as nome_usuario_responsavel, st.*');
        $this->db->order_by('st.data','asc');
        $query = $this->db->get();
        $result = $query->result();
        return $result;        
    }    

    public function countTransicoesWorkflow() {
        if (!$this->db->table_exists('solicitacao_workflow_transicao')) {
            return 0;
        }

        $this->db->where('ativo', 1);
        return $this->db->count_all_results('solicitacao_workflow_transicao');
    }

    public function getTransicaoWorkflow($idSituacaoOrigem, $idSituacaoDestino, $idPermissao = null) {
        if (!$idSituacaoDestino || !$this->db->table_exists('solicitacao_workflow_transicao')) {
            return null;
        }

        if ($this->countTransicoesWorkflow() == 0) {
            return null;
        }

        $idSituacaoOrigem = (int) $idSituacaoOrigem;
        $idSituacaoDestino = (int) $idSituacaoDestino;
        $idPermissao = (int) $idPermissao;

        $this->db->from('solicitacao_workflow_transicao');
        $this->db->where('id_situacao_destino', $idSituacaoDestino);
        $this->db->where('ativo', 1);
        $this->db->where('(id_situacao_origem = '.$idSituacaoOrigem.' OR id_situacao_origem IS NULL)', null, false);

        if ($idPermissao > 0) {
            $this->db->where('(id_permissao = '.$idPermissao.' OR id_permissao IS NULL)', null, false);
            $this->db->order_by('id_permissao', 'desc');
        } else {
            $this->db->where('id_permissao IS NULL', null, false);
        }

        $this->db->limit(1);
        $query = $this->db->get();
        $result = $query->row();

        return $result ? $result : false;
    }

    public function calcularPrazoSla($dataBase, $slaHoras) {
        if (!$slaHoras || (int) $slaHoras <= 0) {
            return array(
                'dt_prazo_sla' => null,
                'h_prazo_sla' => null
            );
        }

        $prazo = new DateTime($dataBase);
        $prazo->modify('+'.(int) $slaHoras.' hours');

        return array(
            'dt_prazo_sla' => $prazo->format('Y-m-d'),
            'h_prazo_sla' => $prazo->format('H:i:s')
        );
    }
    

    public function inserirTramitacao($data,$returnId = false) {
        $this->db->insert('solicitacao_tramitacao', $data);         
        if ($this->db->affected_rows() == '1')
        {
            if($returnId == true){
                return $this->db->insert_id('solicitacao_tramitacao');
            }
            return TRUE;
        }
        
        return FALSE;         

    }
}
