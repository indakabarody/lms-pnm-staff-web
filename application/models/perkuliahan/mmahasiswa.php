<?php
class mmahasiswa extends mmaster {
  public $MENU = "mahasiswa";
  public $TABLE = "Ms_Mahasiswa";
  public $ID = "npm";
  public $DIR = "./assets/file/temp/";

  public function GetDataMahasiswa($idKelas = null) {
    if (empty($idKelas)) $idKelas = $this->session->userdata('sessionIDKelas');
    return $this->GetData(array('Ms_Mahasiswa.npm', 'Ms_Mahasiswa.namaMahasiswa', 'Ms_Mahasiswa.noHP', 'Ms_Mahasiswa.email'), $this->TABLE, array('Tr_Kelas' => 'Ms_Mahasiswa.npm=Tr_Kelas.npm'),array ('Tr_Kelas.idKelas' => $idKelas, 'Ms_Mahasiswa.status' => 'Aktif'), array('Ms_Mahasiswa.namaMahasiswa' => 'ASC'));
  }

  public function GetDataMahasiswaAktif() {
    $field = array('Ms_Mahasiswa.*', 'Ms_Prodi.namaProdi');
    $join = array('Ms_Prodi' => 'Ms_Mahasiswa.idProdi=Ms_Prodi.idProdi');
    $cond = array ('Ms_Mahasiswa.status' => 'Aktif');

    return $this->GetData($field, $this->TABLE, $join, $cond);
  }
  
  public function CheckValidInput() {
    $this->CheckInput(array('npm', 'namaMahasiswa', 'status'));
  }
  
  public function Create() {
    $this->CheckValidInput();
    $data = array(
      'namaMahasiswa'  => $this->input->post('namaMahasiswa', true),
      'status'  => $this->input->post( 'status', true )
    );
    $this->CreateData(null, $this->MENU, $this->ID, $this->input->post('npm'), $this->TABLE, $data);
  }
  /*------------------------------------------------------------------------------------------------------------------------*/
  public function GetDistinctTahunAngkatan() {
    return $this->GetDataDistinct('angkatan', $this->TABLE, null, null, array('angkatan' => 'DESC'));
  }

  public function GetDataDetailByID($npm) {
    return $this->GetDataDetail(array('npm', 'namaMahasiswa', 'tempatLahir', 'tanggalLahir', 'jenisKelamin', 'agama', 'angkatan', 'noHP', 'email', 'status', 'idProdi', 'namaProdi', 'namaJurusan', 'kajur'), array('Ms_Mahasiswa.*', 'Ms_Prodi.namaProdi', 'Ms_Jurusan.namaJurusan', 'Ms_Jurusan.kajur'), $this->TABLE, array('Ms_Prodi' => 'Ms_Prodi.idProdi=Ms_Mahasiswa.idProdi', 'Ms_Jurusan' => 'Ms_Jurusan.idJurusan=Ms_Prodi.idJurusan'), array('Ms_Mahasiswa.npm' => $npm));
  }

  public function Upload() {
    $this->UploadOtherFile('file', $this->DIR, 'xls', '10240', null, 'mahasiswa');
    $data = $this->GetDataExcel($this->DIR.'mahasiswa.xls', array('A' => 'npm', 'B' => 'password', 'C' => 'idProdi', 'D' => 'namaMahasiswa', 'E' => 'tempatLahir', 'F' => 'tanggalLahir', 'G' => 'jenisKelamin', 'H' => 'agama', 'I' => 'angkatan', 'J' => 'noHP', 'K' => 'status', 'L' => 'email', 'M' => 'foto', 'N' => 'aktivasi', 'O' => 'cover'));

    for ($i = 0; $i < count($data['npm']); $i++) {
      if (empty($data['tempatLahir'][$i])) $data['tempatLahir'][$i] = null;
      $dat = array(
          'npm'  => $data['npm'][$i],
          'idProdi'  => $data['idProdi'][$i],
          'namaMahasiswa'  => $data['namaMahasiswa'][$i],
          'tempatLahir'  => $data['tempatLahir'][$i],
          'tanggalLahir'  => $data['tanggalLahir'][$i],
          'jenisKelamin'  => $data['jenisKelamin'][$i],
          'agama'  => $data['agama'][$i],
          'angkatan'  => $data['angkatan'][$i],
          'noHP'  => $data['noHP'][$i],
          'status'  => $data['status'][$i],
          'email'  => $data['email'][$i],
          'foto'  => $data['foto'][$i],
          'aktivasi'  => $data['aktivasi'][$i],
          'cover'  => $data['cover'][$i]
      );
      $this->Insert('mahasiswa', $this->ID, $this->TABLE, $dat);
    }
    unlink($this->DIR.'mahasiswa.xls');

    $this->mmessage->SetSuccessMessage("Data mahasiswa berhasil diupload.");
    redirect('../'.$this->uri->segment(1)."/".$this->uri->segment(2));
  }
}