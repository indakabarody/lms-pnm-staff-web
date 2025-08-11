<?php
class mmaster extends CI_Model {
    public function __construct() {
        date_default_timezone_set ('Asia/Jakarta');
    }

    public function GetData($field, $table, $join = null, $cond = null, $short = null) {
        $column = "";
        for ($i = 0; $i < count($field); $i++) {
            if ($i < count($field) - 1) $column .= $field[$i].", ";
            else $column .= $field[$i];
        }

        $this->db->select($column);
        $this->db->from($table);

        if ($join != null) {
            foreach ($join as $key=>$val) $this->db->join($key, $val);
        }
        
        if ($cond != NULL) $this->db->where($cond);

        if ($short != null) {
            foreach ($short as $key=>$val) $this->db->order_by($key, $val);
        }

        return $this->db->get();
    }

    public function GetDataDetail($var, $field, $table, $join = null, $cond = null, $short = null) {
        $data = null;
        foreach ($var as $key=>$val) $data[$val] = "";

        $query = $this->GetData($field, $table, $join, $cond, $short);
        foreach ($query->result() as $row) {
            foreach ($var as $key=>$val) $data[$val] = $row->$val;
            break;
        }
        
        return $data;
    }

    public function GetDataDetailQuery($var, $query) {
        foreach ($query->result() as $row) {
            foreach ($var as $key=>$val) $data[$val] = $row->$val;
            break;
        }
        
        return $data;
    }

    public function GetDataDistinct($field, $table, $join = null, $cond = null, $short = null) {
        $this->db->distinct();
        $this->db->select($field);
        $this->db->from($table);

        if ($join != null) {
            foreach ($join as $key=>$val) $this->db->join($key, $val);
        }
        
        if ($cond != NULL) $this->db->where($cond);

        if ($short != null) {
            foreach ($short as $key=>$val) $this->db->order_by($key, $val);
        }
        
        return $this->db->get();
    }

    public function IsExist($field, $table, $join = null, $cond = null, $short = null) {
        $query = $this->GetData($field, $table, $join, $cond, $short);
        
        return ($query->num_rows() > 0);
    }
    
    public function CheckInput($data) { 
        $this->load->library('form_validation');
        
        foreach ($data as $key=>$val) $this->form_validation->set_rules($val, '', 'trim|required');

        if (!$this->form_validation->run()) {
            $this->mmessage->SetFailMessage("Data input tidak valid.");
            redirect("../".$this->uri->segment(1)."/".$this->uri->segment(2));
        }
    }
    
    public function CreateData($url, $menu, $idn, $idv, $table, $data) {        
        if (empty($idv)){
            $this->mmessage->SetFailMessage("Data ".$menu." gagal ditambah.");
            if ($this->Insert($menu, $idn, $table, $data)) $this->mmessage->SetSuccessMessage("Data ".$menu." berhasil ditambah.");
        } else {
            $this->mmessage->SetFailMessage("Data ".$menu." gagal diubah.");
            if ($this->Update($menu, $idn, $idv, $table, $data)) $this->mmessage->SetSuccessMessage("Data ".$menu." berhasil diubah.");
        }
        $url == null ? redirect("../".$this->uri->segment(1)."/".$this->uri->segment(2)) : redirect($url);
    }
    
    public function OnlyCreateData($menu, $idn, $idv, $table, $data) {
        if (empty($idv)) $this->Insert($menu, $idn, $table, $data);
        else $this->Update($menu, $idn, $idv, $table, $data);
    }
    
    public function Insert($menu, $idn, $table, $data) {
        if ($this->db->insert($table, $data)) {
            $key = empty($data[$idn]) ? $this->db->insert_id() : $data[$idn];

            $this->mlog->SetLog('Insert data '.$menu, $table, $data, $key);
            return true;
        }

        return false;        
    }
    
    public function Update($menu, $idn, $idv, $table, $data) {
        if ($this->db->update($table, $data, array($idn => $idv))) {
            $this->mlog->SetLog('Update data '.$menu, $table, $data, $idv);
            return true;
        }

        return false;
    }
    
    public function InsertUpdate($idn, $idv, $table, $data) {
        $query = $this->GetData(array($idn), $table, null, array($idn => $idv));

        if ($query->num_rows() < 1) $this->db->insert($table, $data);
        else $this->db->update($table, $data, array($idn => $idv));  
    }
    
    public function DeleteData($url, $menu, $idn, $idv, $table, $del = null) {
        $this->mmessage->SetFailMessage("Data ".$menu." gagal dihapus.");
        $data = $this->GetDataByID($idn, $idv, $table);
        if ($this->db->delete($table, array($idn => $idv))) {
            if ($del != null) unlink($del);$data = $this->GetDataByID($idn, $idv, $table);
            $this->mlog->SetLog('Delete data '.$menu, $table, $data, $idv);
            $this->mmessage->SetSuccessMessage("Data ".$menu." berhasil dihapus.");
        }
        
        $url == null ? redirect("../".$this->uri->segment(1)."/".$this->uri->segment(2)) : redirect($url);
    }
    
    public function Delete($menu, $idn, $idv, $table, $del = null) {
        $data = $this->GetDataByID($idn, $idv, $table);
        if ($this->db->delete($table, array($idn => $idv))) {
            if ($del != null) unlink($del);
            $this->mlog->SetLog('Delete data '.$menu, $table, $data, $idv);
            return true;
        }

        return false;
    }
    /*--------------------------------------------------------------------------------------------------------------------------*/
    public function GetDataByID($idn, $idv, $table) {
        return $this->GetData('*', $table, null, array($idn=>$idv))->row();
    }
    
    public function UploadFile($file, $dir, $ext, $size, $url = null, $del = null) {
        date_default_timezone_set("Asia/Jakarta");
        $url = ($url == null) ? "../".$this->uri->segment(1)."/".$this->uri->segment(2) : $url;
        
        if (!empty($_FILES[$file]['name'])) {
            $extension = pathinfo($_FILES[$file]['name'], PATHINFO_EXTENSION);
            $fileName = date('YmdHis').".".$extension;
            $this->mfile->UploadFile($file, $fileName, $dir, $ext, $size, $url);

            if ($del != null) unlink($del);
            return $fileName;          
        } else {        
            return null;
        }
    }
    
    public function UploadOtherFile($file, $dir, $ext, $size, $url = null, $fileName) {
        $url = ($url == null) ? $this->uri->segment(1)."/".$this->uri->segment(2) : $url;
        
        if (!empty($_FILES[$file]['name'])) {
            $this->mfile->UploadFile($file, $fileName, $dir, $ext, $size, $url);
            return true;          
        }

        return false;
    }

    public function GetDataExcel($file, $dat) {
        $this->load->library('excel');

        $objPHPExcel = PHPExcel_IOFactory::load($file);
        $cellCollection = $objPHPExcel->getActiveSheet()->getCellCollection();

        foreach ($cellCollection as $cell) {
            $column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
            $row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
            $dataValue = $objPHPExcel->getActiveSheet()->getCell($cell)->getCalculatedValue();

            if ($row == 1) {
                $header[$row][$column] = $dataValue;
            } else {
                $arrData[$row][$column] = $dataValue;
            }
        }

        $data = null;
        $i = 0;
        foreach ($arrData as $ind => $arr) {
            foreach ($arr as $key => $val) {
                $data[$dat[$key]][$i] = $val;
            }
            $i++;
        }

        return $data;
    }

    public function SetDataExcel($data, $fileName) {
        $this->load->library('excel');
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->setTitle('Sheet1');

        $dat = $this->GetDataExcelFormat($data);
        $this->excel->getActiveSheet()->fromArray($dat);
 
        header('Content-Type: application/vnd.ms-excel'); //mime type .xls
        //header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); //mime type .xlsx 
        header('Content-Disposition: attachment;filename="'.$fileName.'"'); //tell browser what's the file name 
        header('Cache-Control: max-age=0'); //no cache
                    
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
 
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5'); 

        $objWriter->save('php://output');
    }

    public function SetDataExcelArray($data, $fileName) {
        $this->load->library('excel');
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->setTitle('Sheet1');

        //$dat = $this->GetDataExcelFormat($data);
        $this->excel->getActiveSheet()->fromArray($data);
 
        header('Content-Type: application/vnd.ms-excel'); //mime type .xls
        //header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); //mime type .xlsx 
        header('Content-Disposition: attachment;filename="'.$fileName.'"'); //tell browser what's the file name 
        header('Cache-Control: max-age=0'); //no cache
                    
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
 
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5'); 

        $objWriter->save('php://output');
    }

    public function GetDataExcelFormat($dat) {
        $data = null;
        $i = 0;
        foreach ($dat->result_array() as $row) {
            foreach($row as $key => $val) $data[$i][$key] = $key;
            $i++;
            break;
        }

        foreach ($dat->result_array() as $row) {
            foreach($row as $key => $val) $data[$i][$key] = $val."";
            $i++;
        }

        return $data;
    }

    public function LoadPage($page, $data) {
        $this->load->view('header');
        $this->load->view($page, $data);
        $this->load->view('footer');
    }  
}