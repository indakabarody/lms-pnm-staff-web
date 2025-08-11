<?php
class log extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->mlogin->RouteURL();
    }

    public function index (){
        redirect("../beranda");
    }

    public function aktivitas_terbaru() {
        $data["query"] = $this->mlog->GetDataLogLimit(100);

        $this->mlogin->LoadPage($this->uri->segment(1).'/aktivitas_terbaru', $data);
    }

    public function log_aktivitas() {
        $data["query"] = $this->mlog->GetDataLogActivity();
        $data["user"] = $this->mlog->GetDistinctDataUser();

        $this->mlogin->LoadPage($this->uri->segment(1).'/log_aktivitas', $data);
    }
}
