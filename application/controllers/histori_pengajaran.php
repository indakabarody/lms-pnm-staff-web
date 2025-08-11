<?php
class histori_pengajaran extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->mlogin->RouteURLLogin();
    }

    public function index() {
        if ($this->mlogin->RouteURLBeranda()) {
            $data = $this->mpegawai->GetDataDetailPegawai();
            $data['periode'] = $this->mhistori_pengajaran->GetDataPeriode();
            
            $this->mmaster->LoadPage($this->uri->segment(1), $data);
        } else {
            $this->load->view('no_access');
        }
    }

    public function detail() {
        if ($this->mlogin->RouteURLBeranda()) {
            $this->mhistori_pengajaran->CheckValidIDPengajaran($this->input->get('id'));
            $data = $this->mhistori_pengajaran->GetDataDetailPengajaran($this->input->get('id'));

            $this->mmaster->LoadPage($this->uri->segment(1).'/'.$this->uri->segment(2), $data);
        } else {
            $this->load->view('no_access');
        }
    }

    public function cetak() {
        if ($this->mlogin->RouteURLBeranda()) {            
            $data = $this->mpenilaian->GetDataCetakHistori();
            $data["query"] = $this->mpenilaian->GetDataNilaiHistori($data);
            $this->mlaporan->Cetak('report\penilaian\nilai_mata_kuliah_histori', $data, 'Nilai Mata Kuliah');
        }
    }
}
