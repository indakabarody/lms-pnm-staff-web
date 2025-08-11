<div class="row">
<?php 
foreach ($query->result() as $row) {
	$tl = $this->mberanda->GetStatistikMahasiswa($row->idKelas);
	$sn = $this->mberanda->GetStatistikNilai($row->idKelas, $row->idKurikulum);
	$nu = $this->mberanda->GetStatistikNilaiUpload($row->idKelas, $row->idKurikulum);
	$icon = "bg-danger"; $background = "background-color:#fff;"; $ic = "icon-notebook"; 
	if ($row->idPengajaran == $this->session->userdata('sessionIDPengajaran')) { 
		$icon = "bg-success"; $background = "background-color:#dbfff1;"; $ic = "icon-book-open"; 
	}
	echo "
		<div class='col-lg-4' >
		<div class='card-box' style='".$background." height: 124px;'>
			
			<div class='bar-widget' >
				
				<div class='table-box'>
					<a href='".base_url()."beranda/set_active?id=".$row->idPengajaran."'>
					<div class='table-detail'>
						<div class='iconbox ".$icon."'>
							<i class='".$ic."'></i>
						</div>
					</div>
					<div class='table-detail'>
					   <h5 class='m-t-0 m-b-5'><a href='".base_url()."beranda/set_active?id=".$row->idPengajaran."'><b>".$row->namaMK."</b></a></h5>
					   <h6 class='text-muted m-b-0 m-t-0'><a href='".base_url()."beranda/set_active?id=".$row->idPengajaran."'>".$row->namaProdi." ".substr($row->idKelas, -2)."</a></h6>
					   <p class='text-muted' style='margin:5px; 0px; 0px; 5px;'>
						   <span class='text-primary' title='Total mahasiswa'><i class='fa fa-user m-r-5'></i>".$tl->num_rows()."</span> 
						   <span class='pull-right text-info' title='Nilai sudah diekspor ke SIAKAD'><i class='fa fa-paper-plane-o m-r-5'></i>".$nu->num_rows()."</span>
						   <span class='pull-right text-danger' style='margin-right: 10%;' title='Nilai belum diekspor ke SIAKAD'><i class='fa fa-paper-plane-o m-r-5'></i>".$sn->num_rows()."</span> 
					   </p>
					</div>
					</a>
				</div>
			</div>
			
		</div>
	</div>";
}
?>
	<div class="col-lg-12">
        <div class="panel panel-color panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Statistik Mahasiswa </h3>
			</div>
			<div id="bg-default1" class="panel-collapse collapse in">
				<div class="portlet-body">
					<div class="text-center">
						<ul class="list-inline chart-detail-list">
							<li>
								<h5><i class="fa fa-circle m-r-5" style="color: #3ac9d6;"></i>Laki-laki</h5>
							</li>
							<li>
								<h5><i class="fa fa-circle m-r-5" style="color: #f9c851;"></i>Perempuan</h5>
							</li>
							<li>
								<h5><i class="fa fa-circle m-r-5" style="color: #5d9cec;"></i>Total</h5>
							</li>
						</ul>
					</div>
					<div id="morris-bar-example" style="height: 300px;"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="<?php echo base_url(); ?>assets/assets/plugins/morris/morris.min.js"></script>
<script src="<?php echo base_url(); ?>assets/assets/plugins/raphael/raphael-min.js"></script>
<script type="text/javascript">
!function($) {
    "use strict";

    var chart = function() {};

    //creates Bar chart
    chart.prototype.createBarChart  = function(element, data, xkey, ykeys, labels, lineColors) {
        Morris.Bar({
            element: element,
            data: data,
            xkey: xkey,
            ykeys: ykeys,
            labels: labels,
            hideHover: 'auto',
            resize: true, //defaulted to true
            gridLineColor: '#eeeeee',
            barColors: lineColors
        });
    },

    chart.prototype.init = function() {
        var $barData  = [
        <?php
        $i = 1; 
        foreach ($query->result() as $row) {
        	$lk = $this->mberanda->GetStatistikMahasiswa($row->idKelas, 'L');
        	$pr = $this->mberanda->GetStatistikMahasiswa($row->idKelas, 'P');
        	$tl = $this->mberanda->GetStatistikMahasiswa($row->idKelas);	
        	if ($i < $query->num_rows()) echo "{ y: '".substr($row->idKelas, 0, 2)." ".substr($row->idKelas, -2)."', a: ".$lk->num_rows().", b: ".$pr->num_rows()." , c: ".$tl->num_rows()." },";
        	else echo "{ y: '".$row->namaProdi." ".substr($row->idKelas, -2)."', a: ".$lk->num_rows().", b: ".$pr->num_rows()." , c: ".$tl->num_rows()." }";
        }
        ?>
        ];
        this.createBarChart('morris-bar-example', $barData, 'y', ['a', 'b', 'c'], ['Laki-laki', 'Perempuan', 'Total'], ['#3ac9d6', '#f9c851', '#5d9cec']);

    },
    $.chart = new chart, $.chart.Constructor = chart
}(window.jQuery),

function($) {
    "use strict";
    $.chart.init();
}(window.jQuery);
</script>