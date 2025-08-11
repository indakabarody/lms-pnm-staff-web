<?php
class mkontrak_kuliah extends mmaster {
    public $MENU = "kontrak kuliah";
    public $TABLE = "Ms_kontrak_Kuliah";
    public $ID = "idKontrakKuliah";

    public function GetDataDetailKontrakKuliah($idKurikulum) {
        return $this->GetDataDetail(array('idKontrakKuliah','idKurikulum','presensi','partisipasi','tugas','quis','uts','uas','keaktifan','laporan','seminar','nilaiIndustri','presentasi','unjukKerja','tugasAkhir','hasilPraktek','kualitasPrestasiKerja','kedisiplinanKetaatan','tanggungJawab','kejujuran','kreatifInisiatif','kerapianKesopanan'), array('*'), $this->TABLE, null, array('idKurikulum' => $idKurikulum));
    }
}