<?php
class Login extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->mlogin->RouteURLLogout();
    }

    public function index(){        
        $this->load->view('login');
    }
    
    public function Check(){
        $this->mlogin->CheckLogin();
    }
}
