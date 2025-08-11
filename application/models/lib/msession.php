<?php
class msession extends mmaster {
    public function GetDataUser($email) {
        $query = $this->GetData(array('idPegawai', 'namaPegawai', 'foto', 'nidn'), 'Ms_Pegawai', null, array('email' => $email));

        return $query->row();
    }

    public function GetDataUserSSO($email) {
        $dbu = $this->load->database('user', TRUE);
        $query = $dbu->get_where('users', array('email' => $email, 'active' => 1));

        return $query->row();
    }

    public function CreateSession() {
        $email = $this->mcrypt->GetEmailCookie();
        $row = $this->GetDataUser($email);
        $ro = $this->GetDataUserSSO($email);

        $this->session->set_userdata('sessionEmail', $email);
        $this->session->set_userdata('sessionID', $row->idPegawai);
        $this->session->set_userdata('sessionName', $row->namaPegawai);
        $this->session->set_userdata('sessionNIDN', $row->nidn);
        $this->session->set_userdata('sessionPhoto', $ro->foto);
        $this->session->set_userdata('sessionIDProdi', $this->mpegawai->GetIDProdiByEmail($email));
    }
    
    public function GetDataSession(){
        $data['email'] = $this->session->userdata('sessionEmail');
        $data['id'] = $this->session->userdata('sessionID');
        $data['namaUser'] = $this->session->userdata('sessionName');
        $data['passwordUser'] = $this->session->userdata('sessionPhoto');
        $data['idProdi'] = $this->session->userdata('sessionIDProdi');
        
        return $data;
    }

    public function IsSession() {
        $data = $this->GetDataSession();
        $email = $this->mcrypt->GetEmailCookie();

        return ($data['email'] == $email);
    }
}