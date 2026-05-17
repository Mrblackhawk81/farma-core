    <?php echo $this->Session->flash();?>
    <div class="panel panel-default">
        <div class="panel-heading"><?php echo __('Add Notice');?></div>
        <div class="panel-body">
        <?php echo $this->Form->create('News', array( 'controller' => 'News','class'=>'form-horizontal'));?>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Title');?></small></label>
                        <div class="col-sm-4">
                           <?php echo $this->Form->input('news_title',array('label' => false,'class'=>'form-control','placeholder'=>__('Title'),'div'=>false));?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Description');?></small></label>
                        <div class="col-sm-10">
                           <?php echo $this->Tinymce->input('news_desc', array('class'=>'form-control','placeholder'=>__('Description'),'label' => false),array('language'=>$configLanguage,'directionality'=>$dirType),'full');?>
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
