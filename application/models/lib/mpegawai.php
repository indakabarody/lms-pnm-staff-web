<?php
class mpegawai extends mmaster {
    public $MENU = "pegawai/tendik";
    public $TABLE = "Ms_Pegawai";
    public $ID = "idPegawai";
    /*---------------------------------------------------------------------------------------------------------------------------------*/
    public function GetDataDetailPegawai() {
        $data = $this->mcrypt->GetCookie();
        return $this->GetDataDetail(array('idPegawai', 'namaPegawai', 'nidn', 'nip'), array('*'), $this->TABLE, null, array('email' => $data['ssoemail']));
    }

    public function GetDataDetailDosen($idPegawai) {
        $query = $this->db->query("SELECT * FROM Ms_Pegawai WHERE idPegawai='".$idPegawai."' AND tipe IN ('Dosen', 'DT')");
        return $this->GetDataDetailQuery(array('idPegawai', 'nip', 'nidn', 'namaPegawai', 'tempatLahir', 'tanggalLahir', 'jenisKelamin', 'agama', 'alamat', 'noTelp', 'unitKerja', 'pendidikan', 'tipe', 'keterangan', 'status', 'email', 'foto'), $query);
    }

    public function GetDataDetailTendik($idPegawai) {
        $query = $this->db->query("SELECT * FROM Ms_Pegawai WHERE idPegawai='".$idPegawai."' AND tipe IN ('Tendik', 'DT')");
        return $this->GetDataDetailQuery(array('idPegawai', 'nip', 'nidn', 'namaPegawai', 'tempatLahir', 'tanggalLahir', 'jenisKelamin', 'agama', 'alamat', 'noTelp', 'unitKerja', 'pendidikan', 'tipe', 'keterangan', 'status', 'email', 'foto'), $query);
    }

    public function GetDataDetailByName($namaPegawai) {
        return $this->GetDataDetail(array('idPegawai', 'namaPegawai', 'nidn', 'nip'), array('*'), $this->TABLE, null, array('namaPegawai' => $namaPegawai));
    }

    public function GetIDProdiByEmail($email) {
        $query = $this->GetData(array('idProdi'), $this->TABLE, null, array('email' => $email));

        return $query->row()->idProdi;
    }
}
