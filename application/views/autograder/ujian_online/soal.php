<script src="<?php echo base_url()."assets/assets/js/".$this->uri->segment(1)."/".$this->uri->segment(2)."/soal.js?".date('YmdHis'); ?>"></script>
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
          <h3 class="panel-title">Soal Ujian Online [<?php echo $jenis; ?>]</h3>
      </div>
      <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
          Menu ini digunakan untuk mengelola ujian online <b><?php echo $namaUjian; ?></b> pada mata kuliah  
          <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b> kelas <b><?php echo substr($this->session->userdata('sessionIDKelas'), -2); ?></b>.
        </div>
        <div style="text-align: right;">
          <button data-toggle='modal' data-target='#con-close-modal' class="btn btn-primary btn-xs" onclick="ResetInput()" title="Tambah tugas"><i class="ion-plus"></i> Tambah Soal</button>
        </div>
        <div class="table-responsive m-t-20">
          <table id="datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th style="vertical-align: middle;" width="5%">No</th>
                <th style="vertical-align: middle;">Soal</th>
                <th style="vertical-align: middle;" width="15%">Kunci Jawaban</th>
                <th style="vertical-align: middle;" width="10%">Bobot</th>
                <th style="vertical-align: middle;" width="10%">Aksi</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            $query = $this->mujian_online->GetDataTrUjian($idUjian);
            foreach ($query->result() as $row) {
              echo "<script>var dat".$no."=".json_encode($row).";</script>";
              echo "<tr>
                <td style='text-align: center;'>".$no."</td>
                <td>".$row->soal."</td>
                <td style='text-align: center;'><a href='".base_url(str_replace('./', '', $row->kunciJawaban))."' target='_blank'>Web</a></td>
                <td style='text-align: center;'>".$row->bobot."</td>
                <td style='text-align: center;'>
                  <a href='".base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/soal?id=".$row->idUjian."' class='btn btn-primary btn-xs' title='Kelola soal'><i class='fa fa-file-text-o'></i></a> 
                  <a class='btn btn-success btn-xs' data-toggle='modal' data-target='#con-close-modal' onclick=\"SetInput(dat".$no.")\" title='Ubah data'><i class='fa fa-edit'></i></a></a> 
                  <a href='#confirmDeleteModal' data-toggle='modal' class='btn btn-danger btn-xs' onclick=\"ConfirmDelete('".$row->idTrUjian."&idu=".$row->idUjian."','soal ".$row->soal."')\" title='Hapus data'><i class='fa fa-trash'></i></a>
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
      <form action="<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/save_soal"; ?>" method="post" class="form-horizontal" role="form" enctype="multipart/form-data"> 
        <div class="modal-body"> 
          <input type="hidden" id="id" name="id">
          <input type="hidden" id="idUjian" name="idUjian" value="<?php echo $this->input->get('id'); ?>">
          <div class="form-group">
            <label class="col-md-3 control-label">Soal</label>
            <div class="col-md-9 input-group" style="padding-left: 10px;">
              <textarea type="text" class="form-control" id="soal" name="soal" style="resize: none;" required></textarea>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Kunci Jawaban</label>
            <div class="col-md-9">
              <input type="file" class="form-control" id="file" name="file">
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">Bobot (%)</label>
            <div class="col-md-2">
              <input type="number" class="form-control" style="text-align: right;" id="bobot" name="bobot" min="1" required>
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