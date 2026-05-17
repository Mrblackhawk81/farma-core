<script type="text/javascript">
    $(document).ready(function(){
        $('#post_req').validationEngine();
        });
</script>
<div class="container">
    <div class="row">
        <div class="col-md-12">    
	    <div class="panel panel-default mrg">
		<div class="panel-heading"><div class="widget-modal"><h4 class="widget-modal-title">Member Wallet</h4><?php if(!$isError){?><button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button><?php }?></div></div>
		<div class="panel-body">
                <?php echo $this->Form->create('Member', array( 'controller' => 'Members', 'action' => "fmwallet/$id",'name'=>'post_req','id'=>'post_req','class'=>'form-horizontal'));?>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small>Email</small></label>
                        <div class="col-sm-9">
                        <?php echo h($post['Member']['email']);?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small>Name</small></label>
                        <div class="col-sm-9">
                            <?php echo h($this->Function->showMemberName($post));?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small>Mobile</small></label>
                        <div class="col-sm-9">
                            <?php echo h($post['Member']['mobile']);?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small>Balance</small></label>
                        <div class="col-sm-9">
                            <?php echo $currency.$balance;?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small>Amount</small></label>
                        <div class="col-sm-3">
                            <?php echo $this->Form->input('amount',array('label' => false,'class'=>'form-control validate[required,custom[number]]','placeholder'=>'Amount','autocomplete'=>'off','div'=>false));?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small>Remarks</small></label>
                        <div class="col-sm-3">
                            <?php echo $this->Form->textarea('remarks',array('label' => false,'class'=>'form-control validate[required]','placeholder'=>'Remarks','div'=>false));?>
                        </div>
                    </div>
                    <div class="form-group text-left">
                        <div class="col-sm-offset-3 col-sm-9">
                            <button type="submit" class="btn btn-success"><span class="glyphicon glyphicon-plus-sign"></span> Save</button>
                            <?php if(!$isError){?><button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Close</button><?php }?>
                        </div>
                    </div>
                <?php echo$this->Form->end();?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>