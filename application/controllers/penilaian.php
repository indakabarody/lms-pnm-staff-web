<?php
class penilaian extends CI_Controller {
    public $ACT = "";
    public function __construct() {
        parent::__construct();
        $this->mlogin->RouteURL();
        $this->ACT = $this->uri->segment(3);
    }

    public function index () {
        redirect("../beranda");
    }

    public function daftar_presensi() {
        if ($this->ACT == 'download') {
            $this->mdaftar_presensi->Download();
        } else {
            $data["query"] = $this->mmahasiswa->GetDataMahasiswa();
            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2), $data);
        }
    }

    public function nilai_mata_kuliah() {
        if ($this->ACT == 'save') {
            $this->mpenilaian->Create();
        } else if ($this->ACT == 'download') {
            $this->mpenilaian->Download();
        } else if ($this->ACT == 'upload') {
            $this->mpenilaian->Upload();
        } else if ($this->ACT == 'export_nas') {
            $this->mpenilaian->ExportNAS();
        } else if ($this->ACT == 'export_nts') {
            $this->mpenilaian->ExportNTS();
        } else if ($this->ACT == 'print') {
            $data["query"] = $this->mpenilaian->GetDataNilai();
            $this->mlaporan->Cetak('report\penilaian\nilai_mata_kuliah', $data, 'Nilai Mata Kuliah');
        } else {
            $data["query"] = $this->mpenilaian->GetDataNilai();
            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2), $data);
        }
    }

    public function nilai_lama() {
        if ($this->ACT == 'download') {
            $this->mpenilaian->DownloadNilaiLama();
        } else {
            $data['par'] = $this->input->post('par');
            $data["query"] = $this->mpenilaian->GetDataNilaiLama($data['par']);
            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2), $data);
        }
    }
}
