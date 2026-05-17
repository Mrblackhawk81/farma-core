<?php echo $this->Form->create('User', array( 'controller' => 'Users', 'action' => 'login_form','name'=>'post_req','id'=>'post_req'));?>
<?php echo $this->Session->flash();?>	  
<div class="login-box-body">
  <h2><?php echo __('Admin Control Panel');?></h2>
    <div class="form-group has-feedback">
      <?php echo $this->Form->input('username',array('label' => false,'class'=>'form-control','placeholder'=>__('Admin Username'),'div'=>false));?>
      <span class="glyphicon glyphicon-user form-control-feedback"></span>
    </div>
    <div class="form-group has-feedback">
      <?php echo $this->Form->input('password',array('label' => false,'class'=>'form-control','placeholder'=>__('Password'),'div'=>false));?>
      <span class="glyphicon glyphicon-lock form-control-feedback"></span>
    </div>
    <div class="row">
    <div class="col-xs-12">
	<button type="submit" class="btn btn-primary btn-block btn-flat"> <?php echo __('Sign In');?></button>
      </div><!-- /.col -->
    </div>
  <?php echo$this->Form->end();?>
	  <?php echo$this->Html->link(__('Forgot Password'),array('controller'=>'Forgots','action'=>'password'));?>			
		  <div class="pull-right">
			  <?php echo$this->Html->link(__('Forgot User Name'),array('controller'=>'Forgots','action'=>'username'));?>
		  </div>
 </div><!-- /.login-box-body -->
  