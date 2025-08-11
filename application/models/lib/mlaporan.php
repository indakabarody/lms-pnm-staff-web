<?php
class mlaporan extends mmaster {
    public function Cetak($input, $data, $output, $size = 'A4', $pos = 'portrait') {
        $this->load->view($input, $data);
        $html = $this->output->get_output();
        
        $this->load->library('dompdf_gen');
        
        $this->dompdf->load_html($html);
        $this->dompdf->set_paper($size, $pos);
        $this->dompdf->render();
        $this->dompdf->stream($output.'.pdf',array('Attachment'=>0));
    }
}