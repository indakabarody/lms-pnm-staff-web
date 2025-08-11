<?php
class mreset extends mmaster {
    public $MENU = "reset";
    public $TABLE = "Ms_Pegawai";
    public $ID = "email";

    public function GetReff() {
        $reff = "";
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $length = strlen($chars) - 1;
        for ($i = 0; $i < 100; $i++) $reff .= $chars[rand(0, $length)];

        return $reff;
    }

    public function Reset() {
        date_default_timezone_set("Asia/Jakarta");
        $this->CheckInput(array('email'));
        $this->SetNullReset();
        $email = $this->input->post('email');
        
        $dat = $this->GetDataDetail(array('email'), array('email'), 'Ms_Pegawai', null, array('email' => $email, 'active' => 1));

        if (!empty($dat['email'])) {
            $eml = explode('@', $dat['email']);
            if (count($eml) == 2 && $eml[1] != 'pnm.ac.id') {
                $data['reff'] = $this->GetReff();
                $data['tanggalReff'] = date('Y-m-d H:i:s');

                if ($this->db->update($this->TABLE, $data, array($this->ID => $dat['email']))) {
                    $message = "<p>Silakan klik link berikut untuk melakukan reset password</p>
                    <p><a href='".base_url('reset/rst?ref='.$data['reff'])."' target='_blank'>".base_url('reset/rst?ref='.$data['reff'])."</a></p>";
                    $this->memail->SendEmail('upti@pnm.ac.id', 'UPT-TI PNM', $dat['email'], 'Reset Password', $message);
                    $this->mmessage->SetSuccessMessage("Silakan cek email <b>".$dat['email']."</b> dalam waktu <b>60 menit</b> untuk reset password.");
                }
                redirect('../login');
            } else $this->mmessage->SetFailMessage("Domain email anda <b>pnm.ac.id</b>, silakan klik link <a href='http://sso.pnm.ac.id/reset'>SSO PNM</a> untuk reset password.");
        } else $this->mmessage->SetFailMessage("Email yang anda masukkan tidak terdaftar atau status akun anda tidak aktif.");

        redirect('../reset');
    }

    public function IsReset() {
        return $this->GetDataDetail(array('email', 'reff'), array('email', 'reff'), 'Ms_Pegawai', null, array('reff' => $this->input->get('ref'), 'active' => 1));
    }

    public function Save() {
        $this->CheckInput(array('email', 'id', 'password', 'konfirmasi'));
        $this->SetNullReset();
        $email = $this->input->post('email');
        $reff = $this->input->post('id');
        $password = $this->input->post('password');
        $konfirmasi = $this->input->post('konfirmasi');
        $dat = $this->GetDataDetail(array('email'), array('email'), 'Ms_Pegawai', null, array('email' => $email, 'reff' => $reff, 'active' => 1));


        if (!empty($dat['email'])) {
            $this->mmessage->SetFailMessage("Password dan konfirmasi password tidak cocok.");
            if ($password == $konfirmasi) {
                $data['password'] = $this->bcrypt->hash_password($password);
                $data['reff'] = null;
                $data['tanggalReff'] = null;
                if ($this->db->update($this->TABLE, $data, array('email' => $dat['email']))) $this->mmessage->SetSuccessMessage("Selamat, password anda berhasil diubah.");
            } else {
                $this->mmessage->SetFailMessage("Password dan konfirmasi password tidak cocok.");
                redirect('../reset/rst?ref='.$reff);
            }
        }

        redirect('../login');
    }

    public function SetNullReset() {
        $this->db->query("UPDATE Ms_Pegawai SET Reff=null,  tanggalReff=null WHERE DATEDIFF(SECOND, tanggalReff, GETDATE()) > 3600");
    }
}