<div class="container">
        <div class="panel panel-custom mrg">
        <div class="panel-heading"><?php echo __('Customer Details');?><button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button></div>            
	<div class="panel-body">
         <div class="col-sm-12">
                 <div class="box box-primary">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-pencil"></i>&nbsp;<?php echo __('Details');?></h3>
                </div>
                <div class="box-body">
		<div class="table-responsive"> 	
		<table class="table table-bordered">
		<tr>
		<td class="text-primary"><?php echo __('Customer ID');?></td><td ><?php if($post['Member']['member_id']){ echo $post['Member']['member_id']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Customer Name');?></td><td ><?php if($post['Member']['name']){ echo $post['Member']['name']; }else{echo __('Not Specified');}?></td>
                </tr>	
                <tr>
		<td class="text-primary"><?php echo __('Phone/Mobile');?></td><td ><?php if($post['Member']['mobile']){ echo $post['Member']['mobile']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('E-Mail');?></td><td ><?php if($post['Member']['email']){ echo $post['Member']['email']; }else{echo __('Not Specified');}?></td>
                </tr>	
                <tr>
		<td class="text-primary"><?php echo __('Address');?></td><td ><?php if($post['Member']['address']){ echo $post['Member']['address']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Status');?></td><td ><span class="label label-<?php if($post['Member']['status']=="Active")echo"success";elseif($post['Member']['status']=="Pending")echo"danger";else echo"default";?>"> <?php echo __($post['Member']['status']);?></span></td>
                </tr>
		</table>
             </div>

                </div></div>
		    
	
	</div>
        
        
        
         
					
                    </div>
                </div>
            </div>