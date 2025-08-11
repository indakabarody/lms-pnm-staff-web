<style type="text/css">
  th {
    text-align: center;
  }
</style>
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-color panel-primary">
      <div class="panel-heading">
        <h3 class="panel-title">Histori Pengajaran</h3>
      </div>
      <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
            Menu ini hanya digunakan untuk melihat data pengajaran yang sedang atau pernah diampu.
        </div>
        <ul class="nav nav-tabs tabs">
        <?php
        $isFirst = true; $i = 1;
        foreach ($periode->result() as $row) {
          $act = ""; if ($isFirst) $act = "active ";
          echo "<li class='".$act."tab'>
              <a href='#tab".$i."' data-toggle='tab' aria-expanded='false'>
                <span class='hidden-xs'>".$row->idPeriode."</span> 
              </a> 
            </li>";
          $isFirst = false; $i++;
        }
        ?>
        </ul> 
        <div class="tab-content"> 
        <?php
        $isFirst = true; $i = 1;
        foreach ($periode->result() as $row) {
          $act = ""; if ($isFirst) $act = " active";
          echo "<div class='tab-pane".$act."' id='tab".$i."'>";
          echo "<table id='datatable' class='table table-striped table-bordered'>
          <thead>
            <tr>
              <th>No</th>
              <th>Kode MK</th>
              <th>Nama Mata Kuliah</th>
              <th>Program Studi</th>
              <th>Kelas</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>";
          $query = $this->mhistori_pengajaran->GetDataPengajaran($idPegawai, $row->idPeriode);
          $no = 1;
          foreach ($query->result() as $ro) {
            echo "<tr>
              <td style='text-align: center;'>".$no."</td>
              <td style='text-align: center;'>".$ro->idKurikulum."</td>
              <td>".$ro->namaMK."</td>
              <td style='text-align: center;'>".$ro->namaProdi."</td>
              <td style='text-align: center;'>".substr($ro->idKelas, -2)."</td>
              <td style='text-align: center;'>
                <a href='".base_url($this->uri->segment(1).'/'.$this->uri->segment(2).'detail?id='.$ro->idPengajaran)."' class='btn btn-info btn-xs' title='Detail'><i class='fa fa-search'></i></a> 
                <a href='".base_url($this->uri->segment(1).'/'.$this->uri->segment(2).'cetak?id='.$ro->idPengajaran)."' class='btn btn-success btn-xs' title='Cetak Nilai' target='_blank'><i class='fa fa-print'></i></a> 
              </td>
            </tr>";
            $no++;
          }
          echo "</tbody>
            </table>
          </div>";
          $isFirst = false; $i++;
        }
        ?>
        </div>  
      </div>
    </div>
  </div>
</div>