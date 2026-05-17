    <div class="row">
    <?php echo $this->Session->flash();?>
	<div class="col-md-12">    
	    <div class="panel panel-default mrg">
		<div class="panel-heading"><div class="widget-modal"><h4 class="widget-modal-title"><strong><?php echo __('My Profile');?></strong></h4></div></div>
		<div class="panel-body">
		    <div class="box box-primary">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-pencil"></i>&nbsp;<?php echo __('Personal Details');?></h3>
                </div>
                <div class="box-body">
		<div class="table-responsive"> 	
		<table class="table table-bordered">
		<tr>
		<td class="text-primary"><?php echo __('Name');?></td><td ><?php if($post['MyProfile']['name']){ echo $post['MyProfile']['name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Father Name');?></td><td ><?php if($post['MyProfile']['father_name']){ echo $post['MyProfile']['father_name']; }else{echo __('Not Specified');}?></td>
                </tr>	
                <tr>
		<td class="text-primary"><?php echo __('Date of Birth');?></td><td ><?php if($post['MyProfile']['dob']){ echo $this->Time->format($dtFormat,$post['MyProfile']['dob']); }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Gender');?></td><td ><?php if($post['MyProfile']['sex']){ echo $post['MyProfile']['sex']; }else{echo __('Not Specified');}?></td>
                </tr>         
		<tr>
		<td class="text-primary"><?php echo __('Phone');?></td><td ><?php if($post['MyProfile']['phone']){ echo $post['MyProfile']['phone']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Local Address');?></td><td ><?php if($post['MyProfile']['local_address']){ echo $post['MyProfile']['local_address']; }else{echo __('Not Specified');}?></td>
                </tr>
		<tr>
		<td class="text-primary"><?php echo __('Permanent Address');?></td><td ><?php if($post['MyProfile']['permanent_address']){ echo $post['MyProfile']['permanent_address']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('E-Mail');?></td><td ><?php if($post['MyProfile']['email']){ echo $post['MyProfile']['email']; }else{echo __('Not Specified');}?></td>
                </tr>
		</table>
             </div>

                </div></div>
		<div class="box box-danger">
		<div class="box-header">
                  <h3 class="box-title"><i class="fa fa-briefcase"></i>&nbsp;<?php echo __('Company Details');?></h3>
                </div>
                <div class="box-body">
		<div class="table-responsive"> 	
		<table class="table table-bordered">
		<tr>
		<td class="text-primary"><?php echo __('Employee ID');?></td><td ><?php if($post['MyProfile']['emp_id']){ echo $post['MyProfile']['emp_id']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Department');?></td><td ><?php if($post['Department']['name']){ echo $post['Department']['name']; }else{echo __('Not Specified');}?></td>
                </tr>	
                <tr>
		<td class="text-primary"><?php echo __('Designation');?></td><td ><?php if($post['DepartmentsDesignation']['name']){ echo $post['DepartmentsDesignation']['name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Date of Joining');?></td><td ><?php if($post['MyProfile']['date_of_joining']){ echo $this->Time->format($dtFormat,$post['MyProfile']['date_of_joining']); }else{echo __('Not Specified');}?></td>
                </tr>         
		<tr>
		<td class="text-primary"><?php echo __('Exit Date');?></td><td ><?php if($post['MyProfile']['exit_date']){ echo $this->Time->format($dtFormat,$post['MyProfile']['exit_date']); }else{echo __('Not Specified');}?></td>
                <td class="text-primary"><?php echo __('Basic Salary');?></td><td ><?php if($post['MyProfile']['joining_sal']){ echo $currency.''.$post['MyProfile']['joining_sal']; }else{echo __('Not Specified');}?></td>
                </tr>
		<tr>
		<td class="text-primary"><?php echo __('Status');?></td><td colspan="3"><span class="label label-<?php if($post['MyProfile']['status']=="1")echo"success";else echo"danger";?>"><?php if($post['MyProfile']['status']=="1"){echo __('Active');}else{echo __('Inactive');} ?></span></td>
		</tr>
		</table>
             </div>
            
                </div></div>
		
		<div class="box box-info">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-pencil"></i>&nbsp;<?php echo __('Bank Account Details');?></h3>
                </div>
                <div class="box-body">
		<div class="table-responsive"> 	
		<table class="table table-bordered">
		<tr>
		<td class="text-primary"><?php echo __('Account Holder Name');?></td><td ><?php if($post['MyProfile']['account_name']){ echo $post['MyProfile']['account_name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Account Number');?></td><td ><?php if($post['MyProfile']['account_number']){ echo $post['MyProfile']['account_number']; }else{echo __('Not Specified');}?></td>
                </tr>	
                <tr>
		<td class="text-primary"><?php echo __('Bank Name');?></td><td ><?php if($post['MyProfile']['bank_name']){ echo $post['MyProfile']['bank_name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('IFSC Code');?></td><td ><?php if($post['MyProfile']['ifsc_code']){ echo $post['MyProfile']['ifsc_code']; }else{echo __('Not Specified');}?></td>
                </tr>         
		<tr>
		<td class="text-primary"><?php echo __('PAN Number');?></td><td ><?php if($post['MyProfile']['pan_number']){ echo $post['MyProfile']['pan_number']; }else{echo __('Not Specified');}?></td>
                <td class="text-primary"><?php echo __('Branch');?></td><td ><?php if($post['MyProfile']['branch']){ echo $post['MyProfile']['branch']; }else{echo __('Not Specified');}?></td>
                </tr>
		</table>
                </div>
                </div></div>
		
		</div>
	    </div>
	</div>
    </div>