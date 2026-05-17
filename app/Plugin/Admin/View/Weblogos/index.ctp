<?php echo $this->Session->flash();?>
<div class="row">
    <div class="col-md-12">    
        <div class="panel panel-default">
            <div class="panel-heading">
                <div class="widget">
                    <h4 class="widget-title"><?php echo __('Organization Logo');?></h4>
                </div>
            </div>            
                <div class="panel-body">
                <?php echo $this->Form->create('Weblogo', array( 'controller' => 'Weblogos','name'=>'post_req','id'=>'post_req','class'=>'form-horizontal','type'=>'file'));?>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-3 control-label"><small><?php echo __('Upload Image(* height less than 220px)');?></small></label>
                        <div class="col-sm-9">
                           <?php echo $this->Form->input('photo',array('required'=>true,'type' => 'file','label' => false,'class'=>'form-control validate[required]','placeholder'=>__('Upload Image'),'div'=>false));?>
                        </div>
                    </div>
                    <div class="form-group text-left">
                        <div class="col-sm-offset-3 col-sm-10">
                            <button type="submit" class="btn btn-success"><span class="fa fa-plus"></span> <?php echo __('Save');?></button>                            
                            <?php echo $this->Html->link('<span class="fa fa-trash"></span>&nbsp;'.__('Delete Logo'),array('controller'=>'Weblogos','action'=>'weblogodel'),array('escape'=>false,'class'=>'btn btn-danger'));?>
                        </div>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>