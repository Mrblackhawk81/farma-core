<script type="text/javascript">
    $(document).ready(function(){        
        $('#start_date').datetimepicker({locale:'<?php echo$configLanguage;?>',format:'<?php echo $dpFormat;?>'});
        $('#end_date').datetimepicker({locale:'<?php echo$configLanguage;?>',format:'<?php echo $dpFormat;?>',useCurrent: false //Important! See issue #1075
        });
        $("#start_date").on("dp.change", function (e) {
            $('#end_date').data("DateTimePicker").minDate(e.date);
        });
        $("#end_date").on("dp.change", function (e) {
            $('#start_date').data("DateTimePicker").maxDate(e.date);
        });	
});
</script>

<?php
 $this->Js->JqueryEngine->jQueryObject = 'jQuery';
// Paginator options
$this->Paginator->options(array(
  'update' => '#resultDiv',
  'evalScripts' => true,
));
?>
<div id="resultDiv"> 
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title"><?php echo __('Cash Report');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
            </div>
        </div>
        <?php echo $this->Form->create('Cashreport',array('class'=>'form-horizontal','action' => 'index'));?>
        <div class="row mrg">
		<div class="col-sm-2">
			
		    </div>
		     <label for="group_name" class="col-sm-1 control-label"><strong><?php echo __('Date');?></strong></label>
		     <div class="col-md-2">
			<div class="input-group date" id="start_date">                        
                            <?php echo $this->Form->input('start_date',array('type'=>'text','label' => false,'class'=>'form-control','div'=>false));?>
                            <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                        </div>
		    </div>
		    <div class="col-md-2">
			<div class="input-group date" id="end_date">
                           <?php echo $this->Form->input('end_date',array('type'=>'text','id'=>'end_date','label' => false,'class'=>'form-control','div'=>false));?>
                           <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                        </div>
		    </div>
		    <div class="col-md-3">
			<button type="submit" class="btn btn-success btn-sm"><span class="fa fa-search"></span> <?php echo __('Search');?></button>
			<?php echo$this->Html->link('<span class="fa fa-refresh"></span>&nbsp;'.__('Reset'),array('controller'=>'Cashreports','action'=>'index'),array('class'=>'btn btn-warning btn-sm','escape'=>false));?>
		    </div>
		</div>
                <?php echo$this->Form->end();?>
        
        
        <?php
        if($userPermissionArr['search_right'])
        {
            echo $this->element('pagination',array('IsSearch'=>'No'));
        }
        else{
            echo $this->element('pagination',array('IsSearch'=>'No'));
        } 
        $pageParams = $this->Paginator->params();
        $limit = $pageParams['limit'];
        $page = $pageParams['page'];
        $serialNo = 1*$limit*($page-1)+1;?>
       </div>
<?php echo $this->Session->flash();?>
        <!-- Main content -->
        <section class="content">
            <div class="row">
             <div class="col-xs-12">
                <div class="box">
                <div class="box-header">
                  <h3 class="box-title"><?php echo __('Cash Report Data');?></h3>
                </div><!-- /.box-header -->
                 <div class="box-body table-responsive">
                 <?php echo $this->Form->create(array('name'=>'deleteallfrm','action' => 'deleteall'));?>
                  <!--<div class="box-body table-responsive no-padding">-->
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th><?php echo $this->Paginator->sort('id', __('#'), array('direction' => 'desc'));?></th>
                        <th><?php echo $this->Paginator->sort('created', __('Date'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('bill_num', __('Bill Num'), array('direction' => 'asc'));?></th>
                        <th><?php echo __('Cash In');?></th>
                        <th><?php echo __('Cash Out');?></th>
                        <th><?php echo __('Total');?></th>
                      </tr>
                    </thead>
                    <tbody >
                      <?php  $sumCin=0;$sumCout=0;$sum=0;  foreach ($posts as $post):
                    //$id=$post['Cashreport']['id'];
                    $cashIn=$post['Cashreport']['finaltotal'];
                    $cashOut=$this->Function->cashout($post['Cashreport']['bill_num']);
                    $total=$cashIn-$cashOut;
                    $sumCin=$sumCin+$cashIn;
                    $sumCout=$sumCout+$cashOut;
                    $sum=$sum+$total;
                    ?>
                    <tr>
                        <td><?php echo $serialNo++;?></td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Cashreport']['created']); ?></td>
                        <td><?php echo $post['Cashreport']['bill_num']; ?></td>
                        <td><?php echo $currency.' '.number_format($cashIn,2); ?></td>
                        <td><?php echo $currency.' '.number_format($cashOut,2); ?></td>
                        <td><?php echo $currency.' '.number_format($total,2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php unset($post);?>
                    <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><?php echo __('TCIN');?>=<?php echo$sumCin;?></td>
                    <td><?php echo __('TCOUT');?>=<?php echo$sumCout;?></td>
                    <td><?php echo __('T');?>=<?php echo$sum;?></td>
                    </tr>
                   </tbody>
                  </table>
                 <!--</div>-->
                <?php echo $this->Form->end();?>
                </div><!-- /.box-body -->
                </div><!-- /.box -->
             </div><!-- /.col -->
          </div><!-- /.row -->
           <?php
if($userPermissionArr['search_right'])
        {
            echo $this->element('pagination',array('IsSearch'=>'No'));
        }
        else{
            echo $this->element('pagination',array('IsSearch'=>'No'));
        }
?>

        </section><!-- /.content -->
      
   
  </div><!-- /.ajax div -->
  
  
  
  
 




