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
              <h3 class="box-title"><?php echo __('Manage Return To Supplier');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
                <?php echo $this->Html->link('<span class="fa fa-download"></span>&nbsp;'.__('Download Return Supplier'),array('action'=>'export'),array('escape' => false,'class'=>'btn btn-info'));?>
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
                  <h3 class="box-title"><?php echo __('Manage Return To Supplier Data');?></h3>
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
                        <th><?php echo $this->Paginator->sort('Supplier.mobile', __('Supplier Mobile'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('medicine_name', __('Medicine Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('qty', __('Quantity'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('price_one_piece', __('Price Per Piece'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('price', __('Price'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('expiry', __('Expiry Date'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('created', __('Return date'), array('direction' => 'asc'));?></th>
                        <th><?php echo __('Action');?></th>
                      </tr>
                    </thead>
                    <tbody >
                      <?php  foreach ($posts as $post):
                    $id=$post['Managereturnsupplier']['id'];
                    $invoiceNo=$post['Managereturnsupplier']['invoice_no'];?>
                    <tr>
                        <td><?php echo $this->Form->checkbox(false,array('value' => $post['Managereturnsupplier']['id'],'name'=>'data[Managereturnsupplier][id][]','id'=>"DeleteCheckbox$id",'class'=>'chkselect'));?></td>
                        <td><?php echo $serialNo++;?></td>
                        <td><?php echo $post['Managereturnsupplier']['invoice_no']; ?></td>
                        <td><?php echo $post['Supplier']['mobile']; ?></td>
                        <td><?php echo $post['Managereturnsupplier']['medicine_name']; ?></td>
                        <td><?php echo $post['Managereturnsupplier']['qty']; ?></td>
                        <td><?php echo $currency.' '.number_format($post['Managereturnsupplier']['price_one_piece'],2); ?></td>
                        <td><?php echo $currency.' '.number_format($post['Managereturnsupplier']['price'],2); ?></td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Managereturnsupplier']['expiry']); ?></td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Managereturnsupplier']['created']); ?></td>
                        <td >
                        <?php echo $this->Html->link('<span class="fa fa-print"></span>&nbsp;'.__(''),array('action'=>'printsupplierbill',$invoiceNo),array('class'=>'btn btn-default','target'=>'_blank','escape'=>false));?>
                        <?php if($userPermissionArr['delete_right']){ echo $this->Html->Link('<span class="fa fa-trash"></span>&nbsp;'.__(''),'javascript:void(0);',array('onclick'=>"check_perform_sdelete('$id');",'escape'=>false,'class'=>'btn btn-danger'));}?>
                        </td>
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
  
  
  
  
 




