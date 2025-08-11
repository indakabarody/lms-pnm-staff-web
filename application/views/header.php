<!DOCTYPE html>
<html>

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
        <meta name="author" content="Coderthemes">

        <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/ico.png">

        <title>LMS | PNM</title>

        <!--Morris Chart CSS -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/assets/plugins/morris/morris.css">
        <link href="<?php echo base_url(); ?>assets/assets/plugins/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
        <link href="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/assets/plugins/clockpicker/css/bootstrap-clockpicker.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">

        <link href="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-touchspin/css/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />

        <link href="<?php echo base_url(); ?>assets/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/assets/css/core.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/assets/css/components.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/assets/css/pages.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/assets/css/responsive.css" rel="stylesheet" type="text/css" />

        <!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
        <![endif]-->

        <script src="<?php echo base_url(); ?>assets/assets/js/modernizr.min.js"></script>
        <script>
          (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
          (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
          m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
          })(window,document,'script','../../../www.google-analytics.com/analytics.js','ga');

          ga('create', 'UA-69506598-1', 'auto');
          ga('send', 'pageview');
        </script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.min.js"></script>
        
    </head>


    <body class="fixed-left">
        <div id="wrapper">
            <div class="topbar">
                <div class="topbar-left">
                    <div class="text-center">
                        <!-- Image Logo here -->
                        <a href="index.html" class="logo">
                            <i class="icon-c-logo"> <img src="<?php echo base_url(); ?>assets/images/ico.png" height="42"/> </i>
                            <span><img src="<?php echo base_url(); ?>assets/images/logo.png" style="height: 42px;"/></span>
                        </a>
                    </div>
                </div>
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
                <div class="navbar navbar-default" role="navigation">
                    <div class="container">
                        <div class="">
                            <div class="pull-left">
                                <button class="button-menu-mobile open-left waves-effect waves-light">
                                    <i class="md md-menu"></i>
                                </button>
                                <span class="clearfix"></span>
                            </div>


                            <ul class="nav navbar-nav navbar-right pull-right">
                                <li class="hidden-xs">
                                    <a href="#" id="btn-fullscreen" class="waves-effect waves-light"><i class="icon-size-fullscreen"></i></a>
                                </li>
                                <li class="hidden-xs">
                                    <a href="#" class="right-bar-toggle waves-effect waves-light"><i class="icon-wechat"></i></a>
                                </li>
                                <li class="dropdown top-menu-item-xs">
                                    <a href="#" class="dropdown-toggle profile waves-effect waves-light" data-toggle="dropdown" aria-expanded="true"><img src="<?php echo $fMedium; ?>" alt="user-img" class="img-circle"> </a>
                                    <ul class="dropdown-menu">
                                        <li><a href="<?php echo base_url('profil'); ?>"><i class="ti-user m-r-10 text-custom"></i> Profil</a></li>
                                        <li class="divider"></li>
                                        <li><a href="<?php echo base_url('logout'); ?>"><i class="ti-power-off m-r-10 text-danger"></i> Logout</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="left side-menu">
                <div class="sidebar-inner slimscrollleft">
                    <div class="user-details">
                        <div class="pull-left">
                            <img src="<?php echo $fMedium; ?>" alt="" class="thumb-md img-circle">
                        </div>
                        <div class="user-info">
                            <div class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><?php echo $this->session->userdata('sessionName'); ?> <span class="caret"></span></a>
                                <ul class="dropdown-menu">
                                    <li><a href="<?php echo base_url('profil'); ?>"><i class="md md-face-unlock"></i> Profil<div class="ripple-wrapper"></div></a></li>
                                    <li><a href="<?php echo base_url('logout'); ?>"><i class="md md-settings-power"></i> Logout</a></li>
                                </ul>
                            </div>
                            <p class="text-muted m-0" style="font-size: 12px;"><?php echo $this->session->userdata('sessionEmail'); ?></p>
                        </div>
                    </div>
                    <div id="sidebar-menu">
                        <ul>
                            <li class="text-muted menu-title">Menu</li>
                            <li <?php if (strtolower($this->uri->segment(1)) == 'beranda') echo "class='active'"; ?> ><a href="<?php echo base_url('beranda'); ?>"><i class="fa fa-globe"></i> <span>Beranda</span></a></li>
                            <li <?php if (strtolower($this->uri->segment(1)) == 'histori_pengajaran') echo "class='active'"; ?> ><a href="<?php echo base_url('histori_pengajaran'); ?>"><i class="fa fa-hourglass-half"></i> <span>Histori Pengajaran</span></a></li>
                            <?php 
                            $menu = $this->mmenu->GetMenu($this->session->userdata('sessionEmail'));
                            $actMenu = "";
                            foreach ($menu as $link=>$val) {
                              $icon = "";
                              foreach ($val as $key=>$sub) {
                                if ($key == 'icon') { $icon = $sub; break;}
                              }

                              $actMenu = "";
                              if (strtolower($this->uri->segment(1)) == $link) {
                                $actMenu = "active";
                              }

                              if ($link == 'ukt' || $link == 'kbm') $menuName = strtoupper(str_replace('_', ' ', $link));
                              else $menuName = ucwords(str_replace('_', ' ', $link));
                              
                              echo "<li class='has_sub'>
                              <a href='#'>
                                <i class='fa ".$icon." waves-effect'></i> <span>".$menuName."</span><span class='menu-arrow'></span>
                              </a>
                              <ul class='treeview-menu'>";
                              foreach ($val as $key=>$sub) {
                                if ($key != 'icon') {
                                  if (strtolower($this->uri->segment(2)) == $key)
                                    echo "<li class='active' style='margin-left: -37px;'><a href='".base_url().$link."/".$key."'><i class='fa fa-circle-o'></i><span>".$sub."</span><span class='pull-right-container'></span></a></li>";
                                  else 
                                    echo "<li style='margin-left: -37px;'><a href='".base_url().$link."/".$key."'><i class='fa fa-circle-o'></i><span>".$sub."</span><span class='pull-right-container'></span></a></li>";
                                }
                              }
                              echo "</ul>
                            </li>";
                            }
                            ?>
                            <li><a href="<?php echo base_url('assets/files/manual/Manual_Book_LMS_v2.pdf'); ?>" target="_blank"><i class="fa fa-file-o"></i> <span>Petunjuk Penggunaan</span></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>

            <div class="content-page">
                <div class="content">
                    <div class="container">
                        <?php 
                        echo $this->session->flashdata("message");
                        echo $this->session->userdata('sessionBreadcrumb');
                        ?>