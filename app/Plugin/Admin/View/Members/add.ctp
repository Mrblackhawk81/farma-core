    <?php echo $this->Session->flash();?>
    <div class="panel panel-default">
        <div class="panel-heading"><?php echo __('Add Customer');?></div>
        <div class="panel-body">
        <?php echo $this->Form->create('Member', array('class'=>'form-horizontal'));?>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Customer ID');?></small></label>
                        <div class="col-sm-6">
                           <?php echo $this->Form->input('member_id',array('value'=>$cusomerId,'type'=>'text','label' => false,'class'=>'form-control','placeholder'=>__('Customer ID'),'div'=>false));?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Customer Name');?></small></label>
                        <div class="col-sm-6">
                           <?php echo $this->Form->input('name',array('label' => false,'class'=>'form-control','placeholder'=>__('Customer Name'),'div'=>false));?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Phone/Mobile');?></small></label>
                        <div class="col-sm-6">
                           <?php echo $this->Form->input('mobile',array('label' => false,'class'=>'form-control','placeholder'=>__('Phone/Mobile'),'div'=>false));?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('E-Mail');?></small></label>
                        <div class="col-sm-6">
                           <?php echo $this->Form->input('email',array('type'=>'email','label' => false,'class'=>'form-control','placeholder'=>__('E-Mail'),'div'=>false));?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Address');?></small></label>
                        <div class="col-sm-6">
                           <?php echo $this->Form->input('address',array('label' => false,'class'=>'form-control','placeholder'=>__('Address'),'div'=>false));?>
                        </div>
                    </div>
                    <div class="form-group text-left">
                        <div class="col-sm-offset-2 col-sm-7">
                            <?php echo$this->Form->button('<span class="fa fa-plus-circle"></span>&nbsp;'.__('Save'),array('class'=>'btn btn-success','escpae'=>false));?>
			    <?php echo$this->Html->link('<span class="fa fa-close"></span>&nbsp;'.__('Close'),array('action'=>'index'),array('class'=>'btn btn-danger','escape'=>false));?>
			 </div>
                    </div>
                <?php echo $this->Form->end();?>
        </div>
    </div>
