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
              <h3 class="box-title"><?php echo __('Manage Return Medicine');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
                <?php echo $this->Html->link('<span class="fa fa-download"></span>&nbsp;'.__('Download Return Medicine'),array('action'=>'export'),array('escape' => false,'class'=>'btn btn-info'));?>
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
                  <h3 class="box-title"><?php echo __('Manage Return Medicine Data');?></h3>
                </div><!-- /.box-header -->
                 <div class="box-body table-responsive">
                 <?php echo $this->Form->create(array('name'=>'deleteallfrm','action' => 'deleteall'));?>
                  <!--<div class="box-body table-responsive no-padding">-->
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th><?php echo $this->Form->checkbox('checkbox', array('value'=>'deleteall','name'=>'selectAll','label'=>false,'id'=>'selectAll','hiddenField'=>false));?></th>
                        <th><?php echo $this->Paginator->sort('id', __('#'), array('direction' => 'desc'));?></th>
                        <th><?php echo $this->Paginator->sort('bill_num', __('Bill Num'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('medicine_name', __('Medicine Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('Quantity', __('Quantity'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('price', __('Price'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('total', __('Total'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('doctor_name', __('Doctor Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('customer_name', __('Customer Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('customer_phone', __('Customer Phone'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('created', __('Return date'), array('direction' => 'asc'));?></th>
                        <th><?php echo __('Action');?></th>
                      </tr>
                    </thead>
                    <tbody >
                      <?php  foreach ($posts as $post):
                    $id=$post['Managereturnmedicine']['id'];
                    $bill_num=$post['Managereturnmedicine']['bill_num'];?>
                    <tr>
                        <td><?php echo $this->Form->checkbox(false,array('value' => $post['Managereturnmedicine']['id'],'name'=>'data[Managereturnmedicine][id][]','id'=>"DeleteCheckbox$id",'class'=>'chkselect'));?></td>
                        <td><?php echo $serialNo++;?></td>
                        <td><?php echo $post['Managereturnmedicine']['bill_num']; ?></td>
                        <td><?php echo $post['Managereturnmedicine']['medicine_name']; ?></td>
                        <td><?php echo $post['Managereturnmedicine']['quantity']; ?></td>
                        <td><?php echo $currency.' '.number_format($post['Managereturnmedicine']['price'],2); ?></td>
                        <td><?php echo $currency.' '.number_format($post['Managereturnmedicine']['total'],2); ?></td>
                        <td><?php echo $post['Managereturnmedicine']['doctor_name']; ?></td>
                        <td><?php echo $post['Managereturnmedicine']['customer_name']; ?></td>
                        <td><?php echo $post['Managereturnmedicine']['customer_phone']; ?></td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Managereturnmedicine']['created']); ?></td>
                        <td >
                        <?php echo $this->Html->link('<span class="fa fa-print"></span>&nbsp;'.__(''),array('action'=>'printmedicinebill',$bill_num),array('class'=>'btn btn-default','target'=>'_blank','escape'=>false));?>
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
  
  
  
  
 




