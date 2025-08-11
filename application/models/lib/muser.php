<?php
class muser extends CI_Model {
    public function GetDataUsers() {
        $dbu = $this->load->database('user', TRUE);
        return $dbu->query("SELECT * 
            FROM users");
    }
    public function GetDataUser() {
        return $this->db->query("SELECT * 
            FROM tbluser 
            WHERE levelUser='User'");
    }
    
    public function CheckValidInput(){ 
        $this->load->library('form_validation');
        $this->form_validation->set_rules('namaUser', 'Name of User', 'trim|required');
        $this->form_validation->set_rules('statusUser', 'Status of User', 'trim|required');

        if (!$this->form_validation->run()) {
            $this->mmessage->SetFailMessage("Data input tidak valid.");
            redirect('../user');
        }
    }
    
    public function Create() {
        $idUser = trim($this->input->post('userID'));
        if (empty($idUser)){
            $this->mmessage->SetFailMessage("Data user gagal ditambah.");
            if ($this->CreateDataUser()) {
                $this->mmessage->SetSuccessMessage("Data user berhasil ditambah.");
            }
        } else {
            $this->mmessage->SetFailMessage("Data user gagal diubah.");
            if ($this->UpdateDataUser($idUser)) {
                $this->mmessage->SetSuccessMessage("Data user berhasil diubah.");
            }
        }
        
        redirect('../user');
    }
    
    public function CreateDataUser() {
        $passwordUser = trim($this->input->post('passwordUser', true));

        if (empty($passwordUser)) {
            $this->mmessage->SetFailMessage("Password tidak boleh kosong.");
            return false;
        }

        $data = array(
            'namaUser'  => $this->input->post('namaUser', true),
            'passwordUser'  => MD5($passwordUser),
            'statusUser'  => $this->input->post( 'statusUser', true )
        );
        
        return $this->db->insert( 'tbluser', $data );
    }
    
    public function UpdateDataUser($idUser) {
        $passwordUser = trim($this->input->post('passwordUser', true));

        if (empty($passwordUser)) {
            $data = array(
                'namaUser'  => $this->input->post('namaUser', true),
                'statusUser'  => $this->input->post( 'statusUser', true )
            );
        } else {
            $data = array(
                'namaUser'  => $this->input->post('namaUser', true),
                'passwordUser'  => MD5($passwordUser),
                'statusUser'  => $this->input->post( 'statusUser', true )
            );
        }

        return $this->db->update( 'tbluser', $data, array( 'idUser' => $idUser ) );
    }
    
    public function DeleteDataUser() {
        $idUser = $this->input->get("id");
        $this->mmessage->SetFailMessage("Data user gagal dihapus.");
        if ($this->db->delete( 'tbluser', array( 'idUser' => $idUser ))) {
            $this->mmessage->SetSuccessMessage("Data user berhasil dihapus.");
        }
        
        redirect('../user');
    }
}