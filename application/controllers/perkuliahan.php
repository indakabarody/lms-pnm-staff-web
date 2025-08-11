<?php
class perkuliahan extends CI_Controller {
    public $ACT = "";
    public function __construct() {
        parent::__construct();
        $this->mlogin->RouteURL();
        $this->ACT = $this->uri->segment(3);
    }

    public function index () {
        redirect("../beranda");
    }

    public function mahasiswa() {
        $data["query"] = $this->mmahasiswa->GetDataMahasiswa();
        $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2), $data);
    }

    public function silabus() {
        $data = $this->msilabus->GetDataDetailKurikulum();
        $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2), $data);
    }

    public function rps() {
        if ($this->ACT == 'upload') {
            $this->mrps->UploadRPS();
        } else {
            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2), $data);
        }
    }

    public function jurnal() {
        if ($this->ACT == 'save') {
            $this->mjurnal->Create();
        } else if ($this->ACT == 'delete') {
            $this->mjurnal->Delete();
        } else if ($this->ACT == 'materi') {
            $data = $this->mjurnal->GetDataDetailJurnalID($this->input->get('id'));

            session_start();
            $_SESSION["sessionDir"] = "../../../assets/files/".$data['idPengajaran']."/".$data['dir']."/";
            
            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2).'/'.$this->uri->segment(3), $data);
        } else {
            $data["query"] = $this->mjurnal->GetDataJurnal();
            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2), $data);
        }
    }

    public function tugas() {
        if ($this->ACT == 'save') {
            $this->mtugas->Create();
        } else if ($this->ACT == 'delete') {
            $this->mtugas->Delete();
        } else if ($this->ACT == 'submisi') {
            $data = $this->mtugas->GetDataDetailTugas($this->input->get('id'));
            $data["query"] = $this->mmahasiswa->GetDataMahasiswa();

            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2).'/'.$this->uri->segment(3), $data);
        } else if ($this->ACT == 'input') {
            $data = $this->mtugas->GetDataDetailTugas($this->input->get('id'));

            session_start();
            $this->mfile->CreateDirectory("./assets/web/".$this->session->userdata('sessionIDPengajaran'));
            $_SESSION["sessionDir"] = $this->session->userdata('sessionIDPengajaran')."/";

            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2).'/'.$this->uri->segment(3), $data);
        } else {
            $data["query"] = $this->mtugas->GetDataTugas();
            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2), $data);
        }
    }
}
