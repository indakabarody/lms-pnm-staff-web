<?php
class autograder extends CI_Controller {
    public $ACT = "";
    public function __construct() {
        parent::__construct();
        $this->mlogin->RouteURL();
        $this->ACT = $this->uri->segment(3);
    }

    public function index () {
        redirect("../beranda");
    }

    public function ujian_online() {
        if ($this->ACT == 'save') {
            $this->mujian_online->Create();
        } else if ($this->ACT == 'delete') {
            $idu = $this->input->get('idu');
            if (!empty($idu)) {
                $this->mujian_online->DeleteSoal();
            } else {
                $this->mujian_online->Delete();
            }
        } else if ($this->ACT == 'save_soal') {
            $this->mujian_online->CreateSoal();
        } else if ($this->ACT == 'download') {
            $this->mujian_online->Download();
        } else if ($this->ACT == 'soal') {
            $data = $this->mujian_online->GetDataDetailUjian($this->input->get('id'));
            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2).'/'.$this->uri->segment(3), $data);
        } else if ($this->ACT == 'nilai') {
            $data = $this->mujian_online->GetDataDetailUjian($this->input->get('id'));
            $data["query"] = $this->mmahasiswa->GetDataMahasiswa();
            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2).'/'.$this->uri->segment(3), $data);
        } else {
            $data["query"] = $this->mujian_online->GetDataUjian();
            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2), $data);
        }
    }
}
