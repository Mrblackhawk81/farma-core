<div class="container">
<div class="row">
<?php echo $this->Session->flash();?>
    <div class="col-md-12">
        <div class="panel panel-default mrg">
            <div class="panel-heading"><?php echo __('Customer Wallet');?><?php if(!$isError){?><button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button><?php }?></div>
                <div class="panel-body">
					<?php echo $this->Form->create('Member', array( 'controller' => 'Members', 'action' => "mwallet/$id",'name'=>'post_req','id'=>'post_req','class'=>'form-horizontal'));?>
					
						<div class="panel panel-default">
							<div class="panel-heading"><strong><small class="text-danger"><?php echo __('');?></small></strong></div>
		  <div class="panel-body">
		  <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small><?php echo __('Customer ID');?></small></label>
                        <div class="col-sm-9">
                        <?php echo h($post['Member']['member_id']);?>
                        </div>
                    </div>
                   
		   <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small><?php echo __('Email');?></small></label>
                        <div class="col-sm-9">
                        <?php echo h($post['Member']['email']);?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small><?php echo __('Name');?></small></label>
                        <div class="col-sm-9">
                            <?php echo h($post['Member']['name']);?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small><?php echo __('Mobile');?></small></label>
                        <div class="col-sm-9">
                            <?php echo h($post['Member']['mobile']);?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small><?php echo __('Balance');?></small></label>
                        <div class="col-sm-9">
                            <?php echo $currency.$balance;?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small><?php echo __('Amount');?></small></label>
                        <div class="col-sm-3">
                            <?php echo $this->Form->input('amount',array('required'=>true,'label' => false,'class'=>'form-control','placeholder'=>__('Amount'),'autocomplete'=>'off','div'=>false));?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small><?php echo __('Action');?></small></label>
                            <div class="col-sm-3">
                                <?php echo $this->Form->select('action',array("CR"=>__("Added"),"DR"=>__("Deducted")),array('required'=>true,'empty'=>__("Please Select"),'label' => false,'class'=>'form-control','div'=>false));?>
                            </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small><?php echo __('Remarks');?></small></label>
                        <div class="col-sm-3">
                            <?php echo $this->Form->textarea('remarks',array('label' => false,'class'=>'form-control validate[required]','placeholder'=>__('Remarks'),'div'=>false));?>
                        </div>
                    </div>
		        
		  </div>
		</div>
                    
                        <div class="form-group text-left">
                        <div class="col-sm-offset-4 col-sm-6">                            
                            <?php echo$this->Form->button('<span class="fa fa-refresh"></span>&nbsp;'.__('Update'),array('class'=>'btn btn-success','escpae'=>false));?>
			<?php if(!$isError){?><button type="button" class="btn btn-danger" data-dismiss="modal"><span class="fa fa-remove"></span>&nbsp;<?php echo __('Cancel');?></button><?php }else{
			echo$this->Html->link('<span class="fa fa-close"></span>&nbsp;'.__('Close'),array('action'=>'index'),array('class'=>'btn btn-danger','escape'=>false));}?>
                        </div>
                    </div>
                <?php echo$this->Form->end();?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>