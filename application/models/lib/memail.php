<?php
class memail extends mmaster {
    public function SendEmail($from, $name, $to, $subject, $message) {
        $config = Array(
            'protocol' => 'smtp',
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_user' => 'upti@pnm.ac.id',
            'smtp_pass' => 'kveiwjxsbyzasgfx',
            'charset'   => 'iso-8859-1'
        );

        $this->load->library('email', $config);
        $this->email->set_newline("\r\n");
 
        $this->email->from($from, $name); 
        $this->email->to($to);
        $this->email->subject($subject);
        $this->email->message($message);
        $this->email->set_mailtype('html');

        return $this->email->send();
    }
}