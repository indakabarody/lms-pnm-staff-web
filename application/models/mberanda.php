<?php
class mberanda extends mmaster {    
    public function GetDataMataKuliah() {
        $dat = $this->mpegawai->GetDataDetailPegawai();
        $idPeriode = $this->mperiode->GetActivePeriode();
        return $this->GetData(array('Ms_Pengajaran.idPengajaran', 'Ms_Pengajaran.idKelas', 'Ms_Prodi.namaProdi', 'Ms_Kurikulum.idKurikulum', 'Ms_Kurikulum.namaMK'), 'Ms_Pengajaran', array('Ms_Prodi' => 'Ms_Prodi.idProdi=Ms_Pengajaran.idProdi', 'Tr_Pengajaran_Has_Dosen' => 'Tr_Pengajaran_Has_Dosen.idPengajaran=Ms_Pengajaran.idPengajaran', 'Ms_Kurikulum' => 'Ms_Kurikulum.idKurikulum=Ms_Pengajaran.idKurikulum'), array('Tr_Pengajaran_Has_Dosen.idPegawai' => $dat['idPegawai'], 'Ms_Pengajaran.idPeriode' => $idPeriode));
    }

    public function SetActive() {
        $dat = $this->mpegawai->GetDataDetailPegawai();
        $idPeriode = $this->mperiode->GetActivePeriode();
        $data = $this->GetDataDetail(array('idPengajaran', 'idKelas', 'namaProdi', 'idKurikulum', 'namaMK', 'idPeriode', 'sksTeori', 'sksPraktek'), array('Ms_Pengajaran.idPengajaran', 'Ms_Pengajaran.idKelas', 'Ms_Prodi.namaProdi', 'Ms_Kurikulum.idKurikulum', 'Ms_Kurikulum.namaMK', 'Ms_Pengajaran.idPeriode', 'Ms_Kurikulum.sksTeori', 'Ms_Kurikulum.sksPraktek'), 'Ms_Pengajaran', array('Ms_Prodi' => 'Ms_Prodi.idProdi=Ms_Pengajaran.idProdi', 'Tr_Pengajaran_Has_Dosen' => 'Tr_Pengajaran_Has_Dosen.idPengajaran=Ms_Pengajaran.idPengajaran', 'Ms_Kurikulum' => 'Ms_Kurikulum.idKurikulum=Ms_Pengajaran.idKurikulum'), array('Tr_Pengajaran_Has_Dosen.idPegawai' => $dat['idPegawai'], 'Ms_Pengajaran.idPeriode' => $idPeriode, 'Ms_Pengajaran.idPengajaran' => $this->input->get('id')));
        $this->mmessage->SetFailMessage("ID Pengajaran tidak valid.");
        if (!empty($data['idPengajaran'])) {
            $jenisMK = $data['sksTeori'] > $data['sksPraktek'] ? "Teori" : "Praktek";
            
            $this->session->set_userdata('sessionIDPengajaran', $data['idPengajaran']);
            $this->session->set_userdata('sessionIDKelas', $data['idKelas']);
            $this->session->set_userdata('sessionNamaProdi', $data['namaProdi']);
            $this->session->set_userdata('sessionIDKurikulum', $data['idKurikulum']);
            $this->session->set_userdata('sessionNamaMK', $data['namaMK']);
            $this->session->set_userdata('sessionIDPeriode', $data['idPeriode']);
            $this->session->set_userdata('sessionJenisMK', $jenisMK);
            $temp = "<div class='row'>
                <div class='col-sm-12'>
                    <ol class='breadcrumb'>
                        <li><a href='#'>".$data['idKurikulum']." - ".$data['namaMK']."</a></li>
                        <li><a href='#'>".$data['namaProdi']." ".substr($data['idKelas'], -2)."</a></li>
                    </ol>
                </div>
            </div>";
            $this->session->set_userdata('sessionBreadcrumb', $temp);

            $this->mmessage->SetSuccessMessage("Mata kuliah <b>".$data['namaMK']."</b> ".$data['namaProdi']." <b>".substr($data['idKelas'], -2)."</b> berhasil dipilih.");
            //$this->mpersentase_penilaian->Initiate();
            $this->mpenilaian->Initiate();
        }

        redirect('../beranda');
    }

    public function CheckValidSession() {
        $idPengajaran = $this->session->userdata('sessionIDPengajaran');
        $idKelas = $this->session->userdata('sessionIDKelas');
        $namaProdi = $this->session->userdata('sessionNamaProdi');
        $idKurikulum = $this->session->userdata('sessionIDKurikulum');
        $namaMK = $this->session->userdata('sessionNamaMK');

        $dat = $this->mpegawai->GetDataDetailPegawai();
        $idPeriode = $this->mperiode->GetActivePeriode();
        $isExist = $this->IsExist(array('Ms_Pengajaran.idPengajaran'), 'Ms_Pengajaran', array('Ms_Prodi' => 'Ms_Prodi.idProdi=Ms_Pengajaran.idProdi', 'Tr_Pengajaran_Has_Dosen' => 'Tr_Pengajaran_Has_Dosen.idPengajaran=Ms_Pengajaran.idPengajaran', 'Ms_Kurikulum' => 'Ms_Kurikulum.idKurikulum=Ms_Pengajaran.idKurikulum'), array('Tr_Pengajaran_Has_Dosen.idPegawai' => $dat['idPegawai'], 'Ms_Pengajaran.idPeriode' => $idPeriode, 'Ms_Pengajaran.idPengajaran' => $idPengajaran, 'Ms_Pengajaran.idKelas' => $idKelas, 'Ms_Kurikulum.idKurikulum' => $idKurikulum));

        if (!$isExist) {
            $this->mmessage->SetFailMessage("Belum ada mata kuliah yang dipilih.");
            redirect('../beranda');
        }
    }  

    public function GetStatistikMahasiswa($idKelas, $jk = null) {
        if (!empty($jk)) return $this->GetData(array('Ms_Mahasiswa.npm', 'Ms_Mahasiswa.jenisKelamin'), 'Ms_Mahasiswa', array('Tr_Kelas' => 'Ms_Mahasiswa.npm=Tr_Kelas.npm'), array('Ms_Mahasiswa.jenisKelamin' => $jk, 'Tr_Kelas.idKelas' => $idKelas));
        else return $this->GetData(array('Ms_Mahasiswa.npm', 'Ms_Mahasiswa.jenisKelamin'), 'Ms_Mahasiswa', array('Tr_Kelas' => 'Ms_Mahasiswa.npm=Tr_Kelas.npm'), array('Tr_Kelas.idKelas' => $idKelas));
    }

    public function GetStatistikNilai($idKelas, $idKurikulum) {
        return $this->db->query("SELECT npm FROM Tr_Kelas WHERE idKelas='".$idKelas."' AND npm NOT IN (SELECT npm FROM Ms_Nilai WHERE idKurikulum='".$idKurikulum."' AND nilaiHuruf IS NOT NULL)");
    }

    public function GetStatistikNilaiUpload($idKelas, $idKurikulum) {
        return $this->db->query("SELECT npm FROM Ms_Nilai WHERE idKurikulum='".$idKurikulum."' AND nilaiHuruf IS NOT NULL AND npm IN (SELECT npm FROM Tr_Kelas WHERE idKelas='".$idKelas."')");
    }
}