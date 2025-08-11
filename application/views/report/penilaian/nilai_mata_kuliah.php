<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Laporan Nilai</title>
    <style type="text/css">
    
        @page 
        {
            /*size: auto;   /* auto is the initial value */
            margin: 0mm;  /* this affects the margin in the printer settings */
        }

        body {
            background-color: #fff;
            font: 11px normal Helvetica, Arial, sans-serif;
            margin: 5mm 10mm 5mm 10mm;
        }
        table {
            border-collapse: collapse;
            border-spacing: 0px;
        }

    </style>
</head>
<body>
    <div>
        <?php
        $this->load->view('report/template/header');
        $idSemester = $this->session->userdata('sessionIDPeriode');
        $temp = explode(' ', $idSemester);
        $semester = strtoupper($temp[1].' '.$temp[0]);
        /*$semester = "GANJIL ".  str_replace('/', '-', $temp[1]);
        if ($temp[0] == 'II') {
             $semester = "GENAP ".  str_replace('/', '-', $temp[1]);
        }*/
        ?>
        <table width="60%" align="center" style="font-size: 13px;">
            <tr>
                <th style="text-align: left;">SEMESTER/TAHUN</th>
                <th>:</th>
                <th style="text-align: left;"><?php echo $semester; ?></th>
            </tr>
            <tr>
                <th style="text-align: left;">PROGRAM STUDI</th>
                <th>:</th>
                <th style="text-align: left;"><?php echo strtoupper($this->session->userdata('sessionNamaProdi')); ?></th>
            </tr>
            <tr>
                <th style="text-align: left;">KELAS</th>
                <th>:</th>
                <th style="text-align: left;"><?php echo substr($this->session->userdata('sessionIDKelas'), -2); ?></th>
            </tr>
        </table>
        <?php
        $kontrak = $this->mpenilaian->KONTRAK;
        $dat = $this->mkontrak_kuliah->GetDataDetailKontrakKuliah($this->session->userdata('sessionIDKurikulum'));
        ?>
        <table style="margin-top: 10px; width: 100%;">
            <tr bgcolor="#99ffff">
                <td colspan="3" style="font-weight: bold; padding-left: 5px; border: solid thin;">MATA KULIAH : <br><?php echo strtoupper($this->session->userdata('sessionNamaMK')); ?></td>
                <td colspan="8" style="font-weight: bold; padding-left: 5px; border: solid thin;">DOSEN : <br><?php echo strtoupper($this->session->userdata('sessionName')); ?></td>
            </tr>
            <tr bgcolor="#99ffff">
                <td rowspan="3" style="font-weight: bold; padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">No.</td>
                <td rowspan="3" style="font-weight: bold; text-align: center; border: solid thin;">NIM</td>
                <td rowspan="3" style="font-weight: bold; text-align: center; border: solid thin;">NAMA</td>
                <td colspan="4" style="font-weight: bold; text-align: center; border: solid thin;">NILAI TENGAH SEMESTER</td>
                <td colspan="4" style="font-weight: bold; text-align: center; border: solid thin;">NILAI AKHIR SEMESTER</td>
            </tr>
            <tr bgcolor="#99ffff">
                <td rowspan="2" style="font-weight: bold; text-align: center; border: solid thin;">NRT1</td>
                <td rowspan="2" style="font-weight: bold; text-align: center; border: solid thin;">NUTS</td>
                <td colspan="2" style="font-weight: bold; text-align: center; border: solid thin;">NILAI</td>
                <td rowspan="2" style="font-weight: bold; text-align: center; border: solid thin;">NRT2</td>
                <td rowspan="2" style="font-weight: bold; text-align: center; border: solid thin;">NUAS</td>
                <td colspan="2" style="font-weight: bold; text-align: center; border: solid thin;">NILAI</td>
            </tr>
            <tr bgcolor="#99ffff">
                <td style="font-weight: bold; text-align: center; border: solid thin;">ANGKA</td>
                <td style="font-weight: bold; text-align: center; border: solid thin;">HURUF</td>
                <td style="font-weight: bold; text-align: center; border: solid thin;">ANGKA</td>
                <td style="font-weight: bold; text-align: center; border: solid thin;">HURUF</td>
            </tr>
            <?php 
            $no = 1;
            foreach ($query->result() as $row) {
                $col = "";
                if ($row->nilaiHuruf == 'D') $col = "bgcolor='yellow'";
                if ($row->nilaiHuruf == 'E') $col = "bgcolor='orange'";
                echo "<tr ".$col.">
                    <td style='width: 4%; text-align: center; border: solid thin;'>".$no.".</td>
                    <td style='width: 10%; padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;'>".$row->npm."</td>
                    <td style='width: 30%; padding-left: 5px; border: solid thin;'>".$row->namaMahasiswa."</td>
                    <td style='text-align: center; border: solid thin;'>".number_format($row->nrt1, 2, ',', '.')."</td>
                    <td style='text-align: center; border: solid thin;'>".number_format($row->uts, 2, ',', '.')."</td>
                    <td style='text-align: center; border: solid thin;'>".number_format($row->nts, 2, ',', '.')."</td>
                    <td style='font-weight: bold; text-align: center; border: solid thin;'>".$this->mpenilaian->GetNilaiHuruf($row->nts)."</td>
                    <td style='text-align: center; border: solid thin;'>".number_format($row->nrt2, 2, ',', '.')."</td>
                    <td style='text-align: center; border: solid thin;'>".number_format($row->uas, 2, ',', '.')."</td>
                    <td style='text-align: center; border: solid thin;'>".number_format($row->nilaiAkhir, 2, ',', '.')."</td>
                    <td style='font-weight: bold; text-align: center; border: solid thin;'>".$row->nilaiHuruf."</td>
                </tr>";
                $no++;
            }
            ?>
        </table>
        <table style="margin-top: 10px;" width="100%">
            <tr>
                <td valign="top" style="font-size: 11px; width: 55%">
                    <b>Keterangan:</b><br>
                    - <b>NRT1</b> adalah Nilai Rata-rata Tugas sebelum UTS<br>
                    - <b>NRT2</b> adalah Nilai Rata-rata Tugas setelah UTS<br>
                    - <b>NUTS</b> adalah Nilai UTS<br>
                    - <b>NUAS</b> adalah Nilai UAS<br>
                </td>
                <td valign="top" style="font-size: 11px;">
                    <b>Konversi Nilai:</b><br>
                    <table>
                        <tr>
                            <td rowspan="2" style="font-weight: bold; padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">
                                Nilai Angka
                            </td>
                            <td colspan="3" style="font-weight: bold; text-align: center; border: solid thin;">
                                Nilai Mutu
                            </td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold; padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">
                                Nilai Huruf
                            </td>
                            <td style="font-weight: bold; padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">
                                Nilai Setara
                            </td>
                            <td style="font-weight: bold; padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">
                                Kualifikasi
                            </td>
                        </tr>
                        <tr>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">
                                82 &lt; N &lt; 100</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">
                                A</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">
                                4.0</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">
                                Sangat Baik</td>
                        </tr>
                        <tr>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">75 &lt; N <u>&lt;</u> 82</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">AB</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">3.5</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">Lebih dari Baik</td>
                        </tr>
                        <tr>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">67 &lt; N <u>&lt;</u> 75</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">B</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">3.0</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">Baik</td>
                        </tr>
                        <tr>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">59 &lt; N <u>&lt;</u> 67</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">BC</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">2.5</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">Lebih dari Cukup</td>
                        </tr>
                        <tr>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">49 &lt; N <u>&lt;</u> 59</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">C</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">2.0</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">Cukup</td>
                        </tr>
                        <tr>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">39 &lt; N <u>&lt;</u> 49</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">D</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">1.0</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">Kurang</td>
                        </tr>
                        <tr>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">0 &lt; N <u>&lt;</u> 39</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">E</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">0.0</td>
                            <td style="padding-left: 5px; padding-right: 5px; text-align: center; border: solid thin;">Gagal</td>
                        </tr>
                    </table>
                    <table width="100%" style="margin-top: 10px;">
                        <tr>
                            <td width="30%"></td>
                            <td width="70%" style="font-size: 12px;">
                                Madiun, <?php echo $this->mtanggal->ChangeDateFormatShow(date('Y-m-d')); ?><br>
                                Pengajar<br>
                                <br>
                                <br>
                                <b><u><?php echo $this->session->userdata('sessionName'); ?></u><br>
                                NIDN : <?php echo $this->session->userdata('sessionNIDN'); ?></b>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>