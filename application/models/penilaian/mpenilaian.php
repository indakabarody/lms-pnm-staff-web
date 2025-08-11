<?php
class mpenilaian extends mmaster {
    public $MENU = "penilaian";
    public $TABLE = "Tr_Nilai";
    public $ID = "idTrNilai";
    public $DIR = "./assets/file/temp/";
    public $KONTRAK = array('presensi' => 'Presensi', 'partisipasi' => 'Partisipasi', 'tugas' => 'Tugas', 'quis' => 'Quis', 'keaktifan' => 'Keaktifan', 'laporan' => 'Laporan', 'seminar' => 'Seminar', 'nilaiIndustri' => 'Nilai Industri', 'presentasi' => 'Presentasi', 'unjukKerja' => 'Unjuk Kerja', 'tugasAkhir' => 'Tugas Akhir', 'hasilPraktek' => 'Hasil Praktek', 'kualitasPrestasiKerja' => 'Kualitas/Prestasi Kerja', 'kedisiplinanKetaatan' => 'Kedisiplinan/Ketaatan', 'tanggungJawab' => 'Tanggung Jawab', 'kejujuran' => 'Kejujuran', 'kreatifInisiatif' => 'Kreatif/Inisiatif', 'kerapianKesopanan' => 'Kerapian/Kesopanan', 'uts' => 'UTS', 'uas' => 'UAS', 'nrt1' => 'NRT1', 'nrt2' => 'NRT2');

    public function GetDataNilai() {
      return $this->db->query("SELECT Ms_Mahasiswa.namaMahasiswa, Tr_Nilai.* 
        FROM Ms_Mahasiswa, Tr_Nilai 
        WHERE Ms_Mahasiswa.npm=Tr_Nilai.npm AND 
        Tr_Nilai.idPengajaran='".$this->session->userdata('sessionIDPengajaran')."' AND 
        Tr_Nilai.idKurikulum='".$this->session->userdata('sessionIDKurikulum')."' AND 
        Ms_Mahasiswa.status='Aktif' 
        ORDER BY Ms_Mahasiswa.namaMahasiswa, Tr_Nilai.idTrNilai ASC");

      return $this->GetData(array('Ms_Mahasiswa.namaMahasiswa', 'Tr_Nilai.*'), $this->TABLE, array('Ms_Mahasiswa' => 'Ms_Mahasiswa.npm=Tr_Nilai.npm'), array('idPengajaran' => $this->session->userdata('sessionIDPengajaran'), 'idKurikulum' => $this->session->userdata('sessionIDKurikulum')), array('Ms_Mahasiswa.namaMahasiswa' => 'ASC'));
    }

    public function GetDataCetakHistori() {
        $dat = $this->mpegawai->GetDataDetailPegawai();
        return $this->GetDataDetail(array('idPengajaran', 'idKelas', 'namaProdi', 'idKurikulum', 'namaMK', 'idPeriode', 'sksTeori', 'sksPraktek'), array('Ms_Pengajaran.idPengajaran', 'Ms_Pengajaran.idKelas', 'Ms_Prodi.namaProdi', 'Ms_Kurikulum.idKurikulum', 'Ms_Kurikulum.namaMK', 'Ms_Pengajaran.idPeriode', 'Ms_Kurikulum.sksTeori', 'Ms_Kurikulum.sksPraktek'), 'Ms_Pengajaran', array('Ms_Prodi' => 'Ms_Prodi.idProdi=Ms_Pengajaran.idProdi', 'Tr_Pengajaran_Has_Dosen' => 'Tr_Pengajaran_Has_Dosen.idPengajaran=Ms_Pengajaran.idPengajaran', 'Ms_Kurikulum' => 'Ms_Kurikulum.idKurikulum=Ms_Pengajaran.idKurikulum'), array('Tr_Pengajaran_Has_Dosen.idPegawai' => $dat['idPegawai'], 'Ms_Pengajaran.idPengajaran' => $this->input->get('id')));
    }

    public function GetDataNilaiHistori($data) {
        if (empty($data['idPengajaran'])) {
            redirect('../beranda');
        }

        return $this->db->query("SELECT Ms_Mahasiswa.namaMahasiswa, Tr_Nilai.* 
            FROM Ms_Mahasiswa, Tr_Nilai 
            WHERE Ms_Mahasiswa.npm=Tr_Nilai.npm AND 
            Tr_Nilai.idPengajaran='".$data['idPengajaran']."' AND 
            Tr_Nilai.idKurikulum='".$data['idKurikulum']."' 
            ORDER BY Ms_Mahasiswa.npm, Tr_Nilai.idTrNilai ASC");
    }
    
    public function DeleteTrNilai($idTrNilai) {
        $this->Delete($this->MENU, $this->ID, $idTrNilai, $this->TABLE);
    }

    public function Initiate() {
        $query = $this->mmahasiswa->GetDataMahasiswa();

        foreach ($query->result() as $row) {
            if (!$this->IsExist(array('*'), $this->TABLE, null, array('npm' => $row->npm, 'idKurikulum' => $this->session->userdata('sessionIDKurikulum')))) {
                $data = array(
                    'npm'   =>  $row->npm,
                    'idPengajaran'  =>  $this->session->userdata('sessionIDPengajaran'),
                    'idKurikulum'  =>  $this->session->userdata('sessionIDKurikulum')
                );
                $this->Insert($this->MENU, $this->ID, $this->TABLE, $data);
            }
        }
    }

    public function Create() {
        $this->CheckInput(array('submit'));
        $submit = $this->input->post('submit', true);
        $this->mmessage->SetFailMessage("Mode proses nilai tidak valid.");

        $query = $this->GetDataNilai();
        if (!empty($this->KONTRAK[$submit])) {
            foreach ($query->result() as $row) {
                $data[$submit] = $this->input->post($submit.$row->npm);

                $this->Update($this->MENU, $this->ID, $row->idTrNilai, $this->TABLE, $data);
            }

            $this->mmessage->SetSuccessMessage("Nilai ".$this->KONTRAK[$submit]." berhasil diubah.");
        }

        if ($submit == 'nrt1' || $submit == 'uts') {
            $this->CalculateNTS();
            $this->CalculateNAS();
        }

        if ($submit == 'nrt2' || $submit == 'uas') {
            $this->CalculateNAS();
        }

        redirect('../'.$this->uri->segment(1).'/'.$this->uri->segment(2));
    }

    public function CalculateNTS() {
        $query = $this->GetDataNilai();

        if ($this->session->userdata('sessionJenisMK') == 'Teori') { $divNRT1 = 30; $divUTS = 30; }
        else { $divNRT1 = 50; $divUTS = 20; }

        foreach ($query->result() as $row) {
            $data['nts'] = ($row->nrt1 * $divNRT1 + $row->uts * $divUTS) / ($divNRT1 + $divUTS);

            $this->Update($this->MENU, $this->ID, $row->idTrNilai, $this->TABLE, $data);
        }
    }

    public function CalculateNAS() {
        $query = $this->GetDataNilai();

        if ($this->session->userdata('sessionJenisMK') == 'Teori') { $divNRT2 = 30; $divUTS = 30; $divUAS = 40; }
        else { $divNRT2 = 50; $divUTS = 20; $divUAS = 30; }

        foreach ($query->result() as $row) {
            $data['nilaiAkhir'] = ($row->nrt2 * $divNRT2 + $row->nts * $divUTS + $row->uas * $divUAS) / ($divNRT2 + $divUTS + $divUAS);
            $data['nilaiHuruf'] = $this->GetNilaiHuruf($data['nilaiAkhir']);

            $this->Update($this->MENU, $this->ID, $row->idTrNilai, $this->TABLE, $data);
        }
    }

    public function Calculate() {
        /*$query = $this->GetDataNilai();
        $dat = $this->mkontrak_kuliah->GetDataDetailKontrakKuliah($this->session->userdata('sessionIDKurikulum'));

        foreach ($query->result() as $row) {
            $nilaiAkhir = 0;
            foreach($this->KONTRAK as $key=>$val) if ($dat[$key] > 0) $nilaiAkhir += $dat[$key] * $row->$key / 100;

            $data['nilaiAkhir'] = $nilaiAkhir;
            $data['nilaiHuruf'] = $this->GetNilaiHuruf($nilaiAkhir);
            $this->Update($this->MENU, $this->ID, $row->idTrNilai, $this->TABLE, $data);
        }*/
    }

    public function ExportNAS() {
        $query = $this->GetDataNilai();
        $yud = $this->GetDataDetailTrYudisium();
        $batasKirim = substr($yud['batasKirimNilaiAkhir'], 0, 19);
        $count = 0;

        if (empty($yud['batasKirimNilaiAkhir']) || $batasKirim >= date('Y-m-d H:i:s')) {
          foreach ($query->result() as $row) {
              $dat = $this->GetDataDetailNilai($row->npm);
              $data = array (
                  'npm'   =>  $row->npm,
                  'idKurikulum'   =>  $this->session->userdata('sessionIDKurikulum'),
                  'nilaiHuruf'   =>  $row->nilaiHuruf,
                  'nilaiAngka'   =>  $row->nilaiAkhir
              );
              if (empty($dat['npm'])) $this->Insert($this->MENU, 'idNilai', 'Ms_Nilai', $data);
              else {
                  if ($dat['ubah'] == 0) $this->Update($this->MENU, 'idNilai', $dat['idNilai'],'Ms_Nilai', $data); 
                  else $count++;
              }
          }

          $this->mmessage->SetSuccessMessage("Export nilai selesai.");
          if ($count > 0) $this->mmessage->SetFailMessage($count." nilai mahasiswa tidak dapat diubah, silakan hubungi pihak Jurusan/Program Studi.");
        } else $this->mmessage->SetFailMessage("Nilai Akhir Semester tidak dapat diubah karena sudah melebihi dari batas waktu yang telah ditentukan.");

        redirect('../'.$this->uri->segment(1).'/'.$this->uri->segment(2));
    }

    public function ExportNTS() {
        $query = $this->GetDataNilai();
        $yud = $this->GetDataDetailTrYudisium();
        $batasKirim = substr($yud['batasKirimNilaiMid'], 0, 19);
        $count = 0;

        if (empty($yud['batasKirimNilaiMid']) || $batasKirim >= date('Y-m-d H:i:s')) {
            foreach ($query->result() as $row) {
                $dat = $this->GetDataDetailNilai($row->npm);
                $data = array (
                    'npm'   =>  $row->npm,
                    'idKurikulum'   =>  $this->session->userdata('sessionIDKurikulum'),
                    'nilaiAngkaTs'   =>  $row->nts,
                    'nilaiHurufTs'   =>  $this->GetNilaiHuruf($row->nts)
                );
                if (empty($dat['npm'])) $this->Insert($this->MENU, 'idNilai', 'Ms_Nilai', $data);
                else {
                    if ($dat['ubah'] == 0) $this->Update($this->MENU, 'idNilai', $dat['idNilai'],'Ms_Nilai', $data); 
                    else $count++;
                }
            }

            $this->mmessage->SetSuccessMessage("Export nilai selesai.");
            if ($count > 0) $this->mmessage->SetFailMessage($count." nilai mahasiswa tidak dapat diubah, silakan hubungi pihak Jurusan/Program Studi.");
        } else $this->mmessage->SetFailMessage("Nilai Tengah Semester tidak dapat diubah karena sudah melebihi dari batas waktu yang telah ditentukan.");

        redirect('../'.$this->uri->segment(1).'/'.$this->uri->segment(2));
    }

    public function Download() {
        $query = $this->mmahasiswa->GetDataMahasiswa();
        if ($this->session->userdata('sessionJenisMK') == 'Teori') { $divNRT = 30; $divUTS = 30; $divUAS = 40; }
        else { $divNRT = 50; $divUTS = 20; $divUAS = 30; }

        $data[0] = array('No' => 'No', 'NPM' => 'NPM', 'Nama Mahasiswa' => 'Nama Mahasiswa', 'NRT1' => 'NRT1', 'NUTS' => 'NUTS', 'NTS' => 'NTS', 'NRT2' => 'NRT2', 'NUAS' => 'NUAS', 'NAS' => 'NAS');
        
        $i = 2;
        foreach ($query->result() as $row) {
            $da = $this->GetDataDetailNilaiMahasiswa($row->npm);
            $data[$i-1] = array('No' => ($i - 1), 'NPM' => $row->npm, 'Nama Mahasiswa' => $row->namaMahasiswa);
            $frmlNTS = "="; $frmlNAS = "=";
            $ord = 68;

            $data[$i-1]['NRT1'] = $da['nrt1'];
            $data[$i-1]['NUTS'] = $da['uts'];
            $frmlNTS .= "(".chr($ord).$i."*".$divNRT."+".chr($ord + 1).$i."*".$divUTS.")/".($divNRT + $divUTS);
            $data[$i-1]['NTS'] = $frmlNTS;

            $data[$i-1]['NRT2'] = $da['nrt2'];
            $data[$i-1]['NUAS'] = $da['uas'];
            $frmlNAS .= "(".chr($ord + 3).$i."*".$divNRT."+".chr($ord + 2).$i."*".$divUTS."+".chr($ord + 4).$i."*".$divUAS.")/".($divNRT + $divUTS + $divUAS);
            $data[$i-1]['NAS'] = $frmlNAS;

            $i++; 
        }

        $this->SetDataExcelArray($data, $this->session->userdata('sessionNamaMK').' '.substr($this->session->userdata('sessionIDKelas'), -2).'.xls');
    }

    public function Upload() {        
        $this->UploadOtherFile('file', $this->DIR, 'xls', '10240', null, 'na');
        $field =  array('A' => 'no', 'B' => 'npm', 'C' => 'namaMahasiswa', 'D' => 'nrt1', 'E' => 'uts', 'F' => 'nts', 'G' => 'nrt2', 'H' => 'uas', 'I' => 'nilaiAkhir');
        $da = $this->mkontrak_kuliah->GetDataDetailKontrakKuliah($this->session->userdata('sessionIDKurikulum'));

        $dat = $this->GetDataExcel($this->DIR.'na.xls', $field);

        $query = $this->mmahasiswa->GetDataMahasiswa();
        foreach ($query->result() as $row) {
            $isExist = false;
            $data = array('npm'  => $row->npm, 'idPengajaran'  => $this->session->userdata('sessionIDPengajaran'), 'idKurikulum'  => $this->session->userdata('sessionIDKurikulum'));
            $data['nrt1'] = 0; $data['uts'] = 0; $data['nts'] = 0; 
            $data['nrt2'] = 0; $data['uas'] = 0; $data['nilaiAkhir'] = 0; $data['nilaiHuruf'] = 'E';

            for ($i = 0; $i < count($dat['npm']); $i++) {
                if ($row->npm == $dat['npm'][$i]) {
                    $data['nrt1'] = $dat['nrt1'][$i] + 0;
                    $data['uts'] = $dat['uts'][$i] + 0;
                    $data['nts'] = $dat['nts'][$i] + 0;
                    $data['nrt2'] = $dat['nrt2'][$i] + 0;
                    $data['uas'] = $dat['uas'][$i] + 0;
                    $data['nilaiAkhir'] = $dat['nilaiAkhir'][$i] + 0;
                    $data['nilaiHuruf']  = $this->GetNilaiHuruf($data['nilaiAkhir']);
                    $isExist = true;
                    break;
                }
            }

            $da['idTrNilai'] = null;
            if ($isExist) $da = $this->GetDataDetail(array('idTrNilai'), array('idTrNilai'), $this->TABLE, null, array('npm' => $row->npm, 'idKurikulum' => $this->session->userdata('sessionIDKurikulum')));
            $this->InsertUpdate($this->ID, $da['idTrNilai'], $this->TABLE, $data);

        }
        unlink($this->DIR.'na.xls');

        $this->mmessage->SetSuccessMessage("Data nilai berhasil diupload.");
        redirect('../'.$this->uri->segment(1)."/".$this->uri->segment(2));
    }

    public function GetDataDetailTrYudisium() {
        return $this->GetDataDetail(array('idTrYudisium','idPeriode','idProdi', 'batasKirimNilaiMid', 'batasKirimNilaiAkhir', 'tanggalMidYudisium', 'tanggalPra', 'tanggalYudisium'), array('*'), 'Tr_Yudisium', null, array('idPeriode' => $this->session->userdata('sessionIDPeriode'), 'idProdi' => $this->GetIDProdi())); 
    }

    public function GetIDProdi() {
        $dat = $this->GetDataDetail(array('idProdi'), array('idProdi'), 'Ms_Kurikulum', null, array('idKurikulum' => $this->session->userdata('sessionIDKurikulum')));

        return $dat['idProdi'];
    }

    public function GetDataDetailNilai($npm) {
        return $this->GetDataDetail(array('idNilai','npm','ubah'), array('*'), 'Ms_Nilai', null, array('npm' => $npm, 'idKurikulum' => $this->session->userdata('sessionIDKurikulum'))); 
    }

    public function GetDataDetailNilaiMahasiswa($npm) {
        return $this->GetDataDetail(array('presensi','partisipasi','tugas','quis','uts','uas','keaktifan','laporan','seminar','nilaiIndustri','presentasi','unjukKerja','tugasAkhir','hasilPraktek','kualitasPrestasiKerja','kedisiplinanKetaatan','tanggungJawab','kejujuran','kreatifInisiatif','kerapianKesopanan','nrt1','nrt2'), array('*'), 'Tr_Nilai', null, array('npm' => $npm, 'idKurikulum' => $this->session->userdata('sessionIDKurikulum'))); 
    }
    
    public function GetNilaiHuruf($nilai) {
        if ($nilai <= 100 && $nilai > 82) return "A";
        else if ($nilai > 75) return "AB";
        else if ($nilai > 67) return "B";
        else if ($nilai > 59) return "BC";
        else if ($nilai > 49) return "C";
        else if ($nilai > 39) return "D";
        else return "E";
    }

    public function GetDataDetailTugas($idTrJurnal) {
        $data = $this->GetDataDetail(array('idTrTugas', 'judul', 'deskripsi', 'mulai', 'selesai', 'isSubmisi', 'dir'), array('idTrTugas', 'judul', 'deskripsi', 'CONVERT(VARCHAR(19), mulai, 20) AS mulai', 'CONVERT(VARCHAR(19), selesai, 20) AS selesai', 'isSubmisi', 'dir'), $this->TABLE, null, array('idTrJurnal' => $idTrJurnal));

        if (empty($data['idTrTugas'])) redirect('../beranda');

        return $data;
    }

    public function CheckValidMinggu($minggu) {
        if ($this->IsExist(array('*'), $this->TABLE, null, array('minggu' => $minggu, 'idPengajaran' => $this->session->userdata('sessionIDPengajaran')))) redirect('../beranda');
    }

    public function GetDataNilaiLama($par) {
        if (empty($par)) return null;
        return $this->GetData(array('Ms_Mahasiswa.npm', 'Ms_Mahasiswa.namaMahasiswa', 'Tr_Nilai.'.$par), $this->TABLE, array('Ms_Mahasiswa' => 'Ms_Mahasiswa.npm=Tr_Nilai.npm'), array('idPengajaran' => $this->session->userdata('sessionIDPengajaran'), 'idKurikulum' => $this->session->userdata('sessionIDKurikulum')), array('Ms_Mahasiswa.npm' => 'ASC'));
    }

    public function DownloadNilaiLama() {
        $par = $this->input->get('par');
        $query = $this->GetDataNilaiLama($par);

        $data[0] = array('No' => 'No', 'NPM' => 'NPM', 'Nama Mahasiswa' => 'Nama Mahasiswa', 'Nilai' => 'Nilai '.$this->KONTRAK[$par]);
        
        $i = 2;
        if (!empty($query)) {
            foreach ($query->result() as $row) {
                $data[$i-1] = array('No' => ($i - 1), 'NPM' => $row->npm, 'Nama Mahasiswa' => $row->namaMahasiswa, 'Nilai' => $row->$par);
                $i++; 
            }
        }

        $this->SetDataExcelArray($data, $this->session->userdata('sessionNamaMK').' '.substr($this->session->userdata('sessionIDKelas'), -2).'_'.$this->KONTRAK[$par].'.xls');
    }
}