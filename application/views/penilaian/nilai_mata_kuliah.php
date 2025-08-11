<script type="text/javascript">
  var mhs = <?php echo json_encode($query->result()); ?>;
  function GetNextNPM(npm) {
    for (var i = 0; i < mhs.length; i++) {
        if (mhs[i]['npm'] == npm && i < mhs.length-1) return mhs[i+1]['npm'];
    }
    return 0;
  }

  $(document).ready(function() {
    $('input').on('click', function () {
        $('#' + this.id).select();
    });

    $(window).keydown(function(event){
      if(event.keyCode == 13) {
        var str = $(event.target).attr('id');
        var comp = ['presensi', 'partisipasi', 'tugas', 'quis', 'keaktifan', 'laporan', 'seminar', 'nilaiIndustri', 'presentasi', 'unjukKerja', 'tugasAkhir', 'hasilPraktek', 'kualitasPrestasiKerja', 'kedisiplinanKetaatan', 'tanggungJawab', 'kejujuran', 'kreatifInisiatif', 'kerapianKesopanan', 'uts', 'uas', 'nilaiAkhir', 'nrt1', 'nrt2'];
        for (var i = 1; i <= 21; i++) {
          var ipt = str.substring(0, i);
          var count = comp.indexOf(ipt);
          if (count >= 0) break;
        }

        var id = parseInt(str.replace(ipt, ""));
        id = GetNextNPM(id);
        id = ipt+id;
        $('#' + id).focus();
        $('#' + id).select();
        event.preventDefault();
        return false;
      }
    });
    
  });
</script>
<style type="text/css">
  th {
    text-align: center;
    vertical-align: middle;
  }
</style>
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-color panel-primary">
      <div class="panel-heading">
        <h3 class="panel-title">Nilai Mata Kuliah</h3>
      </div>
      <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
        <?php
          $dat = $this->mkontrak_kuliah->GetDataDetailKontrakKuliah($this->session->userdata('sessionIDKurikulum'));
          $kontrak = $this->mpenilaian->KONTRAK;
          if ($this->session->userdata('sessionJenisMK') == 'Teori') { 
            $nts = "((<b>NRT1</b> x 30) + (<b>NUTS</b> x 30)) / 60";
            $nas = "((<b>NRT2</b> x 30) + (<b>NTS</b> x 30) + (<b>NUAS</b> x 40)) / 100"; 
          } else { 
            $nts = "((<b>NRT1</b> x 50) + (<b>NUTS</b> x 20)) / 70";
            $nas = "((<b>NRT2</b> x 50) + (<b>NTS</b> x 20) + (<b>NUAS</b> x 30)) / 100"; 
          }
        ?>
          Menu ini digunakan untuk mengelola nilai keseluruhan pada mata kuliah 
          <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b> kelas <b><?php echo substr($this->session->userdata('sessionIDKelas'), -2); ?></b>.<br>
          <b>Keterangan:</b><br>
          <b>NTS</b> = <?php echo $nts; ?><br>
          <b>NAS</b> = <?php echo $nas; ?><br>
          - <b>NRT1</b> adalah Nilai Rata-rata Tugas dan partisipasi sebelum UTS<br>
          - <b>NRT2</b> adalah Nilai Rata-rata Tugas dan partisipasi setelah UTS<br>
          - <b>NUTS</b> adalah Nilai UTS<br>
          - <b>NUAS</b> adalah Nilai UAS<br>
          - <b>NTS</b> adalah Nilai Tengah Semester<br>
          - <b>NAS</b> adalah Nilai Akhir Semester<br>
          <?php
          $yud = $this->mpenilaian->GetDataDetailTrYudisium();
          $tgl = explode(' ', substr($yud['batasKirimNilaiMid'], 0, 19));
          if (!empty($yud['batasKirimNilaiMid'])) echo "<font color='purple'>- Batas akhir pengiriman <b>Nilai Tengah Semester</b> ke SIAKAD adalah tanggal <b>".$this->mtanggal->ChangeDateFormatShow($tgl[0])."</b> jam <b>".$tgl[1]."</b></font><br>";
          $tgl = explode(' ', substr($yud['batasKirimNilaiAkhir'], 0, 19));
          if (!empty($yud['batasKirimNilaiAkhir'])) echo "<font color='purple'>- Batas akhir pengiriman <b>Nilai Akhir Semester</b> ke SIAKAD adalah tanggal <b>".$this->mtanggal->ChangeDateFormatShow($tgl[0])."</b> jam <b>".$tgl[1]."</b></font>";
          ?>
        </div>
        <div class="">
          <form action="<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/save"; ?>" method="post">
            <table id="" class="table table-striped table-bordered">
              <thead>
                <tr>
                  <th rowspan="3" style="vertical-align: middle;">No</th>
                  <th rowspan="3" style="vertical-align: middle;">NPM</th>
                  <th rowspan="3" style="vertical-align: middle;">Nama Mahasiswa</th>
                  <th colspan="4">Nilai Tengah Semester</th>
                  <th colspan="4">Nilai Akhir Semester</th>
                </tr>
                <tr>
                  <th rowspan="2" style="vertical-align: middle;">NRT1</th>
                  <th rowspan="2" style="vertical-align: middle;">NUTS</th>
                  <th colspan="2">Nilai</th>
                  <th rowspan="2" style="vertical-align: middle;">NRT2</th>
                  <th rowspan="2" style="vertical-align: middle;">NUAS</th>
                  <th colspan="2">Nilai</th>
                </tr>
                <tr>
                  <th>Angka</th>
                  <th>Huruf</th>
                  <th>Angka</th>
                  <th>Huruf</th>
                </tr>
              </thead>
              <tbody>
              <?php
              $no = 1;
              $id = "";
              foreach ($query->result() as $row) {
                if (!empty($id) && $id == $row->npm) $this->mpenilaian->DeleteTrNilai($row->idTrNilai);
                else $id = $row->npm;

                echo "<tr>
                  <td style='text-align: center;'>".$no."</td>
                  <td style='text-align: center;'>".$row->npm."</td>
                  <td>".$row->namaMahasiswa."</td>

                  <td style='text-align: center;'><input type='number' id='nrt1".$row->npm."' name='nrt1".$row->npm."' value='".$row->nrt1."' min='0' max='100' step='0.01' style='text-align: right; width: 60px;' required></td>
                  <td style='text-align: center;'><input type='number' id='uts".$row->npm."' name='uts".$row->npm."' value='".$row->uts."' min='0' max='100' step='0.01' style='text-align: right; width: 60px;' required></td>
                  <td style='text-align: center;'>".number_format($row->nts, 2, ',', '.')."</td>
                  <td style='text-align: center;'>".$this->mpenilaian->GetNilaiHuruf($row->nts)."</td>

                  <td style='text-align: center;'><input type='number' id='nrt2".$row->npm."' name='nrt2".$row->npm."' value='".$row->nrt2."' min='0' max='100' step='0.01' style='text-align: right; width: 60px;' required></td>
                  <td style='text-align: center;'><input type='number' id='uas".$row->npm."' name='uas".$row->npm."' value='".$row->uas."' min='0' max='100' step='0.01' style='text-align: right; width: 60px;' required></td>
                  <td style='text-align: center;'>".number_format($row->nilaiAkhir, 2, ',', '.')."</td>
                  <td style='text-align: center;'>".$row->nilaiHuruf."</td>
                </tr>";
                $no++;
              }
              echo "<tr>
                <td colspan='3'></td>
                <td style='text-align: center;'><button type='submit' class='btn btn-primary waves-effect waves-light' name='submit' value='nrt1' title='Simpan Nilai Rata-rata Tugas 1'><i class='fa fa-save'></i></button></td>
                <td style='text-align: center;'><button type='submit' class='btn btn-primary waves-effect waves-light' name='submit' value='uts' title='Simpan Nilai UTS'><i class='fa fa-save'></i></button></td>
                <td colspan='2'></td>
                <td style='text-align: center;'><button type='submit' class='btn btn-primary waves-effect waves-light' name='submit' value='nrt2' title='Simpan Nilai Rata-rata Tugas 2'><i class='fa fa-save'></i></button></td>
                <td style='text-align: center;'><button type='submit' class='btn btn-primary waves-effect waves-light' name='submit' value='uas' title='Simpan Nilai UAS'><i class='fa fa-save'></i></button></td>
                <td colspan='2'></td>
              </tr>";
              ?>
              </tbody>
            </table>
          </form>
          <button data-toggle='modal' data-target='#nas-modal' class="btn btn-success waves-effect waves-light" style="float: right;" title="Export Nilai Akhir ke SIAKAD"><i class="fa fa-paper-plane"></i> Export NAS ke SIAKAD</button>
          <button data-toggle='modal' data-target='#nts-modal' class="btn btn-info waves-effect waves-light" style="float: right; margin-right: 10px;" title="Export Nilai Akhir ke SIAKAD"><i class="fa fa-paper-plane"></i> Export NTS ke SIAKAD</button>
          <a href='<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/print"; ?>' target='_blank' class="btn btn-info waves-effect waves-light" style="float: right; margin-right: 10px;" title="Cetak Nilai Akhir"><i class="fa fa-print"></i> Cetak Nilai</a>
          <a href='<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/download"; ?>' target='_blank' class="btn btn-primary waves-effect waves-light" style="float: right; margin-right: 10px;" title="Download Nilai"><i class="fa fa-cloud-download"></i> Download Nilai</a>
          <button data-toggle='modal' data-target='#upload-modal' class="btn btn-primary waves-effect waves-light" style="float: right; margin-right: 10px;" title="Upload Nilai"><i class="fa fa-cloud-upload"></i> Upload Nilai</button>       
        </div>
      </div>
    </div>
  </div>
</div>
<div id="nas-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog"> 
    <div class="modal-content"> 
      <div class="modal-header"> 
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> 
        <h4 class="modal-title">Konfirmasi Export Nilai</h4> 
      </div> 
      <form action="<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/export_nas"; ?>" method="post" class="form-horizontal" role="form"> 
        <div class="modal-body">
          <p>Apakah anda yakin akan melakukan Export <b>Nilai Akhir Semester</b> ke Sistem Informasi Akademik?</p>
        </div> 
        <div class="modal-footer"> 
          <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">Tidak</button>
          <button type="submit" class="btn btn-primary waves-effect waves-light">Ya</button>
        </div> 
      </form>
    </div> 
  </div>
</div>
<div id="nts-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog"> 
    <div class="modal-content"> 
      <div class="modal-header"> 
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> 
        <h4 class="modal-title">Konfirmasi Export Nilai</h4> 
      </div> 
      <form action="<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/export_nts"; ?>" method="post" class="form-horizontal" role="form"> 
        <div class="modal-body">
          <p>Apakah anda yakin akan melakukan Export <b>Nilai Tengah Semester</b> ke Sistem Informasi Akademik?</p>
        </div> 
        <div class="modal-footer"> 
          <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">Tidak</button>
          <button type="submit" class="btn btn-primary waves-effect waves-light">Ya</button>
        </div> 
      </form>
    </div> 
  </div>
</div>
<div id="upload-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog"> 
    <div class="modal-content"> 
      <div class="modal-header"> 
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> 
        <h4 class="modal-title">Upload Nilai</h4> 
      </div> 
      <form action="<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/upload"; ?>" method="post" class="form-horizontal" role="form" enctype="multipart/form-data"> 
        <div class="modal-body">
          <div class="form-group">
            <label class="col-md-3 textrol-label">Pilih File</label>
            <div class="col-md-9 input-group" style="padding-left: 10px;">
              <input type="file" class="form-textrol" id="file" name="file" required>
              <p style="color: blue; margin-bottom: 0px;">Tipe file *.xls, ukuran maksimal 1MB.</p>
            </div>
          </div>
        </div> 
        <div class="modal-footer"> 
          <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary waves-effect waves-light">Upload</button>
        </div> 
      </form>
    </div> 
  </div>
</div>