						<?php  //echo $this->Form->create('Billing',array('action' => 'payment/'.$bill_num,'onSubmit'=>'return formSubmit();'));?>
                                        
						<?php if($count>0) { ?>
                                                                        <div class="btn-group">
                <?php echo $this->Html->link('<span class="fa fa-trash"></span>&nbsp;'.__('Delete'),'javascript:void(0);',array('name'=>'deleteallfrm','id'=>'deleteallfrm','onclick'=>"deleteitemall();",'escape'=>false,'class'=>'btn btn-danger'));?>
            </div>
		                              <div class="table-responsive">   
		                             <table class="table table-bordered table-striped">
                                             <?php //echo $this->Form->create(array('name'=>'deleteallfrm','action' => 'deleteall'));?>
											
											<thead>
												<tr>
													<td><?php echo $this->Form->checkbox('checkbox', array('value'=>'deleteall','name'=>'selectAll','label'=>false,'id'=>'selectAll','hiddenField'=>false));?></td>
                                                                                                        <th><?php echo __('Medicine');?></th>
													<th><?php echo __('Quantity');?></th>
													<th><?php echo __('Price');?></th>
													<th><?php echo __('Discount (%)');?></th>
													<th><?php echo __('Tax (%)');?></th>
													<th><?php echo __('Total');?></th>
													<th><?php echo __('Action');?></th>
												</tr>
											</thead>
											<tbody>
                                                                                        <?php $tQuantity=0;$tdiscountSum=0;$ttaxSum=0;$tpriceSum=0; foreach($posts as $k=>$post):$id=$post['Billing']['id'];$tQuantity=$tQuantity+$post['Billing']['quantity'];$tdiscountSum=$tdiscountSum+$post['Billing']['discount'];$ttaxSum=$ttaxSum+$post['Billing']['tax'];$tpriceSum=$tpriceSum+$post['Billing']['tprice']; ?>
												<tr>
												<td><?php echo $this->Form->checkbox(false,array('value' => $post['Billing']['id'],'name'=>"Billing[id]",'id'=>"DeleteCheckbox$id",'class'=>'chkselect'));?></td>
                                                                                                 <td><?php echo $post['Product']['name'];?></td>
													
													<td><?php echo $post['Billing']['quantity'];?></td>
													<td><?php echo $post['Billing']['price'];?></td>
													<td><?php echo $post['Billing']['discount'];?></td>
													<td><?php echo $post['Billing']['tax'];?></td>
													<td><?php echo number_format($post['Billing']['tprice'],2);?></td>
										                        <td><?php echo $this->Html->Link('<span class="fa fa-trash"></span>&nbsp;'.__(''),'javascript:void(0);',array('onclick'=>"deleteitem('$id');",'escape'=>false,'class'=>'btn btn-danger'));?>
                        
				                        </tr>
										<?php endforeach;unset($post);  ?>
                                                                                <?php //echo$this->Form->end();?>
										
						<?php // echo $this->Form->create('Billing',array('action' => 'payment/'.$bill_num));?>
														
						<tr>
			  <td></td>
			   
			  <td ><td>
			  <?php echo __('T.Q');?>=<?php   echo $tQuantity;  ?>
			  </td>
			  <td></td>
			  <td>
                          <?php echo $this->Form->input('totaldiscount',array('name'=>"Billing[totaldiscount]",'type'=>'text','autocomplete'=>'off','id'=>'totaldiscount','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?></td>
			  <td><?php echo $this->Form->input('bill_tax',array('name'=>"Billing[bill_tax]",'type'=>'hidden','id'=>'bill_tax'));?>
			  <?php echo $this->Form->input('totaltax',array('name'=>"Billing[totaltax]",'type'=>'text','autocomplete'=>'off','id'=>'totaltax','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?></td>
			  <td><?php echo $this->Form->input('totalprice',array('name'=>"Billing[totalprice]",'value'=>$tpriceSum,'type'=>'hidden','autocomplete'=>'off','id'=>'totalprice','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?>
                          <?php echo $this->Form->input('totalprice1',array('name'=>"Billing[totalprice1]",'readonly'=>'readonly','value'=>number_format($tpriceSum,2),'type'=>'text','autocomplete'=>'off','id'=>'totalprice1','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?></td>
			  <td><div id="cb">C.B<?php echo $this->Form->input('cashbackamount',array('name'=>"Billing[cashbackamount]",'type'=>'text','autocomplete'=>'off','id'=>'cashbackamount','label' => false,'class'=>'','placeholder'=>__(''),'div'=>false));?>
			  </div>
			  </td>
			  </tr>
			  
			  
			  
			  
			  <tr>
			  <td></td>
			   
			  <td ></td>
			  <td>
			  
			  </td>
			  <td></td>
			  <td></td>
                          <td></td>
			  <td>Payable<?php echo $this->Form->input('paidamount',array('name'=>"Billing[paidamount]",'value'=>number_format($tpriceSum,2),'readonly'=>true,'type'=>'text','autocomplete'=>'off','id'=>'paidamount','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?>
			  
			  </td>
			  <td><br/><button type="submit"  class="btn btn-info" ><span class="fa fa-money"></span> <?php echo __('Payment');?></button></td>
			  </tr>
			  
                          <?php //echo$this->Form->end();?>
							</tbody>
								
										</table></div>
										<?php }  ?> 
										<!--End third table-->
										
										
<script>
   $(document).ready(function(){
	$('#cb').hide();
	if($('#BillingCusTypeOld').prop('checked') && $('#memberId').val()!=""){
	$('#cb').show();	
	}else{
		$('#cb').hide();
	}
	
   $( "#cashbackamount" ).keyup(function() {
                var cashbackamountBlank = $('#cashbackamount').val();
		if($('#cashbackamount').val()==""){
			var cashbackamount =0;
		}else{
			var cashbackamount = parseFloat($.trim($('#cashbackamount').val()));
		}
		var totalprice = $('#totalprice1').val();
		var balancecashback=parseFloat($('#cashback').text());
		
		var amountValue;
		 if(cashbackamountBlank==""){
			$('#totaldiscount').attr("readonly",false);
                         $('#totaltax').attr("readonly",false);
	    		
		}
		
		if(isNaN(cashbackamount)==true)
		{
					cashbackamount=0;
			bootbox.alert('Invalid CashBack !');
			$('#cashbackamount').val("");
			
		}
		
		else if(cashbackamount > balancecashback)
		{
					cashbackamount=0;
			bootbox.alert('Insufficent CashBack Balance!');
			$('#cashbackamount').val("");
			
		}
		else if(cashbackamount>totalprice)
		{
					cashbackamount=0;
			bootbox.alert('Cashback amount is greater than payable amount!');
			$('#cashbackamount').val("");
			
		}
		else if(cashbackamount=="")
		{
					
		   cashbackamount=0;
		
		$('#totaldiscount').attr("readonly",false);
		$('#totaltax').attr("readonly",false);
		}
		else if(parseInt(cashbackamount)<0)
		{
					cashbackamount=0;
			bootbox.alert('Invalid CashBack !');
			$('#cashbackamount').val("");
			
		}else{	
	
		
		
		$('#totaldiscount').attr("readonly",true);
		$('#totaltax').attr("readonly",true);
		}		
		amountValue = parseFloat(totalprice)-parseFloat(cashbackamount);
		$('#paidamount').val(amountValue.toFixed(2));
		
	});
	   <!----start total discount---->
     $( "#totaldiscount" ).keyup(function() {
		var totaldiscount = $('#totaldiscount').val();
		var totaltax = $('#totaltax').val();
		var totalprice = $('#totalprice').val();
		
		
		if(isNaN(totaldiscount)==true)
		{
			bootbox.alert('Invalid Discount !');
			$('#totaldiscount').val('');
		}	
		else if(parseInt(totaldiscount)<0)
		{
			bootbox.alert('Invalid Discount !');
			$('#totaldiscount').val('');
		}	
	
		var totaldiscount = $('#totaldiscount').val();
		var afterDiscount = (totalprice * totaldiscount)/100;
		var faterDisPrice = totalprice-afterDiscount;
		
		var afterDiscounttax = (totalprice * totaltax)/100;
		
		
		var faterDistaxPrice = faterDisPrice+afterDiscounttax;
		
		
		
		$('#totalprice1').val(faterDistaxPrice.toFixed(2));
		$('#paidamount').val(faterDistaxPrice.toFixed(2));
		
		
		
	});	
	
	
	 <!----end total discount---->
	 <!----start total tax---->
     $( "#totaltax" ).keyup(function() {
		var totaldiscount = $('#totaldiscount').val();
		var totaltax = $('#totaltax').val();
		var totalprice = $('#totalprice').val();
		
		if(isNaN(totaltax)==true)
		{
			bootbox.alert('Invalid Tax !');
			$('#totaltax').val('');
		}	
		else if(parseInt(totaltax)<0)
		{
			bootbox.alert('Invalid Tax !');
			$('#totaltax').val('');
		}	
		var totaltax = $('#totaltax').val();
		var afterDiscount = (totalprice * totaldiscount)/100;
		var faterDisPrice = totalprice-afterDiscount;
		
		var afterDiscounttax = (faterDisPrice * totaltax)/100;
		$('#bill_tax').val(afterDiscounttax.toFixed(2));
		var faterDistaxPrice = faterDisPrice+afterDiscounttax;
		$('#totalprice1').val(faterDistaxPrice.toFixed(2));
		$('#paidamount').val(faterDistaxPrice.toFixed(2));
	 });
	 <!----end  total tax---->
	 });
	 </script>
	 
	 
	 <script>
   $(document).ready(function(){
	 $('#selectAll').click(function() {
$('.chkselect').prop('checked', this.checked);});
	 });
	 </script>
	 <?php $urldelete=$this->Html->url(array('controller'=>'Billings','action'=>'deleteitem'));?>
	 <script>
	 function deleteitem(id)
	 {
		
		if(confirm('Do You Want To Delete Item'))
		{
			$.ajax({
                type:"POST",
                url:"<?php echo$urldelete;?>",			
                data: {
                           "id": id,
	            },
		    success: function(data){
                     $("#responsedata").html(data);
  }
             });
		
		}
	 }
	 </script>
	 <script>
	 function deleteitemall()
	 {
		var numberOfChecked = $('.chkselect:checked').length;
		if(numberOfChecked==0)
		bootbox.alert("Please Checked Any Record");
		else
		{
		    if(confirm("Do You Want To Delete " +numberOfChecked+" Record"))
		    {
			var arr=new Array;
			
			$('.chkselect:checked').each(function(){
			if ($('.chkselect').is(':checked'))
			arr.push($(this).val());
			
			});         
			id=arr.join();
			$.ajax({
                type:"POST",
                url:"<?php echo$urldelete;?>",			
                data: {
                           "id": id,
	            },
		    success: function(data){
                     $("#responsedata").html(data);
  }
             });
		    }
		}
	 }
	 </script>
<?php $memberDetailsUrl=$this->Html->url(array('controller'=>'Billings','action'=>'memberDetails'));?>	 
	<script>
$(document).ready(function(){
$('#memberId').on('blur',function(){
	 		
		var memberId = $.trim($('#memberId').val());
		if(memberId.length>0 && $('#BillingCusTypeOld').prop('checked')){
		$.ajax({
                type:'POST',
                url:'<?php echo$memberDetailsUrl;?>',
                data:'memberId='+memberId,
                success:function(data){
					dataArr=data.split('^&');
					if(dataArr[0]!="No" && $('#BillingCusTypeOld').prop('checked')){
										if($('#memberId').val()!=""){
		$('#cb').show();			
	  }else{
		$('#cb').hide();			 
	  }
					
					$('#cashbacklabel').show();
                    $('#customer_id').val(dataArr[0]);
		    $('#customer_name').val(dataArr[1]);
		    $('#customer_phone').val(dataArr[2]);
		    $('#cashback').html(dataArr[3]);
		    $('#cashbackamount').attr("readonly",false);
					}else{
					if($('#BillingCusTypeOld').prop('checked')){
										
					$('#cashback').html('<span class=text-danger>Invalid Customer ID !!</span>');
					$('#cashbacklabel').hide();$('#cashbackamount').val("");
					if(dataArr[0]!="No"){
										$('#cb').show();
										
										
									  }else{
										$('#cb').hide();
										$('#customer_id').val("");
										$('#customer_name').val("");
										$('#customer_phone').val("");
										$('#paidamount').val($('#totalprice1').val());
										
										
									  }
					
					
					
					}
					$('#memberId').val("");
					$('#cashbacklabel').hide();
					}
		    
                }		
            });
         }
		
	});
});
</script>







										