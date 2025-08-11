<?php
class mrps extends mmaster {
    public $DIR = "./assets/files/rps/";

    public function UploadRPS() {
    	$this->mmessage->SetFailMessage("File RPS gagal diupload.");
    	if ($this->UploadOtherFile('file', $this->DIR, 'pdf', '10240', null, $this->session->userdata('sessionIDKurikulum'))) $this->mmessage->SetSuccessMessage("File RPS berhasil diupload.");

    	redirect('../'.$this->uri->segment(1).'/'.$this->uri->segment(2));
    }
}