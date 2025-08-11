<?php
class mcrypt extends CI_Model {
    public $PASS = "!s50pNm";
    
    public function SetCookie($name, $val) {
        set_cookie($name, $val, 7200);        
    }
    
    public function GetCookie() {
        $data['ssoemail'] = get_cookie('ssoemail', true);
        $data['ssopass'] = $this->Decrypt(get_cookie('ssopass', true));
        
        return $data;        
    }

    public function GetEmailCookie() {
        return get_cookie('ssoemail', true);      
    }
    
    public function DestroyCookie() {
        $this->mlog->SetLog('Logout');
        
        delete_cookie('ssoemail');
        delete_cookie('ssopass');

        $this->session->sess_destroy();       
    }
    
    public function Encrypt($data) {
        $salt = substr(md5(mt_rand(), true), 8);

        $key = md5($this->PASS . $salt, true);
        $iv  = md5($key . $this->PASS . $salt, true);

        $ct = mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key, $data, MCRYPT_MODE_CBC, $iv);

        return base64_encode('Salted__' . $salt . $ct);
    }

    function Decrypt($data) {
        $data = base64_decode($data);
        $salt = substr($data, 8, 8);
        $ct   = substr($data, 16);

        $key = md5($this->PASS . $salt, true);
        $iv  = md5($key . $this->PASS . $salt, true);

        $pt = mcrypt_decrypt(MCRYPT_RIJNDAEL_128, $key, $ct, MCRYPT_MODE_CBC, $iv);

        return $pt;
    }
}

