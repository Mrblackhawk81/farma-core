
          <?php echo $this->Form->create('Forgot', array( 'controller' => 'Forgots', 'action' => 'username','name'=>'post_req','id'=>'post_req','class'=>'form-horizontal','role'=>'form'));?>
                  
      <?php echo $this->Session->flash();?>
			
      <div class="login-box-body">
     
        <div class="widget">
                <h2 class="widget-title"><?php echo __('Forgot Username');?></h2>
            </div>
                
            
        
          <div class="form-group has-feedback">
            <?php echo $this->Form->input('email',array('label' => false,'class'=>'form-control validate[required,custom[email]]','placeholder'=>__('Admin Email'),'div'=>false));?>
                    
            <span class="fa fa-envelope form-control-feedback"></span>
          </div>
          
          <div class="row">
          <div class="col-xs-13">
              <button type="submit" class="btn btn-primary btn-block btn-flat"> <?php echo __('Submit');?></button>
            </div><!-- /.col -->
          </div>
        <?php echo$this->Form->end();?>
                <?php echo$this->Html->link('Forgot Password',array('controller'=>'Forgots','action'=>'password'));?>			
			<div class="pull-right">
				 <?php echo$this->Html->link(__('Login'),array('controller'=>'Users','action'=>'login_form'));?>
			</div>
       </div>
  
