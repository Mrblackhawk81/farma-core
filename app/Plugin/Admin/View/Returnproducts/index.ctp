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
              <h3 class="box-title"><?php echo __('Return Product To Supplier');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
                <?php if($userPermissionArr['delete_right']){ echo $this->Html->link('<span class="fa fa-exchange"></span>&nbsp;'.__('Return'),'javascript:void(0);',array('name'=>'deleteallfrm','id'=>'deleteallfrm','onclick'=>'check_perform_return();','escape'=>false,'class'=>'btn btn-info'));}?>
            </div>
        </div>
        
        <?php echo$this->Form->create('Returnproduct',array('action'=>'index'));?>
   <div class="row"> <br/><br/>    
 <div class="col-md-12">
 <div class="col-md-4"><strong><?php echo __('Invoice No');?></strong>
   <?php echo $this->Form->input('invoice_no',array('label' => false,'class'=>'form-control','placeholder'=>__('Invoice No'),'div'=>false));?>
 </div>
 <div class="col-md-4"><strong><?php echo __('Supplier Mobile');?></strong>
   <?php echo $this->Form->input('mobile',array('label' => false,'class'=>'form-control','placeholder'=>__('Supplier Mobile'),'div'=>false));?>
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
                  <h3 class="box-title"><?php echo __('Return Product To Supplier Data');?></h3>
                </div><!-- /.box-header -->
                 <div class="box-body table-responsive">
                 <?php echo $this->Form->create(array('name'=>'deleteallfrm','action' => 'deleteall'));?>
                  <!--<div class="box-body table-responsive no-padding">-->
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th><?php echo $this->Form->checkbox('checkbox', array('value'=>'deleteall','name'=>'selectAll','label'=>false,'id'=>'selectAll','hiddenField'=>false));?></th>
                        <th><?php echo $this->Paginator->sort('id', __('#'), array('direction' => 'desc'));?></th>
                        <th><?php echo $this->Paginator->sort('invoice_no', __('Invoice No'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('name', __('Medicine Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('qty', __('Quantity'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('expiry_date', __('Expiry Date'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('Supplier.mobile', __('Supplier Mobile'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('price_one_piece', __('Price Per Piece'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('purchase_date', __('Purchase Date'), array('direction' => 'asc'));?></th>
                        
                        <th><?php echo __('Action');?></th>
                      </tr>
                    </thead>
                    <tbody >
                      <?php  foreach ($posts as $k=>$post):
                    $id=$post['Returnproduct']['id'];?>
                    <tr>
                        <td><?php echo $this->Form->checkbox("$k.Returnproduct.id",array('value' =>$id,'id'=>"DeleteCheckbox$id",'class'=>'chkselect'));?></td>
                        <td><?php echo $serialNo++;?></td>
                        <td><?php echo $post['Returnproduct']['invoice_no']; ?></td>
                        <td><?php echo $post['Returnproduct']['name']; ?></td>
                        <td width="10%" valign="top"><?php echo $this->Form->input("$k.Returnproduct.qty",array('label'=>false,'type'=>'text','value' => $post['Returnproduct']['qty'],'id'=>"quantity$id",'class'=>'form-control'));?></td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Returnproduct']['expiry_date']); ?></td>
                        <td><?php echo $post['Supplier']['mobile']; ?></td>
                        <td><?php echo $currency.' '.number_format($post['Returnproduct']['price_one_piece'],2); ?></td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Returnproduct']['purchase_date']); ?></td>
                        <td >
                        <?php if($userPermissionArr['delete_right']){ echo $this->Html->Link('<span class="fa fa-exchange"></span>&nbsp;'.__(''),'javascript:void(0);',array('onclick'=>"check_perform_sreturn('$id');",'escape'=>false,'class'=>'btn btn-info'));}?>
                        </td>
                    </tr>
                    <script>
   $(document).ready(function(){
	   
	   
	    $( "#quantity<?php echo$id;?>" ).keyup(function() {
			
	    var quantity = $('#quantity<?php echo$id;?>').val();
		var actualQuantity="<?php echo $post['Returnproduct']['qty']; ?>";
		if(isNaN(quantity)==true)
		{
			alert('Invalid Quantity !');
			$('#quantity<?php echo$id;?>').val('<?php echo $post['Returnproduct']['qty']; ?>');
		}	
	    if(parseInt(quantity)>parseInt(actualQuantity))
        {
               alert('Invalid Quantity !');
               $('#quantity<?php echo$id;?>').val('<?php echo $post['Returnproduct']['qty']; ?>');
        }
		if(parseInt(quantity)<=0 ){
		        alert('Insufficient quantity !');
				$('#quantity<?php echo$id;?>').val('<?php echo $post['Returnproduct']['qty']; ?>');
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
  
  
  
  
 




