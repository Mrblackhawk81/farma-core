<div class="panel panel-primary">
		<div class="panel-body">
			<h4 class="text-center"><?php echo __('Employee  Panel');?></h4>
<?php echo $this->Session->flash();?>
			<?php echo $this->Form->create('User', array( 'controller' => 'Users', 'action' => 'login','name'=>'post_req','id'=>'post_req'));?>
				<div class="form-group">
					<div class="row">
						<label for="admin_id" class="col-sm-12 control-label"><?php echo __('Email ID');?> :</label>
					</div>
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                                                <?php echo $this->Form->input('email',array('required'=>true,'label' => false,'class'=>'form-control validate[required]','placeholder'=>__('Email ID'),'div'=>false));?>
					</div>
				</div>
				<div class="form-group">
					<div class="row">
						<label for="pass" class="col-sm-12 control-label"><?php echo __('Password');?> :</label>
					</div>
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-lock"></i></span>
						<?php echo $this->Form->input('password',array('required'=>true,'label' => false,'class'=>'form-control validate[required,minSize[4],maxSize[15]]','placeholder'=>__('Password'),'div'=>false));?>
					</div>
				</div>
				<div class="form-group col-md-12">
					<div class="row">                                        
						<button type="submit" class="btn btn-primary btn-block"><span class="fa fa-sign-in"></span>&nbsp;<?php echo __('Login');?></button>
					</div>
				</div>				
                        </form>
		</div>
		<div class="panel-footer">
			<?php echo$this->Html->link(__('Forgot Password'),array('controller'=>'Forgots','action'=>'password'));?>			
			<div class="pull-right">
				
			</div>
		</div>
	</div>