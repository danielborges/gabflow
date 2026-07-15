<?php
class PessoaJuridica_model extends CI_Model {

    /**
     * author: Daniel Borges 
     * email: dprata@gmail.com
     */
    function __construct() {
        parent::__construct();
    }
    
    function get($table, $fields, $where='', $perpage=0, $start=0, $one=false, $array='array', $table_join ='') {
        
        $this->db->select($fields);
        $this->db->from($table);
        $this->db->order_by('id','desc');
        $this->db->limit($perpage,$start);
        if($where){
            $this->db->where($where);
        }
        
        $query = $this->db->get();
        
        $result =  !$one  ? $query->result() : $query->row();
        return $result;
    }

    function getById($id) {
        $this->db->select('pj.*, tj.descricao');
        $this->db->from('pessoa_juridica AS pj');
        $this->db->join('tipo_juridica as tj', 'pj.id_tipo_juridica = tj.id');

        $this->db->where('pj.id',$id);
        $this->db->limit(1);
        return $this->db->get()->row();
    }
    
    function add($table, $data) {
        $this->db->insert($table, $data);   
        if ($this->db->affected_rows() == '1') {
			return TRUE;
		}		
		return FALSE;       
    }
    
    function edit($table,$data,$fieldID,$ID) {
        $this->db->where($fieldID,$ID);
        $this->db->update($table, $data);

        if ($this->db->affected_rows() >= 0) {
			return TRUE;
		}		
		return FALSE;       
    }
    
    function delete($table,$fieldID,$ID) {
        $this->db->where($fieldID,$ID);
        $this->db->delete($table);
        if ($this->db->affected_rows() == '1') {
			return TRUE;
		}
		
		return FALSE;        
    }

    function count($table) {
        return $this->db->count_all($table);
    }
    
    public function getSolicitacaoByPessoaJuridica($id) {
        $this->db->where('id_pessoa_juridica',$id);
        $this->db->order_by('id','desc');
        $this->db->limit(10);
        return $this->db->get('solicitacao')->result();
    }

    public function getTipoJuridica() {
        //$this->db->select($fields);
        $this->db->from('tipo_juridica');
        $this->db->order_by('descricao','asc');       
        
        $query = $this->db->get();        
        $result = $query->result();

        return $result;
    }


    public function autoCompletePessoaJuridica($q) {

        $this->db->select('*');
        $this->db->limit(5);
        $this->db->like('nome', $q);
        $query = $this->db->get('pessoa_juridica');
        
        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $row){
                $row_set[] = array('label'=>$row['nome'].' | Telefone: '.$row['tel_primeiro'],'id'=>$row['id']);
            }
            echo json_encode($row_set);
        }
    }
}