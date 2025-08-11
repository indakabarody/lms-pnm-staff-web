<style type="text/css">
  th {
    text-align: center;
  }
</style>
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-color panel-primary">
      <div class="panel-heading">
        <h3 class="panel-title">Detail Histori Pengajaran</h3>
      </div>
      <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
            Menu ini hanya digunakan untuk melihat <b>detail</b> data pengajaran yang sedang atau pernah diampu.
        </div>
        <div class="table-responsive m-t-20">
          <table class="table">
            <tbody>
              <tr>
                <td width="200" align="right">Kode MK:</td>
                <td><?php echo $idKurikulum; ?></td>
              </tr>
              <tr>
                <td align="right">Mata Kuliah :</td>
                <td><?php echo $namaMK; ?></td>
              </tr>
              <tr>
                <td align="right">Kelas :</td>
                <td><?php echo substr($idKelas, -2); ?></td>
              </tr>
              <tr>
                <td align="right">Program Studi :</td>
                <td><?php echo $namaProdi; ?></td>
              </tr>
            </tbody>
          </table>
        </div>
        <ul class="nav nav-tabs tabs">
          <li class="active tab">
            <a href="#mahasiswa" data-toggle="tab" aria-expanded="false"><span class="hidden-xs">Mahasiswa</span> </a> 
          </li>
          <li class="tab">
            <a href="#jurnal" data-toggle="tab" aria-expanded="false"><span class="hidden-xs">Jurnal Perkuliahan</span> </a> 
          </li>
          <li class="tab">
            <a href="#tugas" data-toggle="tab" aria-expanded="false"><span class="hidden-xs">Tugas Perkuliahan</span> </a> 
          </li>
        </ul> 
        <div class="tab-content">
          <div class="tab-pane active" id="mahasiswa">
            <div class="table-responsive m-t-20">
              <table id="datatable" class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>NPM</th>
                    <th>Nama Mahasiswa</th>
                    <th>No Telp</th>
                    <th>Email</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $query = $this->mmahasiswa->GetDataMahasiswa($idKelas);
                foreach ($query->result() as $row) {
                  echo "<tr>
                    <td style='text-align: center;'>".$no."</td>
                    <td style='text-align: center;'>".$row->npm."</td>
                    <td>".$row->namaMahasiswa."</td>
                    <td style='text-align: center;'>".$row->noHP."</td>
                    <td style='text-align: center;'>".$row->email."</td>
                  </tr>";
                  $no++;
                }
                ?>
                </tbody>
              </table>
            </div>           
          </div>
          <div class="tab-pane" id="jurnal">
            <div class="table-responsive m-t-20">
              <table id="datatable" class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th>Minggu</th>
                    <th width="10%">Tanggal</th>
                    <th>SAP</th>
                    <th>Realisasi</th>
                    <th>Materi</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $query = $this->mjurnal->GetDataJurnalHistori($idPengajaran);
                foreach ($query->result() as $row) {
                  $dir = $this->mjurnal->DIR.$row->idPengajaran."/".$row->dir;
                  $files = $this->mfile->GetFileLists($dir);
                  echo "<script>var d".$no."=".json_encode($row).";</script>";
                  echo "<tr>
                    <td style='text-align: center;'>".$no."</td>
                    <td style='text-align: center;'>".$this->mtanggal->ChangeDateFormat($row->tanggal)."</td>
                    <td>".$row->sap."</td>
                    <td>".$row->realisasi."</td>
                    <td><ul style='margin-left: -20px;'>";
                  foreach ($files as $key => $file) echo "<li><a href='".base_url()."assets/files/".$row->idPengajaran."/".$row->dir."/".$file."' target='_blank'>".$file."</a></li>";
                  echo "</ul></td>
                  </tr>";
                  $no++;
                }
                ?>
                </tbody>
              </table>
            </div>            
          </div>
          <div class="tab-pane" id="tugas">
            <div class="row">
              <div class="col-lg-12"> 
                <div class="tabs-vertical-env"> 
                  <ul class="nav tabs-vertical">
                  <?php
                  $isFirst = true; $i = 1;
                  $query = $this->mtugas->GetDataTugas($idPengajaran);
                  foreach ($query->result() as $row) {
                    $act = ""; if ($isFirst) $act = " active";
                    echo "<li class='".$act."'>
                      <a href='#tugas".$i."' data-toggle='tab' aria-expanded='false' style='text-transform: none; font-size: 15px;'>Tugas ".$i."</a>
                    </li>";
                    $isFirst = false; $i++;
                  }
                  ?>
                  </ul>
                  <div class="tab-content" style="padding-top: 5px;"> 
                  <?php
                  $isFirst = true; $i = 1;
                  foreach ($query->result() as $row) {
                    $act = ""; if ($isFirst) $act = " active";
                    echo "<div class='tab-pane ".$act."' id='tugas".$i."'>
                    <h4>".$row->judul."</h4>".$row->deskripsi."<h4>Submisi Tugas:</h4>";
                    echo "<table id='datatable' class='table table-striped table-bordered'>
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>NPM</th>
                          <th>Nama Mahasiswa</th>
                          <th>File Submisi</th>
                        </tr>
                      </thead>
                      <tbody>";
                      $no = 1;
                      $sql = $this->mmahasiswa->GetDataMahasiswa($idKelas);
                      foreach ($sql->result() as $ro) {
                        $fold = $this->mtugas->DIR.$idPengajaran.'/'.$row->dir.'/'.$ro->npm;
                        $files = $this->mfile->GetFileLists($fold);
                        echo "<tr>
                          <td style='text-align: center;'>".$no."</td>
                          <td style='text-align: center;'>".$ro->npm."</td>
                          <td>".$ro->namaMahasiswa."</td><td>";
                        foreach ($files as $key => $file) echo "<li><a href='".base_url('assets/submisi/'.$idPengajaran.'/'.$row->dir.'/'.$ro->npm.'/'.$file)."' target='_blank'>".$file."</a></li>";
                        echo "</td>
                        </tr>";
                        $no++;
                      }

                    echo "</tbody>
                    </table>";
                    echo "</div>";
                    $isFirst = false; $i++;
                  }
                  ?>
                  </div> 
                </div> 
              </div>
            </div>
          </div>
        </div>  
      </div>
    </div>
  </div>
</div>