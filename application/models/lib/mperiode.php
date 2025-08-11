<?php
class mperiode extends mmaster {
    public $MENU = "periode";
    public $TABLE = "Ms_Periode";
    public $ID = "idPeriode";

    public function GetDataDetailByID($idPeriode) {
        return $this->GetDataDetail(array('idPeriode', 'semester', 'mulai', 'selesai', 'daftarUlang', 'uts'), array('*'), $this->TABLE, null, array('idPeriode' => $idPeriode));
    }

    public function GetActivePeriode() {
        $query = $this->db->query("SELECT idPeriode 
            FROM Ms_Periode 
            WHERE '".date('Y-m-d')."' BETWEEN mulai AND selesai");

        $data = $this->GetDataDetailQuery(array('idPeriode'), $query);

        return $data['idPeriode'];
    }
}