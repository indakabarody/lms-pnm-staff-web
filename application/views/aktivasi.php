<!DOCTYPE html>
<html>
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
        <meta name="author" content="Coderthemes">

        <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/ico.png">

        <title>LMS | PNM</title>

        <link href="<?php echo base_url(); ?>assets/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/assets/css/core.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/assets/css/components.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/assets/css/pages.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/assets/css/responsive.css" rel="stylesheet" type="text/css" />

        <script src="<?php echo base_url(); ?>assets/assets/js/modernizr.min.js"></script>
        <script>
          (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
          (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
          m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
          })(window,document,'script','../../../www.google-analytics.com/analytics.js','ga');

          ga('create', 'UA-69506598-1', 'auto');
          ga('send', 'pageview');
        </script>
        
    </head>
    <body>
        <div class="account-pages"></div>
        <div class="clearfix"></div>
        <div class="wrapper-page">
            <div class=" card-box">
                <div class="panel-heading">
                    <h3 class="text-center"> Aktivasi Akun LMS <strong class="text-custom">PNM</strong> </h3>
                </div> 

                <div class="panel-body" style="padding-top: 0;">
                    <form class="form-horizontal m-t-20" action="<?php echo base_url(); ?>aktivasi/check" method="post">
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input class="form-control" type="email" id="email" name="email" placeholder="Email" required>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input type="text" class="form-control" id="datepicker-autoclose" name="tanggalLahir" placeholder="Tanggal Lahir" readonly required>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password Baru" required>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input type="password" class="form-control" id="konfirmasi" name="konfirmasi" placeholder="Konfirmasi Password" required>
                            </div>
                        </div>
                        
                        <div class="form-group text-center m-t-10">
                            <div class="col-xs-12">
                                <button class="btn btn-purple btn-block text-uppercase waves-effect waves-light" type="submit">Aktivasi</button>
                            </div>
                        </div>

                        <div class="form-group m-t-10 m-b-0">
                            <div class="col-sm-12">
                                <a href="http://lms.staff.pnm.ac.id/login" class="text-dark"><i class="fa fa-user m-r-5"></i> Sudah punya akun?</a>
                            </div>
                        </div>
                    </form>                  
                </div>   
                    <?php echo $this->session->flashdata("message"); ?>  
            </div>
            
        </div>
        
        

        
        <script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/detect.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/fastclick.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.slimscroll.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.blockUI.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/waves.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/wow.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.nicescroll.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.scrollTo.min.js"></script>

        <script src="<?php echo base_url(); ?>assets/assets/plugins/moment/moment.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/timepicker/bootstrap-timepicker.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/clockpicker/js/bootstrap-clockpicker.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>

        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.core.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.app.js"></script>

        <script src="<?php echo base_url(); ?>assets/assets/pages/jquery.form-pickers.init.js"></script>
    
    </body>
</html>