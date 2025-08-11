<?php
class mmessage extends CI_Model {    
    public function SetSuccessMessage($message){
        $this->session->set_flashdata("message", "<div id='message' class='alert alert-success'><strong>Sukses!</strong> ".$message."</div>");
    }
    
    public function SetFailMessage($message){
        $this->session->set_flashdata("message", "<div id='message' class='alert alert-danger'><strong>Gagal!</strong> ".$message."</div>");
    }
    
}