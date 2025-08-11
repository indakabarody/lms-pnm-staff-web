<?php
class mtanggal extends CI_Model {    
    public function GetHariByInitialDay($day) {
        $hari = array(
            "Mon"   =>  "Senin",
            "Tue"   =>  "Selasa",
            "Wed"   =>  "Rabu",
            "Thu"   =>  "Kamis",
            "Fri"   =>  "Jumat",
            "Sat"   =>  "Sabtu",
            "Sun"   =>  "Minggu"
        );
        
        return $hari[$day];
    }
    
    public function GetBulanByInitialMonth($month) {
        $month = $month * 1 - 1;
        $bulan = array("Januari","Pebruari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","Nopember","Desember");
        
        return $bulan[$month];
    }
    
    public function GetDateFormatShow($date) {
        $temp = explode("-", $date);
        
        return $temp[2]."-".$temp[1]."-".$temp[0];
    }
    
    public function GetDateSQLFormat($date) {
        $temp = explode("-", $date);
        
        return $temp[2]."-".$temp[1]."-".$temp[0];
    }
    
    public function ChangeDateFormat($date) {
        if (empty($date)) return "";
        $temp = explode("-", $date);
        
        return $temp[2]."-".$temp[1]."-".$temp[0];
    }
    
    public function ChangeTimeFormat($time) {
        $temp = explode(':', $time);
        $ap = ": AM";
        if ($temp[0] >= 12) {
            if ($temp[1] > 0) {
                $temp[0] -= 12;
                $ap = ": PM";
            }
        }

        return $temp[0].":".$temp[1].$ap;
    }
    
    public function ChangeTimeFormatSQL($time, $ap) {
        $temp = explode(':', $time);
        if ($ap == 'AM') {
            if ($temp[0] == 12) $time = "00:".$temp[1];
        } else {
            $temp[0] += 12;
            $time = $temp[0].":".$temp[1];
            if ($temp[0] == 24) $time = "23:59";
        }

        return $time;
    }
    
    public function ChangeDateTimeFormat($datetime) {
        if (empty($datetime)) return "";
        $temp = explode(' ', $datetime);
        
        return $this->ChangeDateFormat($temp[0])." ".$this->ChangeTimeFormat($temp[1]);
    }
    
    public function ChangeDateTimeSQL($datetime) {
        if (empty($datetime)) return "";
        $temp = explode(' ', $datetime);
        $tem = explode('-', $temp[0]);
        
        return $tem[1]."/".$tem[0]."/".$tem[2]." ".$this->ChangeTimeFormatSQL($temp[1], $temp[2]);
    }
    
    public function ChangeDateFormatShow($date) {
        if (empty($date)) return "";
        $temp = explode("-", $date);
        
        return ($temp[2] *1)." ".$this->GetBulanByInitialMonth($temp[1])." ".$temp[0];
    }
}