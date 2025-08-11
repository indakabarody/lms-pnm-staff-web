<?php
class mhistori_pengajaran extends mmaster {
    public $MENU = "pengajaran";
    public $TABLE = "Ms_Pengajaran";
    public $ID = "idPengajaran";

    public function GetDataPeriode() {
        return $this->db->query("SELECT TOP 5 * FROM Ms_Periode ORDER BY  mulai DESC");
    }

    public function GetDataPengajaran($idPegawai, $idPeriode) {
        return $this->GetData(array('Ms_Kurikulum.idKurikulum', 'Ms_Kurikulum.namaMK', 'Ms_Pengajaran.idPengajaran', 'Ms_Pengajaran.idKelas', 'Ms_Prodi.namaProdi'), 'Ms_Kurikulum', array('Ms_Pengajaran' => 'Ms_Pengajaran.idKurikulum=Ms_Kurikulum.idKurikulum', 'Tr_Pengajaran_Has_Dosen' => 'Tr_Pengajaran_Has_Dosen.idPengajaran=Ms_Pengajaran.idPengajaran', 'Ms_Kelas' => 'Ms_Kelas.idKelas=Ms_Pengajaran.idKelas', 'Ms_Prodi' => 'Ms_Kelas.idProdi=Ms_Prodi.idProdi'), array('Tr_Pengajaran_Has_Dosen.idPegawai' => $idPegawai, 'Ms_Pengajaran.idPeriode' => $idPeriode));
    }

    public function CheckValidIDPengajaran($idPengajaran) {
        $dat = $this->mpegawai->GetDataDetailPegawai();
        $isExist = $this->IsExist(array('idPengajaran'), 'Tr_Pengajaran_Has_Dosen', null, array('idPegawai' => $dat['idPegawai'], 'idPengajaran' => $idPengajaran));

        if (!$isExist) {
            $this->mmessage->SetFailMessage("Data pengajaran tidak valid.");
            redirect('../histori_pengajaran');
        }
    }

    public function GetDataDetailPengajaran($idPengajaran) {
        return $this->GetDataDetail(array('idKelas', 'namaProdi', 'idPengajaran', 'idKurikulum', 'namaMK'), array('Ms_Pengajaran.idKelas', 'Ms_Prodi.namaProdi', 'Ms_Pengajaran.idPengajaran', 'Ms_Kurikulum.idKurikulum', 'Ms_Kurikulum.namaMK'), $this->TABLE, array('Ms_Kurikulum' => 'Ms_Pengajaran.idKurikulum=Ms_Kurikulum.idKurikulum', 'Ms_Kelas' => 'Ms_Kelas.idKelas=Ms_Pengajaran.idKelas', 'Ms_Prodi' => 'Ms_Kelas.idProdi=Ms_Prodi.idProdi'), array('Ms_Pengajaran.idPengajaran' => $idPengajaran));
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