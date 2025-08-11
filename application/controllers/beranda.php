<?php
class beranda extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->mlogin->RouteURLLogin();
    }

    public function index() {
        if ($this->mlogin->RouteURLBeranda()) {
            $data['query'] = $this->mberanda->GetDataMataKuliah();
            $this->mmaster->LoadPage('beranda', $data);
        } else {
            $this->load->view('no_access');
        }
    }

    public function set_active() {
        $this->mberanda->SetActive();
    }
}
