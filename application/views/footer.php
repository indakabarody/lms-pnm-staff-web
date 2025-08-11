                        <div id="confirmDeleteModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                            <div class="modal-dialog"> 
                                <div class="modal-content"> 
                                    <div class="modal-header">
                                        <h4 class="modal-title">Konfirmasi Hapus</h4> 
                                    </div>
                                    <div class="modal-body"> 
                                        <p id="messageDel"></p>
                                    </div> 
                                    <div class="modal-footer"> 
                                        <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">Tidak</button>
                                        <a id="linkDelete" class="btn btn-primary waves-effect">Ya</a>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div> <!-- container -->                               
                </div> <!-- content -->

                <footer class="footer text-right">
                    © 2017. <a href="http://upti.pnm.ac.id">UPTTI</a> Politeknik Negeri Madiun
                </footer>

            </div>
        </div>
        <script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="<?php echo base_url(); ?>assets/assets/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/detect.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/fastclick.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.slimscroll.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.blockUI.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/waves.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/wow.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.nicescroll.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.scrollTo.min.js"></script>

        <script src="<?php echo base_url(); ?>assets/assets/plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/datatables/dataTables.bootstrap.js"></script>

        <script src="<?php echo base_url(); ?>assets/assets/pages/datatables.init.js"></script>

        <script src="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-touchspin/js/jquery.bootstrap-touchspin.min.js" type="text/javascript"></script>
        
        <script src="<?php echo base_url(); ?>assets/assets/plugins/moment/moment.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/timepicker/bootstrap-timepicker.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/clockpicker/js/bootstrap-clockpicker.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>

        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.core.js"></script>
        <script src="<?php echo base_url(); ?>assets/assets/js/jquery.app.js"></script>

        <script src="<?php echo base_url(); ?>assets/assets/pages/jquery.form-pickers.init.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/assets/pages/jquery.form-advanced.init.js"></script>

        <script type="text/javascript">
            $(document).ready(function () {
                $('#datatable').dataTable();
            });
        </script>
        <script>
            <?php
            $modul = strtolower($this->uri->segment(1))."/".strtolower($this->uri->segment(2));
            echo "var path = '".base_url().$modul."/delete/?id=';\n";
            ?>
            function ConfirmDelete(id, pesan) {
                document.getElementById("linkDelete").href = path + id;
                document.getElementById("messageDel").innerHTML = 'Apakah anda ingin menghapus data ' + pesan + '?';
            }
        </script>
        <script>
            setTimeout(function() {
            $('#message').fadeOut('slow');
            }, 5000);
        </script>
    
    </body>
</html>