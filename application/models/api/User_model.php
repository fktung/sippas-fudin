<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function get_data_user($username, $password) {
        $sql = "SELECT w.id as idpemilik, w.idva, w.namapemilik, u.username, u.nama, u.level_id levelid, l.level_name levelname, u.email, 
                       u.hp, 'TRUE' status, 'Login Successfull' message
                FROM userlogin u 
                JOIN wajibretribusi w ON u.idpemilik = w.idva
                LEFT JOIN level l ON u.level_id = l.level_id
                WHERE u.level_id = '7' AND
                      u.username = ? AND 
                      u.passwd = md5(?) 
                ";
        $sql.= " UNION ALL ";
        $sql.= "SELECT '' as idpemilik, '' as idva, '' as namapemilik, u.username, u.nama, u.level_id levelid, l.level_name levelname, u.email, 
                   u.hp, 'TRUE' status, 'Login Successfull' message
                FROM userlogin u 
                LEFT JOIN level l ON u.level_id = l.level_id
                WHERE u.level_id in ('13', '11', '4') AND
                      u.username = ? AND 
                      u.passwd = md5(?) 
                ";
            
        $results = $this->db->query($sql, [$username, $password, $username, $password])->result();
        
        return $results;
    }
    
    function changepass_data_user($username, $new_password)
    {
        $data = [
            'passwd' => md5($new_password)
        ];
        
        $this->db->where('username', $username);
        return $this->db->update('userlogin', $data);
    }
}
?>