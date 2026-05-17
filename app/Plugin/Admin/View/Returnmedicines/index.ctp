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
              <h3 class="box-title"><?php echo __('Return Medicine');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
                <?php if($userPermissionArr['delete_right']){ echo $this->Html->link('<span class="fa fa-exchange"></span>&nbsp;'.__('Return'),'javascript:void(0);',array('name'=>'deleteallfrm','id'=>'deleteallfrm','onclick'=>'check_perform_return();','escape'=>false,'class'=>'btn btn-info'));}?>
            </div>
        </div>
        
        <?php echo$this->Form->create('Returnmedicine',array('action'=>'index'));?>
   <div class="row"> <br/><br/>    
 <div class="col-md-12">
 <div class="col-md-4"><strong><?php echo __('Bill Num');?></strong>
   <?php echo $this->Form->input('bill_num',array('label' => false,'class'=>'form-control','placeholder'=>__('Bill Num'),'div'=>false));?>
 </div>
 <div class="col-md-4"><strong><?php echo __('Customer Phone');?></strong>
   <?php echo $this->Form->input('customer_phone',array('label' => false,'class'=>'form-control','placeholder'=>__('Customer Phone'),'div'=>false));?>
 </div>
 
 <div class="col-md-1 ">&nbsp;
           <button class="btn btn-default" type="submit"><i class="glyphicon glyphicon-search"></i> <?php echo __('Search');?></button>
	   
 </div>
 <div class="col-md-1">&nbsp;
 <?php echo$this->Html->link('<span class="fa fa-refresh"></span>&nbsp;'.__('Reset'),array('action'=>'index'),array('class'=>'btn btn-warning','escape'=>false));?>
 </div>
        </div>
    </div>
        <?php echo$this->Form->end(null);?>
        
        
        
        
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
                  <h3 class="box-title"><?php echo __('Return Medicine Data');?></h3>
                </div><!-- /.box-header -->
                 <div class="box-body table-responsive">
                 <?php echo $this->Form->create(array('name'=>'deleteallfrm','action' => 'deleteall'));?>
                  <!--<div class="box-body table-responsive no-padding">-->
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th><?php echo $this->Form->checkbox('checkbox', array('value'=>'deleteall','name'=>'selectAll','label'=>false,'id'=>'selectAll','hiddenField'=>false));?></th>
                        <th><?php echo $this->Paginator->sort('id', __('#'), array('direction' => 'desc'));?></th>
                        <th><?php echo $this->Paginator->sort('bill_num', __('Bill Number'), array('direction' => 'asc'));?></th>
			<th><?php echo $this->Paginator->sort('customer_phone', __('customer Phone'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('medicine_name', __('Medicine Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('quantity', __('Quantity'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('unitprice', __('Unit Products Price'), array('direction' => 'asc'));?></th>
			<th><?php echo __('Total Price');?></th>
                        <th><?php echo $this->Paginator->sort('created', __('Purchase Date'), array('direction' => 'asc'));?></th>
                        <th><?php echo __('Action');?></th>
                      </tr>
                    </thead>
                    <tbody >
                      <?php  foreach ($posts as $k=>$post):
                    $id=$post['Returnmedicine']['id'];?>
                    <tr>
                        <td><?php echo $this->Form->checkbox("$k.Returnmedicine.id",array('value' =>$id,'id'=>"DeleteCheckbox$id",'class'=>'chkselect'));?></td>
                        <td><?php echo $serialNo++;?></td>
                        <td><?php echo $post['Returnmedicine']['bill_num']; ?></td>
			<td><?php echo $post['Returnmedicine']['customer_phone']; ?></td>
                        <td><?php echo $post['Returnmedicine']['medicine_name']; ?></td>
                        <td width="10%" valign="top">
			<?php echo $this->Form->input("$k.Returnmedicine.actualQuantity",array('type'=>'hidden','label'=>false,'value' => $post['Returnmedicine']['quantity'],'id'=>"actualQuantity$id",'class'=>'form-control'));?>
			<?php echo $this->Form->input("$k.Returnmedicine.quantity",array('label'=>false,'type'=>'text','value' => $post['Returnmedicine']['quantity'],'id'=>"quantity$id",'class'=>'form-control'));?></td>
                        <td>
			 <?php echo $this->Form->input("$k.Returnmedicine.actualprice",array('type'=>'hidden','label'=>false,'value' => round($post['Returnmedicine']['unitprice'],2),'id'=>"actualprice$id",'class'=>'form-control'));?>
			<?php echo $this->Form->input("$k.Returnmedicine.price",array('readonly'=>'readonly','label'=>false,'type'=>'text','value' => round($post['Returnmedicine']['unitprice'],2),'id'=>"price$id",'class'=>'form-control'));?></td>
                        
			</td>
                        <td><?php echo $this->Form->input("$k.Returnmedicine.total",array('readonly'=>'readonly','label'=>false,'type'=>'text','value' => round($post['Returnmedicine']['unitprice']*$post['Returnmedicine']['quantity'],2),'id'=>"tprice$id",'class'=>'form-control'));?></td>
                        </td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Returnmedicine']['created']); ?></td>
                        <td >
                        <?php if($userPermissionArr['delete_right']){ echo $this->Html->Link('<span class="fa fa-exchange"></span>&nbsp;'.__(''),'javascript:void(0);',array('onclick'=>"check_perform_sreturn('$id');",'escape'=>false,'class'=>'btn btn-info'));}?>
                        </td>
                    </tr>
                    <script>
   $(document).ready(function(){
	   
	     
	    $( "#quantity<?php echo$id;?>" ).keyup(function() {
		 var price =$('#actualprice<?php echo$id;?>').val();	
	   
		var quantity = $('#quantity<?php echo$id;?>').val();
		var actualQuantity =$('#actualQuantity<?php echo$id;?>').val();	
        var unitPrice = $('#price<?php echo$id;?>').val(); 	
		
		
		
		if(parseInt(quantity)<=0 ||isNaN(quantity)==true || parseInt(quantity)>parseInt(actualQuantity)){
			
		        bootbox.alert('Insufficient quantity !');
				$('#quantity<?php echo$id;?>').val('<?php echo $post['Returnmedicine']['quantity']; ?>');
				var quantity = $('#quantity<?php echo$id;?>').val();
			    var total2 = (quantity*unitPrice);
				$('#tprice<?php echo$id;?>').val(total2);
		}
		else{
		var total = (quantity*unitPrice);
		
         //var total1=total.toLocaleString('en-US', {minimumFractionDigits: 2}); // 10,000.00
		$('#tprice<?php echo$id;?>').val(total);
		}
        	
	   });
	   
	   });
	   
	   </script>
                    
                    <?php endforeach; ?>
                    <?php unset($post);?>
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
  
  
  
  
 




