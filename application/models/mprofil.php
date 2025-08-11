<?php
class mprofil extends mmaster {
    public $MENU = "profil";
    public $TABLE = "Ms_Pegawai";
    public $ID = "idPegawai";

    public function GetDataDetailDosen() {
        $query = $this->db->query("SELECT * FROM Ms_Pegawai WHERE idPegawai='".$this->session->userdata('sessionID')."' AND tipe IN ('Dosen', 'DT')");
        return $this->GetDataDetailQuery(array('idPegawai', 'nip', 'nidn', 'namaPegawai', 'tempatLahir', 'tanggalLahir', 'jenisKelamin', 'agama', 'alamat', 'noTelp', 'unitKerja', 'pendidikan', 'foto', 'tipe', 'keterangan', 'status', 'email', 'foto'), $query);
    }
    
    public function Create() {
        $this->CheckInput(array('namaPegawai'));
        $data['namaPegawai'] = $this->input->post('namaPegawai', true);
        
        $this->CreateData('../profil', $this->MENU, $this->ID, $this->session->userdata('sessionID'), $this->TABLE, $data);
    }
}
