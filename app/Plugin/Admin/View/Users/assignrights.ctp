 <?php $url=$this->Html->url(array('controller'=>'Users','action'=>'assignrightsedit'));?>

        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title"><?php echo __('Level User');?></h3>
             </div>
            <div class="box-body">
	   <?php $url=$this->Html->url(array('controller'=>'Users','action'=>'assignrightsedit'));?>
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
            <p><?php
            $url=$this->Html->url(array('controller'=>'Users','action'=>'assignrightsedit'));
            $url1=str_replace("/assignrights","",$this->Html->url(array('controller'=>'Users'))); echo $this->Html->link('<span class="fa fa-plus"></span>&nbsp;'.__('Add New Level'),'javascript:void(0);',array('name'=>'add','id'=>'add','onclick'=>"check_perform_add('$url1/leveladd');",'escape'=>false,'class'=>'btn btn-success'));?>
            <?php echo $this->Html->link('<span class="fa fa-trash"></span>&nbsp;Delete','javascript:void(0);',array('name'=>'deleteallfrm','id'=>'deleteallfrm','onclick'=>'check_perform_delete();','escape'=>false,'class'=>'btn btn-danger'));?>
            <?php echo $this->Html->link('<span class="fa fa-arrow-left"></span>&nbsp;'.__('Back To Users'),array('controller' => 'Users','action'=>'index'),array('escape' => false,'class'=>'btn btn-info'));?>
            </p>
            </div>
        </div>
               </div>
<?php echo $this->Session->flash();?>
        <!-- Main content -->
        <section class="content">
            <div class="row">
             <div class="col-xs-12">
                <div class="box">
                <div class="box-header">
                  <h3 class="box-title"><?php echo __('Level User Data');?></h3>
                </div><!-- /.box-header -->
                 <div class="box-body table-responsive">
		 <?php echo $this->Form->create(array('name'=>'deleteallfrm','action' => 'deletelevel'));?>
                 <!--<div class="box-body table-responsive no-padding">-->
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                            <th><?php echo $this->Form->checkbox('checkbox', array('value'=>'deleteall','name'=>'selectAll','label'=>false,'id'=>'selectAll','hiddenField'=>false));?></th>
                            <th><?php echo __('#');?></th>
			    <th><?php echo __('Level Name');?></th>
                            <th><?php echo __('Action');?></th>
                        </tr>
                        <?php $serialNo=1;
			foreach ($Ugroup as $k=>$post):
                        $id=$post['Ugroup']['id'];?>
                        <tr>
                            <td><?php echo $this->Form->checkbox(false,array('value' => $post['Ugroup']['id'],'name'=>'data[Ugroup][id][]','id'=>"DeleteCheckbox$id",'class'=>'chkselect'));?></td>
                            <td><?php echo$serialNo++;?></td>
			    <td><?php echo h($post['Ugroup']['name']);?></td>
                            <td><?php echo $this->Html->link('<span class="fa fa-edit"></span>&nbsp;'.__('Set Permission'),'javascript:void(0);',array('name'=>'editallfrm','onclick'=>"show_modal('$url/$id');",'escape'=>false,'class'=>'btn btn-warning'));?>
                            <?php echo $this->Html->Link('<span class="fa fa-trash"></span>&nbsp;'.__('Delete'),'javascript:void(0);',array('onclick'=>"check_perform_sdelete('$id');",'class'=>'btn btn-danger','escape'=>false));?></td>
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
           

        </section><!-- /.content -->
      
   

  
  
  
  
 




