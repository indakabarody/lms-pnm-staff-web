<?php
class mdaftar_presensi extends mmaster {
    public $MENU = "Daftar Presensi";
    public $TABLE = "Tr_Presensi";
    public $ID = "idTrPresensi";

    public function GetDataDaftarPresensi($npm) {
    	$data['H'] = 0; $data['A'] = 0; $data['I'] = 0; $data['S'] = 0; $data['T'] = 0; $data['N'] = 0;
        $query = $this->GetData(array('*'), $this->TABLE, null, array('idPengajaran' => $this->session->userdata('sessionIDPengajaran'), 'npm' => $npm));
        foreach ($query->result() as $row) {
        	if ($row->keterangan == 'H') $data['H']++;
        	else if ($row->keterangan == 'A') $data['A']++;
        	else if ($row->keterangan == 'I') $data['I']++;
        	else if ($row->keterangan == 'S') $data['S']++;

        	$data['T']++;
        }

        if ($data['T'] > 0) $data['N'] = $data['H'] / $data['T'] * 100;
        $data['N'] = number_format( $data['N'], 2, ',', '.');

        return $data;
    }

    public function Download() {
        $query = $this->mmahasiswa->GetDataMahasiswa();

        $data[0] = array('No' => 'No', 'NPM' => 'NPM', 'Nama Mahasiswa' => 'Nama Mahasiswa', 'Hadir' => 'Hadir', 'Alpha' => 'Alpha', 'Ijin' => 'Ijin', 'Sakit' => 'Sakit', 'Total' => 'Total', 'Nilai' => 'Nilai');
        
        $i = 2;
        foreach ($query->result() as $row) {
            $pre = $this->GetDataDaftarPresensi($row->npm);
            $data[$i-1] = array('No' => ($i - 1), 'NPM' => $row->npm, 'Nama Mahasiswa' => $row->namaMahasiswa);
            $ord = 68;

            $data[$i-1]['Hadir'] = $pre['H'];
            $data[$i-1]['Alpha'] = $pre['A'];
            $data[$i-1]['Ijin'] = $pre['I'];
            $data[$i-1]['Sakit'] = $pre['S'];
            $data[$i-1]['Total'] = $pre['T'];
            $data[$i-1]['Nilai'] = str_replace(',', '.', $pre['N']);

            $i++; 
        }

        $this->SetDataExcelArray($data, $this->session->userdata('sessionNamaMK').' '.substr($this->session->userdata('sessionIDKelas'), -2).'_Daftar_Presensi.xls');
    }
}