<?php
class mlogin extends mmaster {
    public function CheckLogin() {
        $this->CheckInput(array('email', 'password'));
        $email = $this->input->post( 'email', true );
        $password = $this->input->post( 'password', true );
        
        $dbu = $this->load->database('user', TRUE);
        $query = $dbu->get_where('users', array('email' => $email, 'active' => 1));
        if($query->num_rows() > 0) {
            $row = $query->row();
            if ($this->bcrypt->check_password($password, $row->password)) {
                $this->mcrypt->SetCookie('ssoemail', $email);
                $password = $this->mcrypt->Encrypt($password);
                $this->mcrypt->SetCookie('ssopass', $password);

                $this->mlog->SetLogEmail($email, 'Login');

                redirect('../beranda');
            }    
        } else $this->CheckLoginLB($email, $password);  
        
        $this->mmessage->SetFailMessage("Email/password salah atau user tidak aktif.");
        redirect('../login');
    }
    
    public function CheckLoginLB($email, $password) {
        $dat = $this->GetDataDetail(array('email', 'password'), array('email', 'password'), 'Ms_Pegawai', null, array('email' => $email, 'active' => 1));
        if(!empty($dat['email'])) {
            if ($this->bcrypt->check_password($password, $dat['password'])) {
                $this->mcrypt->SetCookie('ssoemail', $email);
                $password = $this->mcrypt->Encrypt($password);
                $this->mcrypt->SetCookie('ssopass', $password);

                $this->mlog->SetLogEmail($email, 'Login');
                $data = $this->mcrypt->GetCookie();

                redirect('../beranda');
            }
        }
    }
    
    public function IsLogin() {
        $dbu = $this->load->database('user', TRUE);
        
        $data = $this->mcrypt->GetCookie();
        $query = $dbu->get_where('users', array('email' => $data['ssoemail'], 'active' => 1));
        
        if($query->num_rows() > 0) {
            $row = $query->row();
            return $this->bcrypt->check_password($data['ssopass'], $row->password);
        } else return $this->IsLoginLB($data);
    }
    
    public function IsLoginLB($data) {
        $dat = $this->GetDataDetail(array('email', 'password'), array('email', 'password'), 'Ms_Pegawai', null, array('email' => $data['ssoemail'], 'active' => 1));

        if(!empty($dat['email'])) return $this->bcrypt->check_password($data['ssopass'], $dat['password']);
        
        return false;
    }
    
    public function RouteURL(){
        $this->RouteURLLogin();

        if (!$this->msession->IsSession()) $this->msession->CreateSession();

        $this->mberanda->CheckValidSession(); 
    }
    
    public function RouteURLBeranda() {
        $dbu = $this->load->database('user', TRUE);        
        $data = $this->mcrypt->GetCookie();

        $query = $dbu->query("SELECT password 
            FROM users 
            WHERE email='".$data['ssoemail']."'");
        
        if($query->num_rows() < 1) $query = $this->GetData(array('email', 'password'), 'Ms_Pegawai', null, array('email' => $data['ssoemail'], 'active' => 1));

        if($query->num_rows() > 0) {
            $row = $query->row();
            if ($this->bcrypt->check_password($data['ssopass'], $row->password)) {
                $sql = $this->db->query("SELECT idPegawai 
                    FROM Ms_Pegawai 
                    WHERE email='".$data['ssoemail']."' AND 
                    tipe IN ('Dosen', 'DT')");
                
                return $sql->num_rows() > 0;
            }
        }
        
        return false;
    }
    
    public function RouteURLLogin() {
        if (!$this->IsLogin()){
            redirect('../login');
        }

        if (!$this->msession->IsSession()) $this->msession->CreateSession();
    }
    
    public function RouteURLLogout() {
        if ($this->IsLogin()){
            redirect('../beranda');
        }
    } 
}