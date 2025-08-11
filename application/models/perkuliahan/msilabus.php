<?php
class msilabus extends mmaster {
    public $MENU = "kurikulum";
    public $TABLE = "Ms_Kurikulum";
    public $ID = "idKurikulum";

    public function GetDataDetailKurikulum() {
        return $this->GetDataDetail(array('idKurikulum', 'namaMK', 'tujuan', 'namaMK', 'materi', 'sksTeori', 'sksPraktek', 'jamTeori', 'jamPraktek'), array('*'), $this->TABLE, null, array('idKurikulum' => $this->session->userdata('sessionIDKurikulum')));
    }
}