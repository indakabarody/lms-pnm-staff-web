<style type="text/css">
  th {
    text-align: center;
  }
</style>
<div class="row">
    <div class="col-lg-12">
    <div class="portlet">
      <div class="portlet-heading bg-primary">
        <h3 class="portlet-title">Kelola Tugas : <?php echo $judul; ?></h3>
          <div class="portlet-widgets">
            <a href="<?php echo base_url($this->uri->segment(1).'/'.$this->uri->segment(2)); ?>" title="Kembali"><i class="ion-arrow-left-a"></i></a>
          </div>
          <div class="clearfix"></div>
            </div>
            <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
          Pada halaman ini, anda dapat melihat/mendownload file tugas hasil submisi mahasiswa kelas 
          <b><?php echo substr($this->session->userdata('sessionIDKelas'), -2); ?></b> pada mata kuliah <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b>.
        </div>
        <div class="">
          <table id="datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama Mahasiswa</th>
                <th>File Submisi</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            foreach ($query->result() as $row) {
              $fold = $this->mtugas->DIR.$this->session->userdata('sessionIDPengajaran')."/".$dir."/".$row->npm;
              $files = $this->mfile->GetFileLists($fold);
              echo "<tr>
                <td style='text-align: center;'>".$no."</td>
                <td style='text-align: center;'>".$row->npm."</td>
                <td>".$row->namaMahasiswa."</td><td>";
              foreach ($files as $key => $file) echo "<li><a href='".base_url()."assets/submisi/".$this->session->userdata('sessionIDPengajaran')."/".$dir."/".$row->npm."/".$file."' target='_blank'>".$file."</a></li>";
              echo "</td>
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