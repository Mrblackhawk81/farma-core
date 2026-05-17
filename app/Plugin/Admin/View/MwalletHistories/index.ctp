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
              <h3 class="box-title"><?php echo __('Wallet History');?></h3>
             </div>
            <div class="box-body">
        <div class="row">
        <div class="col-md-12">
            <div class="btn-group">
	    <?php echo $this->Html->link('<span class="fa fa-arrow-left"></span>&nbsp;'.__('Back'),array('controller'=>'Members','action'=>'index'),array('escape'=>false,'class'=>'btn btn-info'));?>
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
                  <h3 class="box-title"><?php echo __('Wallet History Data');?></h3>
                </div><!-- /.box-header -->
                 <div class="box-body table-responsive">
                 <?php echo $this->Form->create(array('name'=>'deleteallfrm','action' => 'deleteall'));?>
                  <!--<div class="box-body table-responsive no-padding">-->
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                       <tr>
                            <th><?php echo $this->Paginator->sort('id', __('#'), array('direction' => 'desc'));?></th>
                            <th><?php echo $this->Paginator->sort('Member.name', __('Name'), array('direction' => 'asc'));?></th>
			    <th><?php echo $this->Paginator->sort('Member.member_id', __('Customer ID'), array('direction' => 'asc'));?></th>
			    <th><?php echo $this->Paginator->sort('amount', __('Amount'), array('direction' => 'asc'));?></th>
			    <th><?php echo $this->Paginator->sort('type', __('Type'), array('direction' => 'asc'));?></th>
			    <th><?php echo $this->Paginator->sort('date', __('Date & Time'), array('direction' => 'asc'));?></th>
			    <th><?php echo $this->Paginator->sort('Remarks', __('Remarks'), array('direction' => 'asc'));?></th>
                        </tr>
                        
                    </thead>
                    <tbody >
                       <?php foreach ($record as $post):
                        $id=$post['MwalletHistory']['id'];?>
                        <tr>
                            <td><?php echo $serialNo++; ?></td>
                            <td><?php echo h($post['Member']['name']);?></td>
			    <td><?php echo h($post['Member']['member_id']);?></td>
			    <td><?php echo $currency.$post['MwalletHistory']['amount'];?></td>
			    <td><?php echo h($post['MwalletHistory']['type']);?></td>
			    <td><?php echo $this->Time->Format('d-m-Y h:i:s A',$post['MwalletHistory']['date']);?></td>
			    <td><?php echo h($post['MwalletHistory']['remarks']);?></td>
                        </tr>
                        <?php endforeach;?>
                        <?php unset($post);?>
			<tr>
				<th><?php echo __('Total Credit');?> </th>
				<th><?php echo __('Total Debit');?> </th>				
				<th colspan="5"><?php echo __('Balance');?></th>
			</tr>
			<tr>
				<th><?php if($mWallet){echo$currency.$mWallet['Mwallet']['credit'];}?></th>
				<th><?php if($mWallet){echo$currency.$mWallet['Mwallet']['debit'];}?></th>
				<th colspan="6"><?php if($mWallet){echo$currency.$mWallet['Mwallet']['balance'];}?></th>
			</tr>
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
  
  
  
  
 




