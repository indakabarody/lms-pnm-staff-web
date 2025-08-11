<?php

class mcaptcha extends CI_Model {
    
    public function GenerateCaptcha(){ 
        $vals = array(
            'word' => $this->GenerateCode(),
            'img_path'  => './captcha/',
            'img_url'  => base_url().'captcha/',
            'img_width'  => '150',
            'img_height' => 30,
            'border' => 0, 
            'expiration' => 7200
        );
        $cap = create_captcha($vals);
        $this->session->set_userdata('secCode', $cap['word']);
        
        return $cap['image'];        
    }
    
    public function GenerateCode(){ 
        $min=0;
        $max=9;
        
        return rand($min,$max).rand($min,$max).rand($min,$max).rand($min,$max);        
    }
    
    public function IsValidCaptcha(){ 
        return ($this->input->post("captcha") == $this->session->userdata("secCode"));    
    }
   
}