<div class="container">
<div class="row">
<?php echo $this->Session->flash();?>
    <div class="col-md-12">
        <div class="panel panel-default mrg">
            <div class="panel-heading"><?php echo __('Edit Customer');?><?php if(!$isError){?><button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button><?php }?></div>
                <div class="panel-body">
					<?php echo $this->Form->create('Member', array('class'=>'form-horizontal'));?>
					<?php foreach ($Member as $k=>$post): $id=$post['Member']['id'];$form_no=$k+1;?>
						<div class="panel panel-default">
							<div class="panel-heading"><strong><small class="text-danger"><?php echo __('Form');?> <?php echo$form_no?></small></strong></div>
		  <div class="panel-body">
		    <div class="form-group">
			<label for="group_name" class="col-sm-4 control-label"><small><?php echo __('Customer ID');?><span class="text-danger"> *</span></small></label>
			<div class="col-sm-6">
			   <?php echo $this->Form->input("$k.Member.member_id",array('readonly'=>true,'type'=>'text','label' => false,'class'=>'form-control','placeholder'=>__('Customer ID'),'div'=>false));?>
			</div>
		    </div>
		    <div class="form-group">
			<label for="group_name" class="col-sm-4 control-label"><small><?php echo __('Customer Name');?><span class="text-danger"> *</span></small></label>
			<div class="col-sm-6">
			   <?php echo $this->Form->input("$k.Member.name",array('label' => false,'class'=>'form-control','placeholder'=>__('Customer Name'),'div'=>false));?>
			</div>
		    </div>
		    <div class="form-group">
			<label for="group_name" class="col-sm-4 control-label"><small><?php echo __('Phone/Mobile');?><span class="text-danger"></span></small></label>
			<div class="col-sm-6">
			   <?php echo $this->Form->input("$k.Member.mobile",array('label' => false,'class'=>'form-control','placeholder'=>__('Phone/Mobile'),'div'=>false));?>
			</div>
		    </div>
		    <div class="form-group">
			<label for="group_name" class="col-sm-4 control-label"><small><?php echo __('E-Mail');?><span class="text-danger"></span></small></label>
			<div class="col-sm-6">
			   <?php echo $this->Form->input("$k.Member.email",array('label' => false,'class'=>'form-control','placeholder'=>__('E-Mail'),'div'=>false));?>
			</div>
		    </div>
		    <div class="form-group">
			<label for="group_name" class="col-sm-4 control-label"><small><?php echo __('Address');?><span class="text-danger"></span></small></label>
			<div class="col-sm-6">
			   <?php echo $this->Form->input("$k.Member.address",array('label' => false,'class'=>'form-control','placeholder'=>__('Address'),'div'=>false));?>
			</div>
		    </div>
		    <div class="form-group">
			<label for="group_name" class="col-sm-4 control-label"><small><?php echo __('Status');?><span class="text-danger"></span></small></label>
			<div class="col-sm-6">
			   <?php echo $this->Form->select("$k.Member.status",array("Active"=>__("Active"),"Pending"=>__("Pending"),"Suspend"=>__("Suspend")),array('empty'=>false,'label' => false,'class'=>'form-control','div'=>false));?>
			</div>
		    </div>
		        <div class="form-group text-left">
			  <div class="col-sm-offset-4 col-sm-6">
			      <?php echo $this->Form->input("$k.Member.id",array('type' => 'hidden'));?>
			  </div>
		      </div>
		  </div>
		</div>
                    <?php endforeach; ?>
                        <?php unset($post); ?>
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