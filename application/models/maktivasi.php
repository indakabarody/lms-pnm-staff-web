<?php
class maktivasi extends mmaster {
    public $MENU = "aktivasi";
    public $TABLE = "Ms_Pegawai";
    public $ID = "email";

    public function Aktivate() {
        $this->CheckInput(array('email', 'tanggalLahir', 'password', 'konfirmasi'));
        $dat = $this->GetDataDetail(array('email'), array('email'), 'Ms_Pegawai', null, array('email' => $this->input->post('email'), 'tanggalLahir' => $this->mtanggal->ChangeDateFormat($this->input->post('tanggalLahir')), 'active' => 0, 'status' => 'LB'));
        $pass = $this->input->post('password');
        $conf = $this->input->post('konfirmasi');

        if (!empty($dat['email']) && $pass == $conf) {
            $eml = explode('@', $dat['email']);
            if (count($eml) == 2 && $eml[1] != 'pnm.ac.id') {
                $data['password'] = $this->bcrypt->hash_password($pass);
                $data['active'] = 1;
                $this->db->update($this->TABLE, $data, array($this->ID => $dat['email']));
                $this->mmessage->SetSuccessMessage("Aktivasi akun berhasil, silakan login.");
                redirect('../login');
            } else $this->mmessage->SetFailMessage("Domain email anda <b>pnm.ac.id</b>, silakan klik link <a href='http://sso.pnm.ac.id/register'>SSO PNM</a> untuk daftar akun.");
        } else $this->mmessage->SetFailMessage("Data input yang anda masukkan salah.");

        redirect('../aktivasi');
    }
}