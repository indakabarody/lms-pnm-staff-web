<style type="text/css">
  th {
    text-align: center;
  }
</style>
<div class="row">
    <div class="col-lg-12">
    <div class="portlet">
      <div class="portlet-heading bg-primary">
        <h3 class="portlet-title">Kelola Nilai : <?php echo $namaUjian; ?></h3>
          <div class="portlet-widgets">
            <a href="<?php echo base_url($this->uri->segment(1).'/'.$this->uri->segment(2)); ?>" title="Kembali"><i class="ion-arrow-left-a"></i></a>
          </div>
          <div class="clearfix"></div>
            </div>
            <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
          Pada halaman ini, anda dapat melihat/mendownload file nilai hasil submisi mahasiswa kelas 
          <b><?php echo substr($this->session->userdata('sessionIDKelas'), -2); ?></b> pada mata kuliah <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b>.
        </div>
        <div class="">
          <table id="datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama Mahasiswa</th>
                <?php
                $tr = $this->mujian_online->GetDataTrUjian($this->input->get('id')); 
                $i = 1; $bobot = 0;            
                foreach ($tr->result() as $row) {
                  echo "<th>Soal ".$i." (".$row->bobot."%)</th>"; $i++;
                  $bobot += $row->bobot;
                }
                ?>
                <th>Nilai Akhir</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            foreach ($query->result() as $row) {
              $sub = $this->mujian_online->GetDataDetailNilai($this->input->get('id'), $row->npm);

              echo "<tr>
                <td style='text-align: center;'>".$no."</td>
                <td style='text-align: center;'>".$row->npm."</td>
                <td>".$row->namaMahasiswa."</td>";
                $nilai = 0;
                foreach ($tr->result() as $ro) {
                  $nil = $this->mujian_online->GetDataDetailNilaiTrUjian($ro->idTrUjian, $sub['idSubmisi']);
                  $nilTr = 0;
                  if ($bobot > 0) $nilTr = ($nil['nilai'] * $ro->bobot) / $bobot;
                  $nilai += $nilTr;
                  echo "<td style='text-align: center;'>".$nilTr."</td>";
                }
                echo "<td style='text-align: center;'>".$nilai."</td>
              </tr>";
              $no++;
            }
            ?>
            </tbody>
          </table>
          <a href='<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/download?id=".$this->input->get('id'); ?>' target='_blank' class="btn btn-primary waves-effect waves-light" style="float: right;" title="Download Nilai"><i class="fa fa-cloud-download"></i> Download Nilai </a>
        </div>        
            </div>
        </div>
    </div>
</div>