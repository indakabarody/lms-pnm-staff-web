<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Learning Management System Politeknik Negeri Madiun">
        <meta name="author" content="Coderthemes">

        <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/ico.png">

        <title>LMS | PNM</title>

        <link href="<?php echo base_url(); ?>assets/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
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
            <div class="card-box" style="border-radius: 10px;">
                <div class="panel-heading" style="text-align: center;"><img src="<?php echo base_url(); ?>assets/images/logo.png" style="height: 80px;"></div> 

                <div class="panel-body">
                    <form class="form-horizontal m-t-20" action="<?php echo base_url(); ?>login/check" method="post">                        
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input class="form-control" type="email" name="email" type="email" placeholder="Email" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-12">
                                <input class="form-control" type="password" name="password" type="password" placeholder="Password" required>
                            </div>
                        </div>
                        
                        <div class="form-group text-center m-t-10">
                            <div class="col-xs-12">
                                <button class="btn btn-primary btn-block text-uppercase waves-effect waves-light" type="submit">Login</button>
                            </div>
                        </div>

                        <div class="form-group m-t-30 m-b-0">
                            <div class="col-sm-6">
                                <a href="#"> Dosen Tetap</a> <br>
                                <a href="http://sso.pnm.ac.id/reset" class="text-dark"><i class="fa fa-lock m-r-5"></i> Lupa password?</a> <br>
                                <a href="http://sso.pnm.ac.id/register" class="text-dark"><i class="fa fa-user m-r-5"></i> Belum punya akun?</a> 
                            </div>
                            <div class="col-sm-6">
                                <a href="#"> Dosen LB</a> <br>
                                <a href="http://lms.staff.pnm.ac.id/reset" class="text-dark"><i class="fa fa-lock m-r-5"></i> Lupa password?</a> <br>
                                <a href="http://lms.staff.pnm.ac.id/aktivasi" class="text-dark"><i class="fa fa-user m-r-5"></i> Belum aktivasi akun?</a>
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


        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.core.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.app.js"></script>
    
    </body>
</html>