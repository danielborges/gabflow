<?php
class PessoaFisica_model extends CI_Model {

    /**
     * author: Daniel Borges 
     * email: dprata@gmail.com
     */
    function __construct() {
        parent::__construct();
    }
    
    function get($table, $fields, $where='', $perpage=0, $start=0, $one=false, $array='array') {
        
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
        $this->db->where('id',$id);
        $this->db->limit(1);
        return $this->db->get('pessoa_fisica')->row();
    }
    
    function add($table, $data, $returnId = false) {
        $this->db->insert($table, $data);   
        if ($this->db->affected_rows() == '1') {
            if($returnId == true){
                return $this->db->insert_id($table);
            }            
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
    
    public function getSolicitacaoByPessoaFisica($id) {
        $this->db->where('id_fisica',$id);
        $this->db->order_by('id','desc');
        $this->db->limit(10);
        return $this->db->get('solicitacao')->result();
    }

    public function getGrupos ($id) {
        $this->db->select('g.*, pg.id');
        $this->db->from('grupo as g');
        $this->db->join('pessoa_fisica_grupo as pg', 'pg.id_grupo = g.id');

        $this->db->where('id_pessoa_fisica',$id);
        $this->db->order_by('pg.id','desc');
        $this->db->limit(10);
        return $this->db->get()->result();
        //return $this->db->get('pessoa_fisica_grupo')->result();        
    }

    public function getCargos ($id) {
        $this->db->select('c.descricao as descricao_cargo, pc.id as id, pj.nome as nome_empresa');
        $this->db->from('pessoa_fisica_cargo as pc');
        $this->db->join('cargo as c', 'c.id = pc.id_cargo');
        $this->db->join('pessoa_juridica as pj', 'pj.id = pc.id_pessoa_juridica');

        $this->db->where('id_pessoa_fisica', $id);
        $this->db->order_by('pc.id','desc');
        $this->db->limit(10);

        return $this->db->get()->result();  
    }

    public function getPartidos ($id) {
        $this->db->select('p.*, pp.id');
        $this->db->from('partido as p');
        $this->db->join('pessoa_fisica_partido as pp', 'pp.id_partido = p.id');

        $this->db->where('id_pessoa_fisica',$id);
        $this->db->order_by('pp.id','desc');
        $this->db->limit(10);

        return $this->db->get()->result();
    }

    public function autoCompletePessoaFisica($q) {

        $this->db->select('*');
        $this->db->limit(5);
        $this->db->like('nome', $q);
        $query = $this->db->get('pessoa_fisica');
        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $row) {
                $row_set[] = array('label'=>$row['tratamento'].' '.$row['nome'].' | Celular: '.$row['tel_celular'],'id'=>$row['id']);
            }
            echo json_encode($row_set);
        }
    }

    public function autoCompleteGrupo($q, $id_pessoa_fisica) {
        /*
        $this->db->select('*');
        $this->db->limit(5);
        $this->db->like('descricao', $q);
        if ($id_pessoa_fisica <> '')

        $query = $this->db->get('grupo');
        */
        $sql = "SELECT  g.id, g.descricao from  grupo g where  g.id not in (select pg.id_grupo from pessoa_fisica_grupo pg where pg.id_pessoa_fisica = ?)";
        $query =  $this->db->query($sql, array($id_pessoa_fisica));
        
        if($query->num_rows() > 0){
            foreach ($query->result_array() as $row){
                $row_set[] = array('label'=>$row['descricao'] ,'id'=>$row['id']);
            }
            echo json_encode($row_set);
        }
    } 


    public function getProfissao() {

        $this->db->from('profissao');
        $this->db->order_by('descricao','asc');       
        
        $query = $this->db->get();        
        $result = $query->result();

        return $result;
    }

}