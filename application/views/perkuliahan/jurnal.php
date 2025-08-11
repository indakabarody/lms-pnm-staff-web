<script src="<?php echo base_url()."assets/assets/js/".$this->uri->segment(1)."/".$this->uri->segment(2).".js?".date('YmdHis'); ?>"></script>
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
          <h3 class="panel-title">Jurnal</h3>
      </div>
      <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
          Menu ini digunakan untuk mengelola jurnal perkuliahan pada mata kuliah  
          <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b> kelas <b><?php echo substr($this->session->userdata('sessionIDKelas'), -2); ?></b> selama perkuliahan berlangsung. <br>
          Keterangan (<b>Pengisian Pelaksanaan</b>):<br>
          <b>S</b> = Sesuai<br>
          <b>TS</b> = Tidak Sesuai
        </div>
        <div class="table-responsive m-t-20">
          <table id="datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th style="vertical-align: middle;" rowspan="2" width="5%">Minggu Ke</th>
                <th style="vertical-align: middle;" rowspan="2" width="10%">Tanggal</th>
                <th style="vertical-align: middle;" rowspan="2">Topik Kajian/Materi</th>
                <th style="vertical-align: middle;" rowspan="2" width="5%">Pelak- sanaan</th>
                <th style="vertical-align: middle;" colspan="2" width="20%">Jadwal Pengganti</th>
                <th style="vertical-align: middle;" colspan="2" width="15%">Tanda Tangan</th>
                <th style="vertical-align: middle;" rowspan="2" width="5%">Materi</th>
                <th style="vertical-align: middle;" rowspan="2" width="5%">Aksi</th>
              </tr>
              <tr>
                <th style="vertical-align: middle;" width="10%">Tanggal</th>
                <th style="vertical-align: middle;">Pelak- sanaan</th>
                <th style="vertical-align: middle;">Dosen</th>
                <th style="vertical-align: middle;">Maha- siswa</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            foreach ($query->result() as $row) {
              $pel['pel'] = null; $pel['gan'] = null;
              if (!empty($row->pelaksanaan)) {
                $pel['pel'] = $this->mjurnal->GetStatuspelaksanaan($row->pelaksanaan); $pel['gan'] = null;
                if ($row->tanggal != $row->tanggalGanti && !empty($row->tanggalGanti)) {
                  $pel['pel'] = null; $pel['gan'] = $this->mjurnal->GetStatuspelaksanaan($row->pelaksanaan);
                }
              }

              $dir = $this->mjurnal->DIR.$row->idPengajaran."/".$row->dir;
              $files = $this->mfile->GetFileLists($dir);
              echo "<script>var dat".$no."=".json_encode($row).";</script>";
              echo "<tr>
                <td style='text-align: center;'>".$no."</td>
                <td style='text-align: center;'>".$this->mtanggal->ChangeDateFormat($row->tanggal)."</td>
                <td>".$row->materi."</td>
                <td align='center'>".$pel['pel']."</td>
                <td style='text-align: center;'>".$this->mtanggal->ChangeDateFormat($row->tanggalGanti)."</td>
                <td align='center'>".$pel['gan']."</td>
                <td align='center'>".$this->mjurnal->GetStatusTandaTanganDosen($row->pelaksanaan)."</td>
                <td align='center'>".$this->mjurnal->GetStatusTandaTanganMahasiswa($row->pelaksanaan, $row->npm)."</td>
                <td align='center'>".count($files)."</td>
                <td style='text-align: center;'>
                  <a href='".base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/materi?id=".$row->idTrJurnal."' class='btn btn-primary btn-xs' title='Kelola materi'><i class='fa fa-file-text-o'></i></a> 
                  <a class='btn btn-success btn-xs' data-toggle='modal' data-target='#con-close-modal' onclick=\"SetInput(dat".$no.")\" title='Ubah data'><i class='fa fa-edit'></i></a></a>
                </td>
              </tr>";
              $no++;
            }
            ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="con-close-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog"> 
    <div class="modal-content"> 
      <div class="modal-header"> 
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> 
        <h4 class="modal-title"><div id="formTitle"></div></h4> 
      </div> 
      <form action="<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/save"; ?>" method="post" class="form-horizontal" role="form"> 
        <div class="modal-body"> 
          <input type="hidden" id="id" name="id">
          <div class="form-group">
            <label class="col-md-3 control-label">Minggu Ke</label>
            <div class="col-md-2 input-group" style="padding-left: 10px;">
              <input type="text" class="form-control" style="text-align: right;" id="minggu" name="minggu" min="1" readonly>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Tanggal Pelaksanaan</label>
            <div class="col-md-4 input-group" style="padding-left: 10px;">
              <input type="text" class="form-control" id="datepicker-autoclose" name="tanggal" readonly required>
              <span class="input-group-addon bg-custom b-0 text-white"><i class="icon-calender"></i></span>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Topik Kajian/ Materi</label>
            <div class="col-md-9">
              <textarea class="form-control" rows="2" style="resize: none;" id="materi" name="materi" readonly></textarea>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Pelaksanaan</label>
            <div class="col-md-4">
              <select class="form-control" id="pelaksanaan" name="pelaksanaan">
              <?php
              $opt = array('' => '-', 'S' => 'Sesuai', 'TS' => 'Tidak Sesuai');
              foreach($opt as $key => $val) echo "<option value='".$key."'>".$val."</option>";
              ?>
              </select>
            </div>
          </div>
        </div> 
        <div class="modal-footer"> 
          <button type="button" class="btn waves-effect" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
        </div> 
      </form>
    </div> 
  </div>
</div>