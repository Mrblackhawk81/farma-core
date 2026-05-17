<script type="text/javascript">
    $(document).ready(function(){
        $('#leave_date').datetimepicker({locale:'<?php echo$configLanguage;?>',format:'<?php echo $dpFormat;?>'});
        });
</script> 

<div class="container">
<div class="row">

    <div class="col-sm-10"><?php echo $this->Session->flash();?>
        <div class="panel panel-default mrg">
            <div class="panel-heading"><?php echo __('Apply Leave');?></div>
                <div class="panel-body">
	     <?php echo $this->Form->create('Myleafe', array('class'=>'form-horizontal'));?>
             <div class="form-group">
                <label for="group_name" class="col-sm-4 control-label"><small><?php echo __('Leave Date');?>:<span class="text-danger"> *</span></small></label>
                <div class="col-sm-6">
                <div class="input-group date" id="leave_date">                        
                    <?php echo $this->Form->input('leave_date',array('required'=>true,'type'=>'text','label' => false,'class'=>'form-control','div'=>false));?>
                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                </div>
                </div>
            </div>
            <div class="form-group">
                <label for="group_name" class="col-sm-4 control-label"><small><?php echo __('Leave Type');?>:<span class="text-danger"> *</span></small></label>
                <div class="col-sm-6">
                   <?php echo $this->Form->select('leavetype_id',$leave,array('required'=>true,'label' => false,'class'=>'form-control','empty'=>__('Please Select'),'div'=>false));?>
                </div>
            </div>    
            <div class="form-group">
                <label for="group_name" class="col-sm-4 control-label"><small><?php echo __('Reason');?>:</small></label>
                <div class="col-sm-6">
                   <?php echo $this->Form->input('reason',array('label' => false,'class'=>'form-control','placeholder'=>'Reason','div'=>false));?>
                </div>
            </div>
	    <div class="form-group text-left">
                <div class="col-sm-offset-4 col-sm-6">
                    <button type="submit" class="btn btn-success"><span class="fa fa-check"></span> <?php echo __('Submit');?></button>
                    <?php echo$this->Html->link('<span class="fa fa-close"></span> '.__('Close'),array('controller'=>'Myleaves','action'=>'index'),array('class'=>'btn btn-danger','escape'=>false));?>
                </div>
            </div>
	    
             <?php echo$this->Form->end();?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>