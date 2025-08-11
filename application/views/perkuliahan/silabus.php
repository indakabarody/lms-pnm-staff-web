<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-color panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Silabus</h3>
            </div>
            <div class="panel-body">
        <div class="alert alert-info" style="color: blue;">
          Menu ini hanya digunakan untuk melihat silabus pada mata kuliah  
          <b><?php echo $this->session->userdata('sessionNamaMK'); ?></b>.
        </div>
        <div class="table-responsive m-t-20">
          <table class="table">
            <tbody>
              <tr>
                <td width="200" align="right">Kode :</td>
                <td><?php echo $idKurikulum; ?></td>
              </tr>
              <tr>
                <td align="right">Mata Kuliah :</td>
                <td><?php echo $namaMK; ?></td>
              </tr>
              <tr>
                <td align="right">Tujuan :</td>
                <td><?php echo $tujuan; ?></td>
              </tr>
              <tr>
                <td align="right">Materi :</td>
                <td><?php echo $materi; ?></td>
              </tr>
              <tr>
                <td align="right">Jumlah SKS (Teori) :</td>
                <td><?php echo $sksTeori; ?></td>
              </tr>
              <tr>
                <td align="right">Jumlah SKS (Praktek) :</td>
                <td><?php echo $sksPraktek; ?></td>
              </tr>
              <tr>
                <td align="right">Jumlah Jam (Teori) :</td>
                <td><?php echo $jamTeori; ?></td>
              </tr>
              <tr>
                <td align="right">Jumlah Jam (Praktek) :</td>
                <td><?php echo $jamPraktek; ?></td>
              </tr>
             </tbody>
           </table>
        </div>
            </div>
        </div>
    </div>
</div>