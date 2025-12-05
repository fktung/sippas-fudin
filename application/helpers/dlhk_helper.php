<?php

function is_logged_in(){
	$ci = get_instance();
	if(!$ci->session->userdata('username')){
		$ci->session->set_flashdata(
				'message',
				'<div class="alert alert-danger alert-dismissible" role="alert">
				<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            Silahkan Login!!
            </div>'
			);
		redirect('auth');
	}else{
		$role_id = $ci->session->userdata('level');
		//if($ci->uri->segment(2) != ''){
		//    $menu = $ci->uri->segment(1).'/'.$ci->uri->segment(2);
		//}else{
		    $menu = $ci->uri->segment(1);
		//}
		
		
		$querymenu = $ci->db->get_where('menu_sub',['url' => $menu])->row_array();
		$sub_id = $querymenu['sub_id'];
		
		$user_access = $ci->db->get_where('menu_access',[
		'level_id' => $role_id,
		'sub_id'   => $sub_id
		]);
		
		if($user_access->num_rows() < 1){
			redirect('auth/blocked');
		}
	}
}