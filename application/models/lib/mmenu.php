<?php
class mmenu extends CI_Model {
  public function GetMenu(){
    $menu['perkuliahan'] = array('icon' => 'fa-newspaper-o', 'mahasiswa' => 'Mahasiswa', 'silabus' => 'Silabus', 'rps' => 'RPS', 'jurnal' => 'Jurnal', 'tugas' => 'Tugas');
    //$menu['autograder'] = array('icon' => 'fa-calculator', 'ujian_online' => 'Ujian Online');
    $menu['penilaian'] = array('icon' => 'fa-file-text', 'daftar_presensi' => 'Daftar Presensi', 'nilai_mata_kuliah' => 'Nilai Mata Kuliah');
    
    return $menu;
  }
}