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
        <h3 class="panel-title">Tugas</h3>
      </div>
      <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
          Menu ini digunakan untuk <b>mengelola/menyampaikan/menginformasikan</b> tugas kepada mahasiswa yang mengikuti mata kuliah  
          <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b> kelas <b><?php echo substr($this->session->userdata('sessionIDKelas'), -2); ?></b> selama perkuliahan berlangsung.
        </div>
        <div style="text-align: right;">
          <a href="<?php echo base_url($this->uri->segment(1).'/'.$this->uri->segment(2).'/input'); ?>" class="btn btn-primary btn-xs" title="Tambah tugas"><i class="ion-plus"></i> Tambah Tugas</a>
        </div>
        <div class="table-responsive m-t-20">
          <table id="datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Submisi</th>
                <th>Penilaian</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            foreach ($query->result() as $row) {
              echo "<tr>
                <td style='text-align: center;'>".$no."</td>
                <td>".$row->judul."</td>
                <td style='text-align: center;'>".$row->isSubmisi."</td>
                <td style='text-align: center;'>".$row->isNilai."</td>
                <td style='text-align: center;'>
                    <a href='".base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/submisi?id=".$row->idTrTugas."' class='btn btn-primary btn-xs' title='Kelola tugas'><i class='fa fa-file-text-o'></i></a> 
                    <a href='".base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/input?id=".$row->idTrTugas."' class='btn btn-success btn-xs' title='Ubah data'><i class='fa fa-edit'></i></a> 
                    <a href='#confirmDeleteModal' data-toggle='modal' class='btn btn-danger btn-xs' onclick=\"ConfirmDelete('".$row->idTrTugas."&dir=".$row->dir."','tugas ".$this->mtanggal->ChangeDateFormat($row->tanggal)."')\" title='Hapus data'><i class='fa fa-trash'></i></a>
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