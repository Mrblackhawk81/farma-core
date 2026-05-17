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
              <h3 class="box-title"><?php echo __('My Leaves');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
                <?php echo $this->Html->link('<span class="fa fa-rocket"></span>&nbsp;'.__('Apply Leave'),array('controller'=>'Myleaves','action'=>'add'),array('escape'=>false,'class'=>'btn btn-success'));?>
                </div>
        </div>
        
      
       </div>
<?php echo $this->Session->flash();?>
        <!-- Main content -->
        <section class="content">
            <div class="row">
              <?php
        echo $this->element('pagination');
        $pageParams = $this->Paginator->params();
        $limit = $pageParams['limit'];
        $page = $pageParams['page'];
        $serialNo = 1*$limit*($page-1)+1;?>
             <div class="col-xs-12">
                <div class="box">
                <div class="box-header">
                  <h3 class="box-title"><?php echo __('My Leaves List');?></h3>
                </div><!-- /.box-header -->
                 <div class="box-body table-responsive">
                 <?php echo $this->Form->create(array('name'=>'deleteallfrm','action' => 'deleteall'));?>
                  <!--<div class="box-body table-responsive no-padding">-->
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th><?php echo $this->Paginator->sort('id', __('#'), array('direction' => 'desc'));?></th>
                        <th><?php echo $this->Paginator->sort('leavetype_id', __('Leave Type'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('leave_date', __('Date'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('reason', __('Reason'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('created', __('Applied On'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('status', __('Status'), array('direction' => 'asc'));?></th>
                        
                      </tr>
                    </thead>
                    <tbody >
                      <?php  foreach ($posts as $post):
                    $id=$post['Myleafe']['id'];?>
                    <tr>
                         <td><?php echo $serialNo++;?></td>
                         <td><?php if($post['Leavetype']['name']){echo $post['Leavetype']['name'];}else{echo __('Not Specified');} ?></td>
                         <td><?php if($post['Myleafe']['leave_date']){echo $this->Time->format($dtFormat,$post['Myleafe']['leave_date']);}else{echo __('Not Specified');} ?></td>
                         <td><?php if($post['Myleafe']['reason']){echo $post['Myleafe']['reason'];}else{echo __('Not Specified');} ?></td>
                        <td><?php if($post['Myleafe']['created']){echo $this->Time->format($dtFormat,$post['Myleafe']['created']);}else{echo __('Not Specified');} ?></td>
                        <td><span class="label label-<?php if($post['Myleafe']['status']=="Approved")echo"success";elseif($post['Myleafe']['status']=="Pending")echo"warning";else echo"danger";?>"><?php echo __($post['Myleafe']['status']); ?></span></td>
                       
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
              <?php   echo $this->element('pagination');?>
          </div><!-- /.row -->
          

        </section><!-- /.content -->
      
   
  </div><!-- /.ajax div -->
  
  
  
  
 




