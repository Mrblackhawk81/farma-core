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
              <h3 class="box-title"><?php echo __('Products');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
                <?php $url=$this->Html->url(array('controller'=>'Products'));if($userPermissionArr['save_right']){ echo $this->Html->link('<span class="fa fa-plus"></span>&nbsp;'.__('Add New Product'),array('controller'=>'Products','action'=>'add'),array('escape'=>false,'class'=>'btn btn-success'));}?>
                <?php echo $this->Html->link('<span class="fa fa-download"></span>&nbsp;'.__('Download All Products'),array('controller'=>'Products','action'=>'export'),array('escape' => false,'class'=>'btn btn-info'));?>
                <?php //if($userPermissionArr['update_right']){ echo $this->Html->link('<span class="fa fa-edit"></span>&nbsp;'.__('Edit'),'javascript:void(0);',array('name'=>'editallfrm','id'=>'editallfrm','onclick'=>"check_perform_edit('$url');",'escape'=>false,'class'=>'btn btn-warning'));}?>
                <?php if($userPermissionArr['delete_right']){ echo $this->Html->link('<span class="fa fa-trash"></span>&nbsp;'.__('Delete'),'javascript:void(0);',array('name'=>'deleteallfrm','id'=>'deleteallfrm','onclick'=>'check_perform_delete();','escape'=>false,'class'=>'btn btn-danger'));}?>
            </div>
        </div>
        
        <?php echo$this->Form->create('Product',array('action'=>'index'));?>
   <div class="row"> <br/><br/>    
 <div class="col-md-12">
 <div class="col-md-4"><strong><?php echo __('Set Warning Quantity (<=)');?></strong>
   <?php echo $this->Form->input('qty',array('label' => false,'class'=>'form-control','placeholder'=>__('Set Warning Quantity'),'div'=>false));?>
 </div>
 <div class="col-md-4"><strong><?php echo __('Set Expiry Month');?></strong>
   <?php echo $this->Form->input('expiry_date',array('type'=>'text','label' => false,'class'=>'form-control','placeholder'=>__('Set Expiry Month'),'div'=>false));?>
 </div>
 <div class="col-md-1">&nbsp;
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
                  <h3 class="box-title"><?php echo __('Product Data');?></h3>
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
                        <th><?php echo $this->Paginator->sort('batch_no', __('Batch No'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('rack_id', __('Rack'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('category_id', __('Category'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('name', __('Medicine Name'), array('direction' => 'asc'));?></th>
                        <th><?php echo __('Quantity');?></th>
                        <th><?php echo $this->Paginator->sort('qty', __('Remaining Quantity'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('expiry_date', __('Expiry Date'), array('direction' => 'asc'));?></th>
                        <th><?php echo __('Action');?></th>
                      </tr>
                    </thead>
                    <tbody >
                      <?php  foreach ($posts as $post):
                    $id=$post['Product']['id'];?>
                    <tr>
                        <td><?php echo $this->Form->checkbox(false,array('value' => $post['Product']['id'],'name'=>'data[Product][id][]','id'=>"DeleteCheckbox$id",'class'=>'chkselect'));?></td>
                        <td><?php echo $serialNo++;?></td>
                        <td><?php echo $post['Product']['invoice_no']; ?></td>
                        <td><?php echo $post['Product']['batch_no']; ?></td>
                        <td><?php echo $post['Rack']['name']; ?></td>
                        <td><?php echo $post['Category']['name']; ?></td>
                        <td><?php echo $post['Product']['name']; ?></td>
                        <td><?php echo $post['Product']['packet']*$post['Product']['quantity_piece']; ?></td>
                        <td><label class='label label-danger'><?php echo $post['Product']['qty']; ?></label></td>
                        <td><label class='label label-danger'><?php echo $this->Time->format($dtFormat,$post['Product']['expiry_date']); ?></label></td>
                        <td >
                        <?php //if($userPermissionArr['update_right']){ echo $this->Html->link('<span class="fa fa-edit"></span>&nbsp;'.__('Edit'),'javascript:void(0);',array('name'=>'editallfrm','onclick'=>"check_perform_sedit('$url','$id');",'escape'=>false,'class'=>'btn btn-warning'));}?>
                        <?php echo $this->Html->link('<span class="fa fa-eye"></span>','javascript:void(0)',array('onclick'=>"show_modal('$url/View/$id');",'escape'=>false,'class'=>'btn btn-info'));?>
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
  
  
  
  
 




