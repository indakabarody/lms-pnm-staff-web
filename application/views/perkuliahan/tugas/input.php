<script src="<?php echo base_url()."assets/assets/js/".$this->uri->segment(1)."/".$this->uri->segment(2).".js?".date('YmdHis'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/cdn/tinymce/tinymce.min.js"></script>
<script>
  tinymce.init({
    selector: "#deskripsi",theme: "modern",height: 400,
    plugins: [
     "advlist autolink link image lists charmap print preview hr anchor pagebreak",
     "searchreplace wordcount visualblocks visualchars insertdatetime media nonbreaking",
     "table contextmenu directionality emoticons paste textcolor responsivefilemanager"
   ],
   toolbar1: "undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | styleselect",
   toolbar2: "| responsivefilemanager | link unlink anchor | image media | forecolor backcolor  | print preview code ",
   image_advtab: true ,
   
   external_filemanager_path:"<?php echo base_url(); ?>assets/cdn/filemanager/",
   filemanager_title:"Pilih File" ,
   external_plugins: { "filemanager" : "<?php echo base_url(); ?>assets/cdn/filemanager/plugin.min.js"},
   relative_urls: false,
   remove_script_host: false,
   document_base_url : "<?php echo base_url(); ?>"
  });
</script>
<div class="row">
    <div class="col-lg-12">
    <div class="portlet">
      <div class="portlet-heading bg-primary">
        <h3 class="portlet-title"><?php if (empty($idTrTugas)) echo "Tambah Tugas"; else echo "Ubah Tugas"; ?></h3>
          <div class="portlet-widgets">
            <a href="<?php echo base_url($this->uri->segment(1).'/'.$this->uri->segment(2)); ?>" title="Kembali"><i class="ion-arrow-left-a"></i></a>
          </div>
          <div class="clearfix"></div>
            </div>
            <div class="panel-body">
        <div class="">
          <form class="form-horizontal group-border-dashed" action="<?php echo base_url().$this->uri->segment(1)."/".$this->uri->segment(2)."/save"; ?>" method="post">
            <input type="hidden" id="id" name="id" value="<?php echo $idTrTugas; ?>">
            <input type="hidden" id="dir" name="dir" value="<?php echo $dir; ?>">
            <div class="form-group">
              <label class="col-sm-2 control-label">Judul</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" id="judul" name="judul" value="<?php echo $judul; ?>" required/>
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-2 control-label">Deskripsi</label>
              <div class="col-sm-10">
                <textarea class="form-control" style="resize: none;" id="deskripsi" name="deskripsi"><?php echo $deskripsi; ?></textarea>
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-2 control-label">Submisi</label>
              <div class="col-sm-10">
                <select class="form-control" style="width: 20%;" id="isSubmisi" name="isSubmisi" required>
                <?php
                if ($isSubmisi == 'Ya') echo "<option value='Ya' selected>Ya</option><option value='-'>Tidak</option>";
                else echo "<option value='Ya'>Ya</option><option value='-' selected>Tidak</option>";
                ?>
                </select>
                <p style="color: blue; margin-bottom: 0px;">Pilih <b>Ya</b> jika menghendaki mahasiswa mengirimkan/mengupload file tugas melalui LMS.</p>
              </div>
            </div>
            <div id="waktu" class="form-group">
              <label class="col-sm-2 control-label">Waktu</label>
              <div class="col-sm-10">
                <?php
                $date = $this->mtanggal->ChangeDateFormat($tanggal)." 12:00 AM s/d ".$this->mtanggal->ChangeDateFormat($tanggal)." 12:00 PM";
                if (!empty($mulai)) $date = $this->mtanggal->ChangeDateTimeFormat($mulai)." - ".$this->mtanggal->ChangeDateTimeFormat($selesai);
                ?>
                <input type="text" class="form-control input-daterange-timepicker" style="width: 50%;" name="daterange" value="<?php echo $date; ?>"/>
                <p style="color: blue; margin-bottom: 0px;">Waktu ini dapat digunakan untuk menentukan kapan mahasiswa melakukan submisi tugas (mengirimkan/mengupload file tugas) melalui LMS.</p>
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-2 control-label">Penilaian</label>
              <div class="col-sm-10">
                <select class="form-control" style="width: 20%;" id="isNilai" name="isNilai" required>
                <?php
                if ($isNilai == 'Ya') echo "<option value='Ya' selected>Ya</option><option value='-'>Tidak</option>";
                else echo "<option value='Ya'>Ya</option><option value='-' selected>Tidak</option>";
                ?>
                </select>
                <p style="color: blue; margin-bottom: 0px;">Pilih <b>Ya</b> jika menghendaki tugas akan dinilai dan diproses melalui LMS.</p>
              </div>
            </div>
            <div class="form-group">
              <div class="col-sm-offset-2 col-sm-10">
                <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
              </div>
            </div>
          </form>
        </div>        
            </div>
        </div>
    </div>
</div>