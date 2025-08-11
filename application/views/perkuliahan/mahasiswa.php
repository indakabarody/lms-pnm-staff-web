<style type="text/css">
  th {
    text-align: center;
  }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-color panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Mahasiswa</h3>
            </div>
            <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
            Menu ini hanya digunakan untuk melihat daftar mahasiswa yang mengikuti mata kuliah  
            <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b> kelas <b><?php echo substr($this->session->userdata('sessionIDKelas'), -2); ?></b>.
        </div>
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
    </div>
</div>