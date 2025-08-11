<?php
class mujian_online extends mmaster {
  public $MENU = "ujian online";
  public $TABLE = "Ms_ujian";
  public $ID = "idUjian";
  public $DIR = "./assets/ujian/";
  public $DIR_ = "../lms_student/assets/ujian_online/";

  public function GetDataUjian() {
    return $this->GetData(array('*'), $this->TABLE, null, array('idPengajaran' => $this->session->userdata('sessionIDPengajaran')));
  }

  public function GetDataDetailUjian($idUjian) {
    return $this->GetDataDetail(array('idUjian', 'idPengajaran', 'idKurikulum', 'namaUjian', 'jenis', 'mulai', 'selesai', 'submisi', 'mode', 'status'), array('*'), $this->TABLE, null, array('idUjian' => $idUjian));
  }

  public function GetDataTrUjian($idUjian) {
    return $this->GetData(array('*'), 'Tr_Ujian', null, array('idUjian' => $idUjian));
  }

  public function GetDataDetailTrUjian($idTrUjian) {
    return $this->GetDataDetail(array('idTrUjian', 'idUjian', 'soal', 'kunciJawaban', 'bobot'), array('*'), 'Tr_Ujian', null, array('idTrUjian' => $idTrUjian));
  }

  public function GetDataDetailNilai($idUjian, $npm) {
    return $this->GetDataDetail(array('idSubmisi', 'idUjian', 'npm', 'nilai'), array('*'), 'Ms_Submisi', null, array('idUjian' => $idUjian, 'npm' => $npm));
  }

  public function GetDataDetailNilaiTrUjian($idTrUjian, $idSubmisi) {
    return $this->GetDataDetail(array('idTrSubmisi', 'idSubmisi', 'idTrUjian', 'tanggal', 'jawaban', 'nilai'), array('*'), 'Tr_Submisi', null, array('idTrUjian' => $idTrUjian, 'idSubmisi' => $idSubmisi), array('tanggal' => 'DESC'));
  }

  public function Create() {
    $input = array('namaUjian', 'jenis', 'mulai', 'selesai', 'submisi', 'mode', 'status');
    $this->CheckInput($input);
    foreach ($input as $key => $val) $data[$val] = $this->input->post($val);
    $data['mulai'] = str_replace('T', ' ', $data['mulai']);
    $data['selesai'] = str_replace('T', ' ', $data['selesai']);
    $data['idPengajaran'] = $this->session->userdata('sessionIDPengajaran');
    $data['idKurikulum'] = $this->session->userdata('sessionIDKurikulum');

    $this->CreateData(null, $this->MENU, $this->ID, $this->input->post('id'), $this->TABLE, $data);
  }

  public function CreateSoal() {
    $input = array('idUjian', 'soal', 'bobot');
    $this->CheckInput($input);
    foreach ($input as $key => $val) $data[$val] = $this->input->post($val);
    $url = base_url($this->uri->segment(1)."/".$this->uri->segment(2)."/soal?id=".$this->input->post('idUjian'));

    $id = $this->input->post('id');
    if (empty($id)) {
      if (empty($_FILES['file']['name'])) {
        $this->mmessage->SetFailMessage("Lampirkan file kunci jawaban.");
        redirect($url);
      }

      $data['kunciJawaban'] = $this->CreateDirectory($data['idUjian']);

      $this->UploadOtherFile('file', $data['kunciJawaban'], '*', 102400, $url, 'index');
    } else {
      $dat = $this->GetDataDetailTrUjian($id);
      if (!empty($_FILES['file']['name'])) {
        $this->UploadOtherFile('file', $dat['kunciJawaban'], '*', 102400, $url, 'index');
      }
    }

    $dir = $data['kunciJawaban'];
    if (empty($dir)) $dir = $dat['kunciJawaban'];
    $this->GenerateImage($dir);

    $this->CreateData($url, $this->MENU, 'idTrUjian', $id, 'Tr_Ujian', $data);
  }
    
  public function Delete() {
    $this->DeleteData(null, $this->MENU, $this->ID, $this->input->get('id'), $this->TABLE);
  }
    
  public function DeleteSoal() {
    $url = base_url($this->uri->segment(1)."/".$this->uri->segment(2)."/soal?id=".$this->input->get('idu'));
    $this->DeleteData($url, 'soal', 'idTrUjian', $this->input->get('id'), 'Tr_Ujian');
  }

  public function CreateDirectory($idUjian) {
    $dir = $this->DIR.$this->session->userdata('sessionIDMK')."/";
    $dir_ = $this->DIR_.$this->session->userdata('sessionIDMK')."/";
    $this->mfile->CreateDirectory($dir); $this->mfile->CreateDirectory($dir_);
    $dir .= $this->session->userdata('sessionIDKurikulum')."/";
    $dir_ .= $this->session->userdata('sessionIDKurikulum')."/";
    $this->mfile->CreateDirectory($dir); $this->mfile->CreateDirectory($dir_);
    $dir .= $this->session->userdata('sessionIDPengajaran')."/";
    $dir_ .= $this->session->userdata('sessionIDPengajaran')."/";
    $this->mfile->CreateDirectory($dir); $this->mfile->CreateDirectory($dir_);
    $dir .= $idUjian."/"; $dir_ .= $idUjian."/";    
    $this->mfile->CreateDirectory($dir); $this->mfile->CreateDirectory($dir_);
    $id = time(); $dir .= $id."/"; $dir_ .= $id."/";
    $this->mfile->CreateDirectory($dir); $this->mfile->CreateDirectory($dir_);

    return $dir;
  }

  public function GenerateImage($dir) {
    $dir = str_replace('.', '', $dir);
    $dir_ = str_replace('ujian', 'ujian_online', $dir);
    shell_exec("CutyCapt --url=http://localhost/lms_staff".$dir." --out=../lms_student".$dir_."index.png");
    shell_exec("CutyCapt --url=http://localhost/lms_staff".$dir." --out=.".$dir."index.png");
    //var_dump(shell_exec("CutyCapt --url=http://localhost/lms_staff".$dir." --out=index.png 2>&1"));
  }
    
  public function UploadFileIndex($file, $dir, $ext, $size, $url = null, $del = null) {
      $url = ($url == null) ? $this->uri->segment(1)."/".$this->uri->segment(2) : $url;
      
      if (!empty($_FILES[$file]['name'])) {
          $extension = pathinfo($_FILES[$file]['name'], PATHINFO_EXTENSION);
          $fileName = "index.".$extension;
          echo $fileName; exit(0);
          $this->mfile->UploadFile($file, $fileName, $dir, $ext, $size, $url);

          if ($del != null) unlink($del);
          return $fileName;   
      } else {        
          return null;
      }
  }

  public function Download() {
    $idUjian = $this->input->get('id');
    $query = $this->mmahasiswa->GetDataMahasiswa();

    $data[0] = array('No' => 'No', 'NPM' => 'NPM', 'Nama Mahasiswa' => 'Nama Mahasiswa');
    $tr = $this->GetDataTrUjian($idUjian);
    $j = 1;
    $bobot = 0;
    foreach ($tr->result() as $row) {
      $data[0]['Soal '.$j] = 'Soal '.$j;
      $bobot += $row->bobot;
      $j++;
    }
    $data[0]['Nilai Akhir'] = "Nilai Akhir";
    
    $i = 2;
    foreach ($query->result() as $row) {
      $data[$i-1] = array('No' => ($i - 1), 'NPM' => $row->npm, 'Nama Mahasiswa' => $row->namaMahasiswa);
      $sub = $this->GetDataDetailNilai($idUjian, $row->npm);

      $j = 1; $nilai = 0;
      foreach ($tr->result() as $ro) {
        $nil = $this->GetDataDetailNilaiTrUjian($ro->idTrUjian, $sub['idSubmisi']);
        $data[$i-1]['Soal '.$j] = ($nil['nilai'] * $ro->bobot) / $bobot;
        $nilai += $data[$i-1]['Soal '.$j];
        $j++;
      }
      $data[$i-1]['Nilai Akhir'] = $nilai;

      $i++; 
    }

    $this->SetDataExcelArray($data, $this->session->userdata('sessionNamaMK').' '.substr($this->session->userdata('sessionIDKelas'), -2).'.xls');
  }
}