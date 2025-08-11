<?php
class profil extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->mlogin->RouteURLLogin();
    }

    public function index() {
        if ($this->mlogin->RouteURLBeranda()) {
            $data = $this->mprofil->GetDataDetailDosen();
            $this->mmaster->LoadPage('profil', $data);
        } else {
            $this->load->view('no_access');
        }
    }

    public function save() {
        $this->mprofil->Create();
    }
}
