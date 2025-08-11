<?php
class mfile extends CI_Model {    
    public function UploadFile($fileUpload,$fileName,$path,$ext,$size,$urlName) {
        $config['upload_path'] = $path;
        $config['file_name'] = $fileName;
        $config['allowed_types'] = $ext;
        $config['overwrite'] = TRUE;
        $config['max_size'] = $size.'KB';

        $this->load->library('upload', $config);
        $upload = $this->upload->do_upload($fileUpload);
        if (!$upload) {
            $this->load->model("mmessage");
            $this->mmessage->SetFailMessage($this->upload->display_errors());
            redirect('../'.$urlName);
        }
        
        return $upload;
    }   
    
    public function GetDirName() {
        date_default_timezone_set("Asia/Jakarta");
        return date('YmdHis').rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9);
    }
    
    public function GetFileName($extFile) {
        date_default_timezone_set("Asia/Jakarta");
        return date('YmdHis').".".$extFile;
    }

    public function CreateDirectory($dir) {
        if (!is_dir($dir)) mkdir($dir);
    }

    function RemoveDirectory($dir) {
        foreach(glob("{$dir}/*") as $file) {
            if(is_dir($file)) { 
                $this->RemoveDirectory($file);
            } else {
                unlink($file);
            }
        }
        rmdir($dir);
    }

    function GetFileLists($dir) {
        $data = array();
        $i = 0;
        foreach(glob("{$dir}/*") as $file) {
            if(!is_dir($file)) { 
                $data[$i] = str_replace($dir.'/', '', $file);
                $i++;
            }
        }

        return $data;
    }
}