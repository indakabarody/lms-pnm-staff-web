<style type="text/css">
  th {
    text-align: center;
  }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-color panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Daftar Presensi</h3>
            </div>
            <div class="panel-body">
              <div class="alert alert-info" style="color: blue;">
                Menu ini digunakan untuk melihat daftar <b>presensi</b> mahasiswa yang mengikuti mata kuliah  
                <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b> kelas <b><?php echo substr($this->session->userdata('sessionIDKelas'), -2); ?></b>. Nilai ini merupakan salah satu komponen dari nilai <b>partisipasi</b>.
              </div>
              <table id="datatable" class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">NPM</th>
                    <th rowspan="2">Nama Mahasiswa</th>
                    <th rowspan="2">Hadir</th>
                    <th colspan="3">Ketidakhadiran</th>
                    <th rowspan="2">Total</th>
                    <th rowspan="2">Nilai</th>
                  </tr>
                  <tr>
                    <th>Alpha</th>
                    <th>Ijin</th>
                    <th>Sakit</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                foreach ($query->result() as $row) {
                  $pre = $this->mdaftar_presensi->GetDataDaftarPresensi($row->npm);
                  echo "<tr>
                    <td style='text-align: center;'>".$no."</td>
                    <td style='text-align: center;'>".$row->npm."</td>
                    <td>".$row->namaMahasiswa."</td>
                    <td style='text-align: center;'>".$pre['H']."</td>
                    <td style='text-align: center;'>".$pre['A']."</td>
                    <td style='text-align: center;'>".$pre['I']."</td>
                    <td style='text-align: center;'>".$pre['S']."</td>
                    <td style='text-align: center;'>".$pre['T']."</td>
                    <td style='text-align: center;'>".$pre['N']."</td>
                  </tr>";
                  $no++;
                }
                ?>
                </tbody>
              </table>
              <a href='<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/download"; ?>' target='_blank' class="btn btn-primary waves-effect waves-light" style="float: right; margin-right: 10px;" title="Download Nilai Presensi"><i class="fa fa-cloud-download"></i> Download Nilai Presensi</a>
            </div>
        </div>
    </div>
</div>