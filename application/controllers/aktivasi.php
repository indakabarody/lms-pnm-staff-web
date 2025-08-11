<?php
class aktivasi extends CI_Controller{
    public function __construct() {
        parent::__construct();
        $this->mlogin->RouteURLLogout();
    }

    public function index() {        
        $this->load->view('aktivasi');
    }
    
    public function Check() {
        $this->maktivasi->Aktivate();
    }
}
