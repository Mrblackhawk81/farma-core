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
              <h3 class="box-title"><?php echo __('Manage Sold Medicine');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
                <?php echo $this->Html->link('<span class="fa fa-download"></span>&nbsp;'.__('Download Sold Medicine'),array('action'=>'export'),array('escape' => false,'class'=>'btn btn-info'));?>
                <?php if($userPermissionArr['delete_right']){ echo $this->Html->link('<span class="fa fa-trash"></span>&nbsp;'.__('Delete'),'javascript:void(0);',array('name'=>'deleteallfrm','id'=>'deleteallfrm','onclick'=>'check_perform_delete();','escape'=>false,'class'=>'btn btn-danger'));}?>
            </div>
        </div>
        <?php
        if($userPermissionArr['search_right'])
        {
            echo $this->element('pagination');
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
                  <h3 class="box-title"><?php echo __('Manage Sold Medicine Data');?></h3>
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
                        <th><?php echo $this->Paginator->sort('medicine_name', __('Medicine Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('quantity', __('Quantity'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('price', __('Price'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('discount', __('Discount (%)'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('tax', __('Tax (%)'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('total', __('Total'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('created', __('Purchase date'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('customer_name', __('Customer Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('customer_phone', __('Customer Contact'), array('direction' => 'asc'));?></th>
                        <th><?php echo __('Action');?></th>
                      </tr>
                    </thead>
                    <tbody >
                      <?php  foreach ($posts as $post1):
                    
                    $billNum=$post1['Managesold']['bill_num'];
                    $record=$this->Function->checkbill($billNum);
                    $id=$this->Function->checkid($billNum);
		    $finaltotal=$this->Function->finaltotal($billNum);
                     ?>
                      <?php $total=0;$quantity=0; foreach ($record as $post):$total=$total+$post['Soldbilling']['actualprice'];$cashBack=$post['Soldbilling']['cashback'];$quantity=$quantity+$post['Soldbilling']['quantity'];$finaldiscount=$post['Soldbilling']['finaldiscount'];$finaltax=$post['Soldbilling']['finaltax'];?>
                    <tr>
		        
                        <td><?php echo $this->Form->checkbox(false,array('value' => $post['Soldbilling']['id'],'name'=>'data[Soldbilling][id][]','id'=>"DeleteCheckbox$id",'class'=>'chkselect'));?></td>
                        <td><?php echo $serialNo++;?></td>
                        <td><?php echo $post['Soldbilling']['bill_num']; ?></td>
                        <td><?php echo $post['Soldbilling']['medicine_name']; ?></td>
                        <td><?php echo $post['Soldbilling']['quantity']; ?></td>
                        <td><?php echo $currency.' '.number_format($post['Soldbilling']['price'],2); ?></td>
                        <td><?php echo $post['Soldbilling']['discount']; ?></td>
                        <td><?php echo $post['Soldbilling']['tax']; ?></td>
                        <td><?php echo $currency.' '.number_format($post['Soldbilling']['actualprice'],2); ?></td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Soldbilling']['created']); ?></td>
                        <td><?php echo $post['Soldbilling']['customer_name']; ?></td>
                        <td><?php echo $post['Soldbilling']['customer_phone']; ?></td>
                        <td >
                        <?php echo $this->Html->link('<span class="fa fa-print"></span>&nbsp;'.__(''),array('action'=>'printsoldbill',$billNum),array('class'=>'btn btn-default','target'=>'_blank','escape'=>false));?>
                        <?php if($userPermissionArr['delete_right']){ echo $this->Html->Link('<span class="fa fa-trash"></span>&nbsp;'.__(''),'javascript:void(0);',array('onclick'=>"check_perform_sdelete('$id');",'escape'=>false,'class'=>'btn btn-danger'));}?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php unset($post);?>
                    <tr>
										<td></td>
										<td></td>
										<td></td><td></td>
										<td><?php echo __('Q');?>=<?php echo$quantity;?></td>
										<td></td>
										
										
										<td><?php echo __('F.D');?>=<?php
                                                                                         echo $finaldiscount;
                                                                                 ?>
										 <?php echo __('CashBack');?>=<?php echo$cashBack;?></td>
										<td><?php echo __('F.T');?>=<?php 
                                                                                           echo $finaltax;
                                                                                 ?></td>
										<td>
										<?php echo __('T');?>=<?php 
                                                                                         echo number_format($total,2);
                                                                                  ?>
										
										<?php echo __('F.T');?>=<?php 
                                                                                         echo number_format($finaltotal,2);
                                                                                  ?>
										</td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										</tr>
										
                    
                    <?php endforeach; ?>
                    <?php unset($post1);?>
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
            echo $this->element('pagination');
        }
        else{
            echo $this->element('pagination',array('IsSearch'=>'No'));
        }
?>

        </section><!-- /.content -->
      
   
  </div><!-- /.ajax div -->
  
  
  
  
 




