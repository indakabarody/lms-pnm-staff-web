<link rel="stylesheet" type="text/css" media="screen" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/themes/smoothness/jquery-ui.css">
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/jquery-ui.min.js"></script>

<link rel="stylesheet" type="text/css" media="screen" href="<?php echo base_url(); ?>assets/elfinder/css/elfinder.min.css">
<link rel="stylesheet" type="text/css" media="screen" href="<?php echo base_url(); ?>assets/elfinder/css/theme.css">

<script type="text/javascript" src="<?php echo base_url(); ?>assets/elfinder/js/elfinder.min.js"></script>

<script type="text/javascript" src="<?php echo base_url(); ?>assets/elfinder/js/i18n/elfinder.ru.js"></script>

<script type="text/javascript" charset="utf-8">
    $().ready(function() {
        $('#elfinder').elfinder({
            url : '<?php echo base_url(); ?>assets/elfinder/php/connector.php'
        }).elfinder('instance');
    });
</script>
<div class="row">
    <div class="col-lg-12">
        <div class="portlet">
            <div class="portlet-heading bg-primary">
                <h3 class="portlet-title">Materi Perkuliahan : Minggu Ke-<?php echo $minggu.", Tanggal ".$this->mtanggal->ChangeDateFormatShow($tanggal); ?></h3>
                <div class="portlet-widgets">
                    <a href="<?php echo base_url($this->uri->segment(1).'/'.$this->uri->segment(2)); ?>" title="Kembali"><i class="ion-arrow-left-a"></i></a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-body">
                <div class="alert alert-info" style="color: blue;">
                  Pada halaman ini, anda dapat mengelola file materi kuliah (menambah/upload, menghapus, dan sebagainya).
                </div>
                <div class="m-t-20">
                  <div id="elfinder"></div>
                </div>        
            </div>
        </div>
    </div>
</div>