<?php
class mlog extends CI_Model {
    public function GetDataLogLimit($limit) {
        return $this->db->query("SELECT TOP ".$limit." Tr_Log.*, CONVERT(VARCHAR, Tr_Log.tanggal, 120) AS tgl, Ms_Pegawai.namaPegawai 
            FROM Tr_Log, Ms_Pegawai 
            WHERE Tr_Log.idPegawai=Ms_Pegawai.idPegawai 
            ORDER BY tanggal DESC");
    }

    public function GetDataLogLimitPrivate($limit) {
        return $this->db->query("SELECT TOP ".$limit." Tr_Log.*, CONVERT(VARCHAR, Tr_Log.tanggal, 120) AS tgl, Ms_Pegawai.namaPegawai 
            FROM Tr_Log, Ms_Pegawai 
            WHERE Tr_Log.idPegawai=Ms_Pegawai.idPegawai AND 
            Tr_Log.email='".$this->mcrypt->GetEmailCookie()."' 
            ORDER BY tanggal DESC");
    }

    public function GetDataLogLimitByEmail($email, $limit) {
        return $this->db->query("SELECT TOP ".$limit." Tr_Log.*, CONVERT(VARCHAR, Tr_Log.tanggal, 120) AS tgl, Ms_Pegawai.namaPegawai 
            FROM Tr_Log, Ms_Pegawai 
            WHERE Tr_Log.idPegawai=Ms_Pegawai.idPegawai AND 
            Tr_Log.email='".$email."' 
            ORDER BY tanggal DESC");
    }

    public function GetDataLogActivity() {
        $email = $this->input->post('email', true);
        $limit = $this->input->post('limit', true);

        if (empty($limit)) $limit = 0;

        if (empty($email)) $query = $this->GetDataLogLimit($limit);
        else $query = $this->GetDataLogLimitByEmail($email, $limit);

        return $query;
    }

    public function GetDistinctDataUser() {
        return $this->db->query("SELECT DISTINCT(Tr_Log.email), Ms_Pegawai.namaPegawai 
            FROM Tr_Log, Ms_Pegawai 
            WHERE Tr_Log.idPegawai=Ms_Pegawai.idPegawai");
    }

    public function GetIDPegawai($email) {
        $query = $this->db->query("SELECT idPegawai 
            FROM Ms_Pegawai 
            WHERE email='".$email."'");

        return $query->row()->idPegawai;
    }
    
    public function SetLog($aksi, $tabel=NULL, $data=NULL, $idKey=NULL) {
        $email = $this->mcrypt->GetEmailCookie();
        $idPegawai = $this->GetIDPegawai($email);

        if (!empty($idPegawai)) {
            $dat = array(
                'idPegawai'  => $idPegawai,
                'email'  => $email,
                'aksi'  => $aksi,
                'tabel'  => $tabel,
                'data'  => print_r($data, true),
                'idKey'  => $idKey
            );
            
            $this->db->insert('Tr_Log', $dat);
        }
    }
    
    public function SetLogEmail($email, $aksi, $tabel=NULL, $data=NULL, $idKey=NULL) {
        $idPegawai = $this->GetIDPegawai($email);

        if (!empty($idPegawai)) {
            $dat = array(
                'idPegawai'  => $idPegawai,
                'email'  => $email,
                'aksi'  => $aksi,
                'tabel'  => $tabel,
                'data'  => print_r($data, true),
                'idKey'  => $idKey
            );
            
            $this->db->insert('Tr_Log', $dat);
        }
        
    }
}