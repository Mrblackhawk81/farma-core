
          <?php echo $this->Form->create('Forgot', array('id'=>'login','class'=>'login-form','role'=>'form'));?>             
      <?php echo $this->Session->flash();?>
			
      <div class="login-box-body">
     
        <div class="widget">
                <h2 class="widget-title"><?php echo __('Verification Code');?></h2>
            </div>
                
            
        
          <div class="form-group has-feedback">
            <label class="control-label" for="username"><?php echo __('Please enter verification Code');?></label>
            <?php echo $this->Form->input('verificationcode',array('required'=>true,'label' => false,'class'=>'form-control','autocomplete'=>'off','div'=>false));?>
         
            <span class="fa fa-envelope form-control-feedback"></span>
          </div>
          
          <div class="row">
          <div class="col-xs-13">
              <button type="submit" class="btn btn-primary btn-block btn-flat"> <?php echo __('Submit');?></button>
            </div><!-- /.col -->
          </div>
        <?php echo$this->Form->end();?>
                <?php echo$this->Html->link(__('Forgot Username'),array('controller'=>'Forgots','action'=>'username'));?>			
			<div class="pull-right">
				 <?php echo$this->Html->link(__('Login'),array('controller'=>'Users','action'=>'login_form'));?>
			</div>
       </div>
  
