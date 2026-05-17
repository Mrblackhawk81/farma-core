<script type="text/javascript">
$(document).ready(function(){
  $('#password').change(function(){validatePassword();});
  $('#con_password').keyup(function(){validatePassword();})
function validatePassword(){
  if($('#password').val() != $('#con_password').val()) {
    document.getElementById('con_password').setCustomValidity("Passwords Don't Match");
  } else {
   document.getElementById('con_password').setCustomValidity('');
  }
}
});
</script>


         <?php echo $this->Form->create('Forgot', array('id'=>'login','class'=>'login-form','role'=>'form'));?>
         <?php echo $this->Session->flash();?>
			
      <div class="login-box-body">
     
        <div class="widget">
                <h2 class="widget-title"><?php echo __('Reset Password');?></h2>
            </div>
                
            
        
          <div class="form-group has-feedback">
            <label class="control-label" for="username"><?php echo __('Password');?></label>
              <?php echo $this->Form->input('password',array('id'=>'password','value'=>'','label' => false,'class'=>'form-control','autocomplete'=>'off','div'=>false,'type'=>'password','required'=>true));?>

            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
           <div class="form-group has-feedback">
           <label class="control-label" for="username"><?php echo __('Confirm Password');?></label>
          <?php echo $this->Form->input('password',array('id'=>'con_password','value'=>'','label' => false,'class'=>'form-control','autocomplete'=>'off','div'=>false,'type'=>'password','required'=>true));?>

            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
          
          
          <div class="row">
          <div class="col-xs-13">
              <button type="submit" class="btn btn-primary btn-block btn-flat"> <?php echo __('Submit');?></button>
            </div><!-- /.col -->
          </div>
        <?php echo$this->Form->end();?>
                <?php echo$this->Html->link(__('Forgot User Name'),array('controller'=>'Forgots','action'=>'username'));?>			
			<div class="pull-right">
				 <?php echo$this->Html->link(__('Login'),array('controller'=>'Users','action'=>'login_form'));?>
			</div>
       </div>
  