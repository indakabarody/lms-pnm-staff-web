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
          <h3 class="panel-title">Ujian Online</h3>
      </div>
      <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
          Menu ini digunakan untuk mengelola ujian online pada mata kuliah  
          <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b> kelas <b><?php echo substr($this->session->userdata('sessionIDKelas'), -2); ?></b> selama perkuliahan berlangsung.
        </div>
        <div style="text-align: right;">
          <button data-toggle='modal' data-target='#con-close-modal' class="btn btn-primary btn-xs" onclick="ResetInput()" title="Tambah tugas"><i class="ion-plus"></i> Tambah Ujian Online</button>
        </div>
        <div class="table-responsive m-t-20">
          <table id="datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th style="vertical-align: middle;" width="5%">No</th>
                <th style="vertical-align: middle;">Ujian</th>
                <th style="vertical-align: middle;" width="10%">Jenis</th>
                <th style="vertical-align: middle;" width="10%">Mulai</th>
                <th style="vertical-align: middle;" width="10%">Selesai</th>
                <th style="vertical-align: middle;" width="15%">Mode</th>
                <th style="vertical-align: middle;" width="5%">Status</th>
                <th style="vertical-align: middle;" width="10%">Aksi</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            foreach ($query->result() as $row) {
              echo "<script>var dat".$no."=".json_encode($row).";</script>";
              echo "<tr>
                <td style='text-align: center;'>".$no."</td>
                <td>".$row->namaUjian."</td>
                <td style='text-align: center;'>".$row->jenis."</td>
                <td style='text-align: center;'>".$this->mtanggal->ChangeDateTimeFormat($row->mulai)."</td>
                <td style='text-align: center;'>".$this->mtanggal->ChangeDateTimeFormat($row->selesai)."</td>
                <td align='center'>".$row->mode."</td>
                <td align='center'>".$row->status."</td>
                <td style='text-align: center;'>
                  <a href='".base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/nilai?id=".$row->idUjian."' class='btn btn-success btn-xs' title='Kelola nilai'><i class='fa fa-search'></i></a> 
                  <a href='".base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/soal?id=".$row->idUjian."' class='btn btn-primary btn-xs' title='Kelola soal'><i class='fa fa-file-text-o'></i></a> 
                  <a class='btn btn-success btn-xs' data-toggle='modal' data-target='#con-close-modal' onclick=\"SetInput(dat".$no.")\" title='Ubah data'><i class='fa fa-edit'></i></a></a> 
                  <a href='#confirmDeleteModal' data-toggle='modal' class='btn btn-danger btn-xs' onclick=\"ConfirmDelete('".$row->idUjian."','ujian online ".$row->namaUjian."')\" title='Hapus data'><i class='fa fa-trash'></i></a>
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
            <label class="col-md-3 control-label">Ujian</label>
            <div class="col-md-9 input-group" style="padding-left: 10px;">
              <input type="text" class="form-control" id="namaUjian" name="namaUjian" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Jenis</label>
            <div class="col-md-4 input-group" style="padding-left: 10px;">
              <select class="form-control" id="jenis" name="jenis" required>
              <?php
              $opt = array("Web Design");
              foreach ($opt as $key => $val) echo "<option value='".$val."'>".$val."</option>";
              ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Mulai</label>
            <div class="col-md-6">
              <input type="datetime-local" class="form-control" id="mulai" name="mulai" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Selesai</label>
            <div class="col-md-6">
              <input type="datetime-local" class="form-control" id="selesai" name="selesai" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Submisi</label>
            <div class="col-md-2">
              <input type="number" class="form-control" style="text-align: right;" id="submisi" name="submisi" min="1" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Mode</label>
            <div class="col-md-4">
              <select class="form-control" id="mode" name="mode">
              <?php
              $opt = array('Autograder', 'Manual');
              foreach($opt as $key => $val) echo "<option value='".$val."'>".$val."</option>";
              ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Status</label>
            <div class="col-md-4">
              <select class="form-control" id="status" name="status">
              <?php
              $opt = array('Tampil', 'Tidak Tampil');
              foreach($opt as $key => $val) echo "<option value='".$val."'>".$val."</option>";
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