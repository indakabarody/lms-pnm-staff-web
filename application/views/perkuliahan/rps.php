<script src="<?php echo base_url()."assets/assets/js/".$this->uri->segment(1)."/".$this->uri->segment(2).".js?".date('YmdHis'); ?>"></script>
<style type="text/css">
  th {
    text-align: center;
  }
</style>
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-color panel-primary">
      <div class="panel-heading">
        <h3 class="panel-title">Rencana Pembelajaran Semester</h3>
      </div>
      <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
          Menu ini digunakan untuk mengelola <b>Rencana Pembelajaran Semester</b> pada mata kuliah 
          <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b>.
        </div>
        <div style="text-align: right;">
          <a href="#" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#con-close-modal" title="Tambah pertemuan" onclick="ResetInput()"><i class="ion-edit"></i> Ubah RPS</a>
        </div>

        <div style="background:#fff; margin:0 auto; padding-top: 20px;">
          <?php 
          if (file_exists('assets/files/rps/'.$this->session->userdata('sessionIDKurikulum').'.pdf')) {
            echo "<iframe src='".base_url('assets/files/rps/'.$this->session->userdata('sessionIDKurikulum').'.pdf?'.date('YmdHis'))."' style='width:100%; height:500px;' frameborder='0'></iframe>";
          }
          ?>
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
        <h4 class="modal-title">Ubah Rencana Pembelajaran Semester</h4> 
      </div> 
      <form action="<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/upload"; ?>" method="post" class="form-horizontal" role="form" enctype="multipart/form-data"> 
        <div class="modal-body"> 
          <input type="hidden" id="id" name="id">
          <div class="form-group">
            <label class="col-md-3 control-label">Unggah File</label>
            <div class="col-md-9 input-group" style="padding-left: 10px;">
              <input type="file" class="form-control" id="file" name="file" required>
              <p style="color: blue;">Tipe file *.pdf, ukuran maks 1MB.</p>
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