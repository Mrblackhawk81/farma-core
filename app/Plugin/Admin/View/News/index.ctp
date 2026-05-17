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
              <h3 class="box-title"><?php echo __('Notice Board');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
                <?php $url=$this->Html->url(array('controller'=>'News'));if($userPermissionArr['save_right']){ echo $this->Html->link('<span class="fa fa-plus"></span>&nbsp;'.__('Add New Notice'),array('controller'=>'news','action'=>'add'),array('escape'=>false,'class'=>'btn btn-success'));}?>
                <?php if($userPermissionArr['update_right']){ echo $this->Html->link('<span class="fa fa-edit"></span>&nbsp;'.__('Edit'),'javascript:void(0);',array('name'=>'editallfrm','id'=>'editallfrm','onclick'=>"check_perform_edit('$url');",'escape'=>false,'class'=>'btn btn-warning'));}?>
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
                  <h3 class="box-title"><?php echo __('Notice Board Data');?></h3>
                </div><!-- /.box-header -->
                 <div class="box-body table-responsive">
                 <?php echo $this->Form->create(array('name'=>'deleteallfrm','action' => 'deleteall'));?>
                  <!--<div class="box-body table-responsive no-padding">-->
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                       <tr>
                            <th><?php echo $this->Form->checkbox('checkbox', array('value'=>'deleteall','name'=>'selectAll','label'=>false,'id'=>'selectAll','hiddenField'=>false));?></th>
                            <th><?php echo $this->Paginator->sort('id', __('#'), array('direction' => 'desc'));?></th>
                            <th><?php echo $this->Paginator->sort('news_title', __('Title'), array('direction' => 'asc'));?></th>
                            <th><?php echo $this->Paginator->sort('status', __('Status'), array('direction' => 'asc'));?></th>
                            <th><?php echo __('Action');?></th>
                        </tr>
                    </thead>
                    <tbody >
                       <?php foreach ($News as $post):
                        $id=$post['News']['id'];?>
                    <tr>
                            <td><?php echo $this->Form->checkbox(false,array('value' => $post['News']['id'],'name'=>'data[News][id][]','id'=>"DeleteCheckbox$id",'class'=>'chkselect'));?></td>
                            <td><?php echo $serialNo++; ?></td>
                            <td><?php echo h($post['News']['news_title']); ?></td>
                            <td><span class="label label-<?php if($post['News']['status']=="Active")echo"success";else echo"danger";?>"><?php echo __($post['News']['status']); ?></span></td>
                            <td>
			     <?php if($userPermissionArr['update_right']){ echo $this->Html->link('<span class="fa fa-edit"></span>&nbsp;'.__('Edit'),'javascript:void(0);',array('name'=>'editallfrm','onclick'=>"check_perform_sedit('$url','$id');",'escape'=>false,'class'=>'btn btn-warning'));}?>
                             <?php if($userPermissionArr['delete_right']){ echo $this->Html->Link('<span class="fa fa-trash"></span>&nbsp;'.__('Delete'),'javascript:void(0);',array('onclick'=>"check_perform_sdelete('$id');",'escape'=>false,'class'=>'btn btn-danger'));}?>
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
  
  
  
  
 




