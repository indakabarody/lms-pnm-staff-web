<?php
class mjurnal extends mmaster {
  public $MENU = "jurnal";
  public $TABLE = "Tr_Jurnal";
  public $ID = "idTrJurnal";
  public $DIR = "./assets/files/";

  public function GetDataMasterJurnal() {
    return $this->GetData(array('*'), 'Ms_Jurnal', array('Ms_Pengajaran' => 'Ms_Pengajaran.idKurikulum=Ms_Jurnal.idKurikulum'), array('Ms_Pengajaran.idPengajaran' => $this->session->userdata('sessionIDPengajaran')), array('minggu' => 'ASC'));
  }

  public function GetDataDetailPeriode() {
    return $this->GetDataDetail(array('idPeriode', 'semester', 'mulai', 'selesai', 'daftarUlang', 'uts'), array('*'), 'Ms_Periode', null, array('idPeriode' => $this->session->userdata('sessionIDPeriode')));
  }

  public function GetDataDetailMahasiswa($npm) {
    return $this->GetDataDetail(array('npm', 'namaMahasiswa'), array('*'), 'Ms_Mahasiswa', null, array('npm' => $npm));
  }

  public function GetDataDetailJadwal() {
    return $this->GetDataDetail(array('idJadwal', 'idPengajaran', 'idRuang', 'hari', 'mulai', 'selesai'), array('*'), 'Ms_Jadwal', null, array('idPengajaran' => $this->session->userdata('sessionIDPengajaran')));
  }

  public function GetTanggalPerkuliahan($minggu) {
    $per = $this->GetDataDetailPeriode();
    $jdwl = $this->GetDataDetailJadwal();
    $hr = array('Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu', 'Sun' => 'Minggu');

    $tgl = strtotime("-1 days", strtotime($per['mulai'])); $tgl = date("Y-m-d", $tgl);
    for ($i = 0; $i < 7; $i++) {
      $tgl = strtotime("+".$i." days", strtotime($per['mulai'])); $tgl = date("Y-m-d", $tgl);
      $day = date('D', strtotime($tgl));
      if ($hr[$day] == $jdwl['hari']) break;
    }
    

    $tgl = strtotime("+".(($minggu - 1) * 7)." days", strtotime($tgl));
    return date("Y-m-d", $tgl);
  }

  public function GetDataDetailJurnal($minggu) {
    return $this->GetDataDetail(array('idTrJurnal', 'idPengajaran', 'tanggal', 'minggu', 'materi', 'pelaksanaan', 'tanggalGanti', 'npm', 'dir'), array('*'), $this->TABLE, null, array('idPengajaran' => $this->session->userdata('sessionIDPengajaran'), 'minggu' => $minggu));
  }

  public function GetDataDetailJurnalID($idTrJurnal) {
    return $this->GetDataDetail(array('idTrJurnal', 'idPengajaran', 'tanggal', 'minggu', 'materi', 'pelaksanaan', 'tanggalGanti', 'npm', 'dir'), array('*'), $this->TABLE, null, array('idPengajaran' => $this->session->userdata('sessionIDPengajaran'), 'idTrJurnal' => $idTrJurnal));
  }

  public function GetDataJurnal() {
    $this->mfile->CreateDirectory($this->DIR.$this->session->userdata('sessionIDPengajaran'));
    $query = $this->GetDataMasterJurnal();
    $data['idPengajaran'] = $this->session->userdata('sessionIDPengajaran');
    foreach ($query->result() as $row) {
      $data['tanggal'] = $this->GetTanggalPerkuliahan($row->minggu);
      $data['minggu'] = $row->minggu;
      $data['materi'] = $row->materi;

      $dat = $this->GetDataDetailJurnal($row->minggu);
      if (empty($dat['dir'])) {
        $data['dir'] = date('YmdHis').$row->minggu;
        $this->mfile->CreateDirectory($this->DIR.$this->session->userdata('sessionIDPengajaran').'/'.$data['dir']);
      }

      $this->OnlyCreateData($this->MENU, $this->ID, $dat['idTrJurnal'], $this->TABLE, $data);
    }

    return $this->GetData(array('*'), $this->TABLE, null, array('idPengajaran' => $this->session->userdata('sessionIDPengajaran')));
  }

  public function GetDataJurnalHistori($idPengajaran) {
    if (empty($idPengajaran)) $idPengajaran = $this->session->userdata('sessionIDPengajaran');
    return $this->GetData(array('*'), $this->TABLE, null, array('idPengajaran' => $idPengajaran));
  }

  public function Create() {
    $this->CheckInput(array('id', 'tanggal'));
    $dat = $this->GetDataDetailJurnalID($this->input->post('id'));
    if (!empty($dat['idTrJurnal'])) {
      $data['pelaksanaan'] = $this->input->post('pelaksanaan'); $data['tanggalGanti'] = null;
      if (empty($data['pelaksanaan'])) $data['pelaksanaan'] = null;
      $tanggal = $this->mtanggal->ChangeDateFormat($this->input->post('tanggal'));
      if ($tanggal != $dat['tanggal']) $data['tanggalGanti'] = $tanggal;

      $this->CreateData(null, $this->MENU, $this->ID, $dat['idTrJurnal'], $this->TABLE, $data);
    }

    redirect(base_url('perkuliahan/jurnal'));
  }

  public function GetStatusPelaksanaan($pelaksanaan) {
    if ($pelaksanaan == 'S') return "<span class='label label-table label-success'>S</span>";
    return "<span class='label label-table label-danger'>TS</span>";
  }

  public function GetStatusTandaTanganDosen($pelaksanaan) {
    if (!empty($pelaksanaan)) return "<span class='label label-table label-success'><i class='fa fa-check'></i></span>";
    return null;
  }

  public function GetStatusTandaTanganMahasiswa($pelaksanaan, $npm) {
    $dat = $this->GetDataDetailMahasiswa($npm);
    if (!empty($pelaksanaan) && !empty($npm)) return "<span class='label label-table label-success'><i class='fa fa-check'></i></span><br>(".$npm.")<br>".$dat['namaMahasiswa'];
    return null;
  }
}