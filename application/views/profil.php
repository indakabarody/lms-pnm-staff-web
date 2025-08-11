<?php
$fSmall = $this->session->userdata('sessionPhoto');
if (!empty($fSmall)) {
  $fMedium = "http://sso.pnm.ac.id/foto/medium/".$fSmall;
  $fSmall = "http://sso.pnm.ac.id/foto/small/".$fSmall;
} else {
  $fMedium = "http://sso.pnm.ac.id/assets2/img/nophoto.jpg";
  $fSmall = "http://sso.pnm.ac.id/assets2/img/nophoto.jpg";
}
?>
<div class="wraper container">
  <div class="row">
    <div class="col-md-4 col-lg-3">
      <div class="profile-detail card-box">
        <div>
          <img src="<?php echo $fMedium; ?>" class="img-circle" alt="profile-image">
          <ul class="list-inline status-list m-t-20">
            <li>
                <p class="text-muted"><?php echo $this->session->userdata('sessionName'); ?></p>
                <p class="text-muted font-13"><?php echo $this->session->userdata('sessionEmail'); ?></p>
            </li>
          </ul>
        </div>
      </div>
    </div>


    <div class="col-lg-9 col-md-8">
      <div class="card-box">
        <h4 class="m-t-0 header-title"><b>Profil</b></h4>
          <div class="row">
            <div class="col-md-12">
              <form action="<?php echo base_url().$this->uri->segment(1)."/save"; ?>" method="post" class="form-horizontal" role="form"> 
                <div class="form-group">
                  <label class="col-md-2 control-label" style="font-weight: normal;">ID :</label>
                  <div class="col-md-3">
                    <input type="text" class="form-control" id="idPegawai" name="idPegawai" value="<?php echo $idPegawai; ?>" readonly required>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-2 control-label" style="font-weight: normal;">Nama :</label>
                  <div class="col-md-6">
                    <input type="text" class="form-control" id="namaPegawai" name="namaPegawai" value="<?php echo $namaPegawai; ?>" required>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-2 control-label" style="font-weight: normal;">NIP :</label>
                  <div class="col-md-3">
                    <input type="text" class="form-control" id="nip" name="nip" value="<?php echo $nip; ?>" readonly required>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-2 control-label" style="font-weight: normal;">NIDN :</label>
                  <div class="col-md-3">
                    <input type="text" class="form-control" id="nidn" name="nidn" value="<?php echo $nidn; ?>" readonly required>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-2 control-label"></label>
                  <div class="col-md-10">
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>