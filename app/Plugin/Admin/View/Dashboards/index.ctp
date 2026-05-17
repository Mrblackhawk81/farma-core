
<?php
echo $this->Session->flash();
$valueArr=array();$labelsArr=array();$k=0;$dataArr=array();
foreach($expenseArr as $k=>$value):
$dataArrIndex[]=$value['index'];
$dataArr[]=$value['value'];
endforeach;unset($value);
$expenseChart=json_encode(array('labels'=>$dataArrIndex,'datasets'=>array(array('label'=>'Status','fillColor'=>$colorArr[0]['fillColor'],'strokeColor'=>$colorArr[0]['highlight'],'pointColor'=>$colorArr[$k]['highlight'],
									    'pointStrokeColor'=>$colorArr[$k]['highlight'],'pointHighlightFill'=>'#fff','pointHighlightStroke'=>$colorArr[$k]['highlight'],
									    'data'=>$dataArr))));

foreach($expenseArr1 as $k=>$value1):
$dataArrIndex1[]=$value1['index'];
$dataArr1[]=$value1['value'];
endforeach;unset($value);
$expenseChart1=json_encode(array('labels'=>$dataArrIndex1,'datasets'=>array(array('label'=>'Status','fillColor'=>$colorArr[0]['fillColor'],'strokeColor'=>$colorArr[0]['highlight'],'pointColor'=>$colorArr[$k]['highlight'],
									    'pointStrokeColor'=>$colorArr[$k]['highlight'],'pointHighlightFill'=>'#fff','pointHighlightStroke'=>$colorArr[$k]['highlight'],
									    'data'=>$dataArr1))));

?>
				
        
	
        <!-- Main content -->
        <section class="content">
	
	<div class="row">
	<div class="col-lg-2 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-gray">
                <div class="inner">
                  <h3>&nbsp;</h3>
                  <p><strong><span style="color: #fff;"><?php echo __('BACK UP');?></span></strong></p>
                </div>
                <div class="icon">
                  <i class="ion-android-download"></i>
                </div>
		<?php echo$this->Html->link(__('Download').'&nbsp;<i class="fa fa-download"></i>',array('controller'=>'Backups','action'=>'index'),array('escape'=>false,'class'=>'small-box-footer'));?>
               
              </div>
            </div><!-- ./col -->
	<div class="col-lg-2 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-yellow">
                <div class="inner">
                  <h3><?php echo$productCount;?></h3>
                  <p><?php echo __('TOTAL PRODUCT');?></p>
                </div>
                <div class="icon">
                  <i class="ion ion-medkit"></i>
                </div>
		<?php echo$this->Html->link(__('More info').'&nbsp;<i class="fa fa-arrow-circle-right"></i>',array('controller'=>'Products','action'=>'index'),array('escape'=>false,'class'=>'small-box-footer'));?>
               
              </div>
            </div><!-- ./col -->

	
            <div class="col-lg-2 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-aqua">
                <div class="inner">
                  <h3><?php echo$supplierCount;?></h3>
                  <p><?php echo __('TOTAL SUPPLIER');?></p>
                </div>
                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>
		<?php echo$this->Html->link(__('More info').'&nbsp;<i class="fa fa-arrow-circle-right"></i>',array('controller'=>'Suppliers','action'=>'index'),array('escape'=>false,'class'=>'small-box-footer'));?>
            
              </div>
            </div><!-- ./col -->
            
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-green">
                <div class="inner">
                  <h3><?php echo$currency.' '.$tSaleAmount;?></h3>
                  <p><?php echo __('TOTAL SALES AMOUNT');?></p>
                </div>
                <div class="icon">
                  <i class="ion ion-cash"></i>
                </div>
                <?php echo$this->Html->link(__('More info').'&nbsp;<i class="fa fa-arrow-circle-right"></i>',array('controller'=>'Salesreports','action'=>'index'),array('escape'=>false,'class'=>'small-box-footer'));?>
            
              </div>
            </div><!-- ./col -->
            
                        
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-red">
                <div class="inner">
                  <h3><?php echo$currency.$purchaseAmount;?></h3>
                  <p><?php echo __('TOTAL PURCHASE AMOUNT');?></p>
                </div>
                <div class="icon">
                  <i class="ion ion-cash"></i>
                </div>
                <?php echo$this->Html->link(__('More info').'&nbsp;<i class="fa fa-arrow-circle-right"></i>',array('controller'=>'Purchasereports','action'=>'index'),array('escape'=>false,'class'=>'small-box-footer'));?>
            
              </div>
            </div><!-- ./col -->
          </div><!-- /.row -->

	
	
	
	
	
	
	
	
          
	  <div class="row">
            <div class="col-md-12">
          
              <!-- DONUT CHART -->
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><?php echo __('Sale Report');?></h3>
                  <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
		  </div>
		  
                </div>
                <div class="box-body">
                  <div class="chart">
                    <canvas id="barChart" height="100"></canvas>
		 </div>
                </div><!-- /.box-body -->
              </div><!-- /.box -->

            </div><!-- /.col (LEFT) -->
           
            <!-- BAR CHART -->
	 
           </div><!-- /.row -->
           
	   
	   
	   <div class="row">
            <div class="col-md-12">
          
              <!-- DONUT CHART -->
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><?php echo __('Purchase Report');?></h3>
                  <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
		  </div>
		  
                </div>
                <div class="box-body">
                  <div class="chart">
                    <canvas id="barChart1" height="100"></canvas>
		 </div>
                </div><!-- /.box-body -->
              </div><!-- /.box -->

            </div><!-- /.col (LEFT) -->
           
            <!-- BAR CHART -->
	 
           </div><!-- /.row -->
	   
	   
	   
          
        </section><!-- /.content -->
      <!-- page script -->
     <script>
      $(function () {

	
      //-------------
        //- BAR CHART -
        //-------------
        var barChartCanvas = $("#barChart").get(0).getContext("2d");
        var barChart = new Chart(barChartCanvas);
	var barChartData = <?php echo$expenseChart;?>;
        barChart.Bar(barChartData);
       });
    </script>
    
    
    <script>
      $(function () {

	
      //-------------
        //- BAR CHART -
        //-------------
        var barChartCanvas = $("#barChart1").get(0).getContext("2d");
        var barChart = new Chart(barChartCanvas);
	var barChartData = <?php echo$expenseChart1;?>;
        barChart.Bar(barChartData);
       });
    </script>
      

			
<div class="modal fade" id="targetModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-content">        
  </div>
</div>
