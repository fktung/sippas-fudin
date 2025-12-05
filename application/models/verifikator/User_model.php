<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function tampil_data(){
        return $this->db->query('SELECT *
                FROM userlogin 
				ORDER BY username DESC');
    }

    function get_data_user($username,$password){
        $sql = "SELECT u.username, u.level_id levelid, u.email, 
                       u.hp,
                       'TRUE' status, 'Login Successfull' message
                FROM userlogin u
                WHERE u.level_id = '11' AND
                      u.username    = '".$username."' AND 
                      u.passwd = md5('".$password."') 
                ";
        return $this->db->query($sql);
    }

}
?>