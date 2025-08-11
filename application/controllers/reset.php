<?php
class reset extends CI_Controller{
    public function __construct() {
        parent::__construct();
        $this->mlogin->RouteURLLogout();
    }

    public function index() {        
        $this->load->view('reset');
    }
    
    public function Check() {
        $this->mreset->Reset();
    }
    
    public function Rst() {
        $data = $this->mreset->IsReset();
        if (!empty($data['reff'])) $this->load->view('rst', $data);
        else redirect('../login');
    }
    
    public function Save() {
        $this->mreset->Save();
    }
}
