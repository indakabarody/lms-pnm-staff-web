<style type="text/css">
  th {
    text-align: center;
  }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-color panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Nilai Lama</h3>
            </div>
            <div class="panel-body">
              <div class="alert alert-info" style="color: blue;">
                Menu ini digunakan untuk melihat nilai dari komponen mata kuliah yang dientry sebelumnya. Nilai tersebut dapat didownload melalui tombol <b>Download Nilai</b>.
              </div>
              <form action="<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2); ?>" method="post" class="form-horizontal" role="form" enctype="multipart/form-data"> 
                <div class="form-group">
                  <label class="col-md-3 textrol-label">Pilih Komponen Penilaian</label>
                  <div class="col-md-5">
                    <select class="form-control" id="par" name="par" required>
                      <option value="">Pilih komponen penilaian</option>
                    <?php
                    $komp = array('partisipasi' => 'Partisipasi', 'tugas' => 'Tugas', 'quis' => 'Quis', 'keaktifan' => 'Keaktifan', 'laporan' => 'Laporan', 'seminar' => 'Seminar', 'nilaiIndustri' => 'Nilai Industri', 'presentasi' => 'Presentasi', 'unjukKerja' => 'Unjuk Kerja', 'tugasAkhir' => 'Tugas Akhir', 'hasilPraktek' => 'Hasil Praktek', 'kualitasPrestasiKerja' => 'Kualitas/Prestasi Kerja', 'kedisiplinanKetaatan' => 'Kedisiplinan/Ketaatan', 'tanggungJawab' => 'Tanggung Jawab', 'kejujuran' => 'Kejujuran', 'kreatifInisiatif' => 'Kreatif/Inisiatif', 'kerapianKesopanan' => 'Kerapian/Kesopanan');
                    foreach ($komp as $key => $val) {
                      if ($par == $key) echo "<option value='".$key."' selected>".$val."</option>";
                      else echo "<option value='".$key."'>".$val."</option>";
                    }
                    ?>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 textrol-label"></label>
                  <div class="col-md-9">
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Tampilkan</button>
                  </div>
                </div>
              </form>
              <?php
              $no = 1;
              if (!empty($query)) {
                echo "<table id='datatable' class='table table-striped table-bordered'>
                <thead>
                  <tr>
                    <th>No</th>
                    <th>NPM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Nilai</th>
                  </tr>
                </thead>
                <tbody>";
                foreach ($query->result() as $row) {
                  echo "<tr>
                    <td style='text-align: center;'>".$no."</td>
                    <td style='text-align: center;'>".$row->npm."</td>
                    <td>".$row->namaMahasiswa."</td>
                    <td style='text-align: center;'>".$row->$par."</td>
                  </tr>";
                  $no++;
                }
                echo "</tbody>
                </table>
                <a href='".base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/download?par=".$par."' target='_blank' class='btn btn-primary waves-effect waves-light' style='float: right; margin-right: 10px;' title='Download Nilai'><i class='fa fa-cloud-download'></i> Download Nilai</a>";
              }
              ?>
            </div>
        </div>
    </div>
</div>