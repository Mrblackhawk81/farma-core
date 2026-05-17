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
              <h3 class="box-title"><?php echo __('My Awards');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        
        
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
                  <h3 class="box-title"><?php echo __('Awards List');?></h3>
                </div><!-- /.box-header -->
                 <div class="box-body table-responsive">
                 <?php echo $this->Form->create(array('name'=>'deleteallfrm','action' => 'deleteall'));?>
                  <!--<div class="box-body table-responsive no-padding">-->
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th><?php echo $this->Paginator->sort('id', __('#'), array('direction' => 'desc'));?></th>
                        <th><?php echo $this->Paginator->sort('Myaward.name', __('Award'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('Myaward.gift_item', __('Gift'), array('direction' => 'asc'));?></th>
                        <th><?php echo $this->Paginator->sort('Myaward.cash_price', __('Cash Price'), array('direction' => 'asc'));?></th>
                         <th><?php echo $this->Paginator->sort('Myaward.date', __('For The Month'), array('direction' => 'asc'));?></th>
                        
                      </tr>
                    </thead>
                    <tbody >
                      <?php  foreach ($posts as $post):
                    $id=$post['Myaward']['id'];?>
                    <tr>
                        <td><?php echo $serialNo++;?></td>
                        <td><?php if($post['Myaward']['name']){ echo $post['Myaward']['name'];}else{echo __('Not Specified');} ?></td>
                        <td><?php if($post['Myaward']['gift_item']){ echo $post['Myaward']['gift_item'];}else{echo __('Not Specified');} ?></td>
                        <td><?php if($post['Myaward']['cash_price']){ echo $currency.''.$post['Myaward']['cash_price'];}else{echo __('Not Specified');} ?></td>
                        <td><?php if($post['Myaward']['date']){ echo $this->Time->format('F Y',$post['Myaward']['date']);}else{echo __('Not Specified');}?></td>
                        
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
              <?php  echo $this->element('pagination');?>

          </div><!-- /.row -->
          
        </section><!-- /.content -->
      
   
  </div><!-- /.ajax div -->
  
  
  
  
 




