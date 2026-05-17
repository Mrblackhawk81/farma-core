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
              <h3 class="box-title"><?php echo __('Supplier Report');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
                <?php echo $this->Html->link('<span class="fa fa-download"></span>&nbsp;'.__('Download Supplier Report'),array('controller'=>'Supplierreports','action'=>'export'),array('escape' => false,'class'=>'btn btn-info'));?>
                <?php //if($userPermissionArr['delete_right']){ echo $this->Html->link('<span class="fa fa-trash"></span>&nbsp;'.__('Delete'),'javascript:void(0);',array('name'=>'deleteallfrm','id'=>'deleteallfrm','onclick'=>'check_perform_delete();','escape'=>false,'class'=>'btn btn-danger'));}?>
            </div>
        </div>
        
        <?php echo$this->Form->create('Supplierreport',array('action'=>'index'));?>
   <div class="row"> <br/><br/>    
 <div class="col-md-12">
 <div class="col-md-4"><strong><?php //echo __('Set Warning Quantity (<=)');?></strong>
   <?php //echo $this->Form->input('qty',array('label' => false,'class'=>'form-control','placeholder'=>__('Set Warning Quantity'),'div'=>false));?>
 </div>
 <div class="col-md-4"><strong><?php //echo __('Set Expiry Month');?></strong>
   <?php //echo $this->Form->input('expiry',array('label' => false,'class'=>'form-control','placeholder'=>__('Set Expiry Month'),'div'=>false));?>
 </div>
 <div class="col-md-1">&nbsp;
          <!-- <button class="btn btn-default" type="submit"><i class="glyphicon glyphicon-search"></i> <?php //echo __('Search');?></button>-->
	   
 </div>
 <div class="col-md-1">&nbsp;
 <?php //echo$this->Html->link('<span class="fa fa-refresh"></span>&nbsp;'.__('Reset'),array('action'=>'index'),array('class'=>'btn btn-warning','escape'=>false));?>
 </div>
        </div>
    </div>
        <?php echo$this->Form->end(null);?>
        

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
                  <h3 class="box-title"><?php echo __('Supplier Report Data');?></h3>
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
                        <th><?php echo $this->Paginator->sort('Supplier.name', __('Supplier Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('Supplier.address', __('Supplier Address'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('Supplier.mobile', __('Supplier Mobile'), array('direction' => 'asc'));?></th>
			<th><?php echo $this->Paginator->sort('Supplier.store_name', __('Supplier Store Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('name', __('Medicine Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('qty', __('Quantity'), array('direction' => 'asc'));?></th>
			<th><?php echo $this->Paginator->sort('price', __('Price'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('created', __('Purchase Date'), array('direction' => 'asc'));?></th>
                        
                      </tr>
                    </thead>
                    <tbody >
                      <?php  foreach ($posts as $post):
                    $id=$post['Supplierreport']['id'];?>
                    <tr>
                        <td><?php echo $this->Form->checkbox(false,array('value' => $post['Supplierreport']['id'],'name'=>'data[Supplierreport][id][]','id'=>"DeleteCheckbox$id",'class'=>'chkselect'));?></td>
                        <td><?php echo $serialNo++;?></td>
                        <td><?php echo $post['Supplierreport']['invoice_no']; ?></td>
                        <td><?php echo $post['Supplier']['name']; ?></td>
                        <td><?php echo $post['Supplier']['address']; ?></td>
                        <td><?php echo $post['Supplier']['mobile']; ?></td>
			<td><?php echo $post['Supplier']['store_name']; ?></td>
                        <td><?php echo $post['Supplierreport']['name']; ?></td>
                        <td><?php echo $post['Supplierreport']['qty'];?></td>
                        <td><?php echo $currency.' '.$post['Supplierreport']['price'];?></td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Supplierreport']['created']); ?></td>
                        
                    </tr>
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
            echo $this->element('pagination');
        }
        else{
            echo $this->element('pagination',array('IsSearch'=>'No'));
        }
?>

        </section><!-- /.content -->
      
   
  </div><!-- /.ajax div -->
  
  
  
  
 




