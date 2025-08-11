<?php
class mtugas extends mmaster {
    public $MENU = "tugas";
    public $TABLE = "Tr_Tugas";
    public $ID = "idTrTugas";
    public $DIR = "./assets/submisi/";

    public function GetDataTugas($idPengajaran) {
        if (empty($idPengajaran)) $idPengajaran = $this->session->userdata('sessionIDPengajaran');
        return $this->GetData(array('*'), $this->TABLE, null, array('idPengajaran' => $idPengajaran));
    }

    public function Create() {
        $input = array('judul', 'deskripsi', 'isSubmisi', 'isNilai');
        $this->CheckInput($input);
        $this->CheckInput(array('daterange'));

        $this->mfile->CreateDirectory($this->DIR.$this->session->userdata('sessionIDPengajaran'));
        foreach ($input as $key => $val) $data[$val] = $this->input->post($val, true);
        $waktu = explode(' - ', $this->input->post('daterange'));
        $data['mulai'] = $this->mtanggal->ChangeDateTimeSQL($waktu[0]);
        $data['selesai'] = $this->mtanggal->ChangeDateTimeSQL($waktu[1]);
        $data['idPengajaran'] = $this->session->userdata('sessionIDPengajaran');
        $data['idKurikulum'] = $this->session->userdata('sessionIDKurikulum');

        $id = $this->input->post('id');
        if (empty($id)) {
            $data['dir'] = $this->mfile->GetDirName();
            $this->mfile->CreateDirectory($this->DIR.$this->session->userdata('sessionIDPengajaran').'/'.$data['dir']);
        }

        $this->CreateData(null, $this->MENU, $this->ID, $id, $this->TABLE, $data);
    }
    
    public function Delete() {
        $this->mfile->RemoveDirectory($this->DIR.$this->session->userdata('sessionIDPengajaran').'/'.$this->input->get('dir'));
        $this->DeleteData(null, $this->MENU, $this->ID, $this->input->get('id'), $this->TABLE);
    }

    public function GetDataDetailTugas($idTrTugas) {
        return $this->GetDataDetail(array('idTrTugas', 'judul', 'deskripsi', 'mulai', 'selesai', 'isSubmisi', 'isNilai', 'dir'), array('idTrTugas', 'judul', 'deskripsi', 'CONVERT(VARCHAR(19), mulai, 20) AS mulai', 'CONVERT(VARCHAR(19), selesai, 20) AS selesai', 'isSubmisi', 'isNilai', 'dir'), $this->TABLE, null, array('idTrTugas' => $idTrTugas, 'idPengajaran' => $this->session->userdata('sessionIDPengajaran')));
    }

    public function CheckValidMinggu($minggu) {
        if ($this->IsExist(array('*'), $this->TABLE, null, array('minggu' => $minggu, 'idPengajaran' => $this->session->userdata('sessionIDPengajaran')))) redirect('../beranda');
    }
}