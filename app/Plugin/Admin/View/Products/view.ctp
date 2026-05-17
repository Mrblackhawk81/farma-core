<div class="container">
        <div class="panel panel-custom mrg">
        <div class="panel-heading"><?php echo __('Product Details');?><button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button></div>            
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
		<td class="text-primary"><?php echo __('Rack');?></td><td ><?php if($post['Rack']['name']){ echo $post['Rack']['name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Category');?></td><td ><?php if($post['Category']['name']){ echo $post['Category']['name']; }else{echo __('Not Specified');}?></td>
                </tr>	
                <tr>
		<td class="text-primary"><?php echo __('Batch No');?></td><td ><?php if($post['Product']['batch_no']){ echo $post['Product']['batch_no']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Medicine Name');?></td><td ><?php if($post['Product']['name']){ echo $post['Product']['name']; }else{echo __('Not Specified');}?></td>
                </tr>	
                <tr>
		<td class="text-primary"><?php echo __('Price');?></td><td ><?php if($post['Product']['onlyprice']){ echo $currency.' '.number_format($post['Product']['onlyprice'],2); }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Discount (%)');?></td><td ><?php if($post['Product']['discount']){ echo $post['Product']['discount']; }else{echo __('Not Specified');}?></td>
                </tr>
		<tr>
		<td class="text-primary"><?php echo __('Tax (%)');?></td><td ><?php if($post['Product']['tax']){ echo $post['Product']['tax']; }else{echo __('Not Specified');}?></td>
                <td class="text-primary"><?php echo __('Net Price');?></td><td ><?php if($post['Product']['price']){ echo $currency.' '.number_format($post['Product']['price'],2); }else{echo __('Not Specified');}?></td>
		</tr>
		<tr>
		<td class="text-primary"><?php echo __('Price Per Piece');?></td><td ><?php if($post['Product']['price_one_piece']){ echo $currency.' '.number_format($post['Product']['price_one_piece'],2); }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Packet * Quantity');?></td><td ><?php if($post['Product']['packet']){ echo $post['Product']['packet'].' * '.$post['Product']['quantity_piece']; }else{echo __('Not Specified');}?></td>
                </tr>
		<tr>
		<td class="text-primary"><?php echo __('MRP (Per quantity)');?></td><td ><?php if($post['Product']['mrp']){ echo $currency.' '.number_format($post['Product']['mrp'],2); }else{echo __('Not Specified');}?></td>
		<td class="text-primary"></td><td ></td>
                </tr>
		<tr>
		<td class="text-primary"><?php echo __('Quantity');?></td><td ><?php if($post['Product']['packet']){ echo $post['Product']['packet']*$post['Product']['quantity_piece']; }else{echo __('Not Specified');}?></td>
                <td class="text-primary"><?php echo __('Remaining Quantity');?></td><td ><?php echo $post['Product']['qty'];?></td>
		</tr>
		<tr>
		<td class="text-primary"><?php echo __('Supplier Name');?></td><td ><?php if($post['Supplier']['name']){ echo $post['Supplier']['name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Supplier Mobile');?></td><td ><?php if($post['Supplier']['mobile']){ echo $post['Supplier']['mobile']; }else{echo __('Not Specified');}?></td>
                </tr>
		<tr>
		<td class="text-primary"><?php echo __('Supplier Store Name');?></td><td ><?php if($post['Supplier']['store_name']){ echo $post['Supplier']['store_name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Invoice No');?></td><td ><?php if($post['Product']['invoice_no']){ echo $post['Product']['invoice_no']; }else{echo __('Not Specified');}?></td>
                </tr>
		<tr>
		<td class="text-primary"><?php echo __('Expiry Date');?></td><td ><?php if($post['Product']['expiry_date']){ echo $this->Time->format($dtFormat, $post['Product']['expiry_date']); }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Purchase Date');?></td><td ><?php if($post['Product']['purchase_date']){ echo $this->Time->format($dtFormat, $post['Product']['purchase_date']); }else{echo __('Not Specified');}?></td>
                </tr>
		</table>
             </div>

                </div></div>
		    
	
	</div>
        
        
        
         
					
                    </div>
                </div>
            </div>