<?php $urlchkcusId=$this->Html->url(array('controller'=>'Billings','action'=>'chkcusid'));?>
<div id="cus_id"></div><div id="cus_phone"></div>
<script type="text/javascript">
	$(document).ready(function(){
	  $('#cashbacklabel').hide();
	  $('#cb').hide();
	  if($('#memberId').val()==""){
		$('#cb').hide();			
	  }
	 $('#searchMember').hide();
	 $('#cashbackamount').attr("readonly",true);
	    $('#BillingCusTypeNew').click(function(){
	    $('#searchMember').hide();
	    $('#cashbacklabel').hide();
	    $('#cashback').text('');
	    $('#cashbackamount').val("");
	    $('#paidamount').val($('#totalprice1').val());
	    $('#totaldiscount').attr("readonly",false);
            $('#totaltax').attr("readonly",false);
	    
	    
	    $('#cb').hide();
	    var randId=<?php echo substr(rand(),0,8);?>;
	    $('#customer_id').attr("readonly",false);
	    $('#customer_id').val(randId);
	    $('#customer_name').val("");
	    $('#customer_name').attr("readonly",false);
	    $('#customer_phone').val("");
	    $('#customer_phone').attr("readonly",false);
	    $("#memberId").val('').trigger('change');
	    
	    });
	$('#BillingCusTypeOld').click(function(){
	    $('#searchMember').show();
	    if($('#memberId').val()!=""){
		$('#cb').show();			
	  }else{
		$('#cb').hide();			 
	  }			 
					
	    
	    
	    
	    $('#customer_id').val("");
	    $('#customer_id').attr("readonly",true);
	    $('#customer_name').val("");
	    $('#customer_name').attr("readonly",true);
	    $('#customer_phone').val("");
	    $('#customer_phone').attr("readonly",true);
	    });
	
	
    });
	function formSubmit(){
		if($('#memberId').val()=="" && $('#BillingCusTypeOld').prop('checked')){
			bootbox.alert("Please search existing customer id");
			$('#memberId').focus();
			return false;	
		}
		else if($('#customer_id').val()==""){bootbox.alert('Customer ID can not blank!')
			return false;
		}
		else{
			if($('#BillingCusTypeNew').prop('checked')){
				
				var cus_id=$('#cus_id').val();
				var cus_phone=$('#cus_phone').val();
				if(cus_id>0 || cus_phone>0){
					return false;
				}else{
				return true;	
				}
			}
			else{
				return true;
			}	
					
			}
		}
		
	
	$(document).ready(function(){
  $('#post_req').keypress( function(evt){
    return !(evt.which==13 && evt.target.type!='textarea');
  });
});

</script>
<div class="row">
					<div class="col-md-12">


					<!--Start table-->
					<div class="panel panel-default panels">
					<div class="panel-heading"><?php echo __('Billing');?></div>
					<?php  echo $this->Form->create('Billing',array('action' => 'payment/'.$bill_num,'id'=>'post_req','onSubmit'=>'return formSubmit();'));?>
                                        <?php //echo $this->Form->create('Billing', array('class'=>'form-horizontal'));?>
										<div class="panel-body">
                                                                                <?php echo $this->Session->flash();?>
									<!--First table-->
									<div class="table-responsive panelss" >
									<div class="table table-bordered table-striped" style="background: color:black;">
										&nbsp;<?php echo $this->Form->input('cashback',array('name'=>"Billing[cashback]",'type'=>'radio','options'=>array("on"=>__('CashBack ON'),"off"=>__('CashBack OFF')),'default'=>'on','legend'=>false,'before' => '<label class="radio-inline">','separator' => '</label><label class="radio-inline">','after'=>'</label>','label' => false,'div'=>false));?>
									(<strong><?php echo __('Cashback');?></strong>&nbsp;<?php echo$cashbackPercentage;?>%)
									</div>	
									<table class="table table-bordered table-striped">
									
											<thead>
											<tr>
												        
													<th ><strong><?php echo __('Customer Type');?></strong>&nbsp;
													 <?php echo $this->Form->input('cus_type',array('name'=>"Billing[cus_type]",'type'=>'radio','options'=>array("New"=>__('New'),"Old"=>__('Existing')),'default'=>'New','legend'=>false,'before' => '<label class="radio-inline">','separator' => '</label><label class="radio-inline">','after'=>'</label>','label' => false,'div'=>false));?>
													 </th>
													 <th colspan="3">
													 <div class="col-sm-12" id="searchMember">
													 <strong><?php echo __('Search Customer ID');?></strong>&nbsp;
													 <?php echo $this->Form->input('member_id',array('name'=>"Billing[member_id]",'type'=>'text','id'=>'memberId','label' => false,'class'=>'','placeholder'=>__('Type Customer ID'),'div'=>false));?>
													 
													&nbsp;
													<span id="cashbacklabel">
													<strong><?php echo __('Cash Back Balance').' '.$currency;?></strong>
													</span>
													<span id="cashback">
													 </span>
													 </div>
													 </th>
													
												</tr>
												<tr>
												        <th><?php echo __('Doctor Name');?></th>
													<th><?php echo __('Customer ID');?></th>
													<th><?php echo __('Customer Name');?></th>
													<th><?php echo __('Customer Contact');?></th>
												</tr>
											</thead>
											<tbody>
											
												<tr>
												    <td><?php echo $this->Form->input('doctor_name',array('autocomplete'=>'off','name'=>"Billing[doctor_name]",'id'=>'doctor_name','label' => false,'class'=>'form-control','placeholder'=>__('Doctor Name'),'div'=>false));?></td>
												    <td><?php echo $this->Form->input('customer_id',array('autocomplete'=>'off','name'=>"Billing[customer_id]",'required'=>true,'value'=>$randomNumber,'type'=>'text','id'=>'customer_id','label' => false,'class'=>'form-control','placeholder'=>__('Customer ID'),'div'=>false));?></td>
                                                                                                    <td><?php echo $this->Form->input('customer_name',array('autocomplete'=>'off','name'=>"Billing[customer_name]",'id'=>'customer_name','label' => false,'class'=>'form-control','placeholder'=>__('Customer Name'),'div'=>false));?></td>
                                                                                                    <td><?php echo $this->Form->input('customer_phone',array('autocomplete'=>'off','name'=>"Billing[customer_phone]",'id'=>'customer_phone','label' => false,'class'=>'form-control','placeholder'=>__('Customer Contact'),'div'=>false));?></td>
                                                                                                </tr>
													
												
											</tbody>
										</table></div>
										<!--End first table-->
										<!--second table-->
										
									    <div class="table-responsive panelsss">
										<table class="table table-bordered table-striped">
											<thead>
												<tr>
													<th width="35%"><?php echo __('Medicine (Batch No)');?></th>
													<th width="5%"><?php echo __('Remaining Quantity');?></th>
													<th width="5%"><?php echo __('Quantity');?></th>
													<!--<th width="10%"><?php //echo __('Price');?></th>-->
													<th width="20%"><?php echo __('MRP');?></th>
													<th width="10%"><?php echo __('Discount (%)');?></th>
													<th width="10%"><?php echo __('Tax (%)');?></th>
													<th width="15%"><?php echo __('Total');?></th>
													<th></th>
												</tr>
											</thead>
											<tbody>
												<tr>
												        <td><?php  echo $this->Form->select('product_id',array(),array('name'=>"Billing[product_id]",'class'=>'form-control productName','id'=>'products','empty'=>false));?></td>
													<td id="rem_quantity" align="center"></td>
													<td><?php echo $this->Form->input('quantity',array('name'=>"Billing[quantity]",'type'=>'text','disabled'=>'disabled','autocomplete'=>'off','id'=>'quantity','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?></td>
                                                                                                        <!--<td><?php //echo $this->Form->input('price1',array('name'=>"Billing[price1]",'readonly'=>'readonly','autocomplete'=>'off','required'=>true,'id'=>'price1','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?></td>-->
                                                                                                        <td><?php echo $this->Form->input('price',array('name'=>"Billing[price]",'readonly'=>'readonly','autocomplete'=>'off','required'=>true,'id'=>'price','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?></td>
                                                                                                        <td><?php echo $this->Form->input('discount',array('name'=>"Billing[discount]",'autocomplete'=>'off','id'=>'discount','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?></td>
                                                                                                        <td><?php echo $this->Form->input('medicine_tax',array('name'=>"Billing[medicine_tax]",'type'=>'hidden','id'=>'medicine_tax'));?>
													<?php echo $this->Form->input('tax',array('name'=>"Billing[tax]",'autocomplete'=>'off','id'=>'tax','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?></td>
                                                                                                        <td><?php echo $this->Form->input('tprice',array('name'=>"Billing[tprice]",'readonly'=>'readonly','autocomplete'=>'off','id'=>'tprice','label' => false,'class'=>'form-control','placeholder'=>__(''),'div'=>false));?></td>
                                                                                                        <td><button type="button"  class="btn btn-success" id="add"><span class="fa fa-plus"></span> <?php echo __('ADD');?></button></td>
			  	
                                                                                                 </tr>
											</tbody>
                                                                                <?php //echo$this->Form->end();?>										
										</table></div>
										<!--End second table-->
										<div id="responsedata">
										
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
			  
                          
							</tbody>
								</form>
										</table></div>
										<?php }  ?> 
										<!--End third table-->
										
										<?php echo$this->Form->end();?>
										
										
		

										
										
										
										</div>
																				
									</div>
								</div>
				 
				
	   
	   <?php $urlCusId=$this->Html->url(array('controller'=>'Billings','action'=>'cusid'));?>
	   <?php $urlCusPhone=$this->Html->url(array('controller'=>'Billings','action'=>'cusphone'));?>
	   <?php $urlCusName=$this->Html->url(array('controller'=>'Billings','action'=>'cusname'));?>
           <?php $urlPrice=$this->Html->url(array('controller'=>'Billings','action'=>'price'));?>
	   <?php $urlMrp=$this->Html->url(array('controller'=>'Billings','action'=>'mrp'));?>
           <?php $urlQuantity=$this->Html->url(array('controller'=>'Billings','action'=>'quantity'));?>
           <?php $urlinsert=$this->Html->url(array('controller'=>'Billings','action'=>'insertbilling'));?>
	   <script>
   $(document).ready(function(){
	    $( "#quantity" ).keyup(function() {
		var quantity = $('#quantity').val();
		
		if(isNaN(quantity)==true)
		{
			bootbox.alert('Invalid Quantity !');
			$('#quantity').val('');
		}	
	   
	   });
	   
	    $( "#price" ).keyup(function() {
		var price = $('#price').val();
		
		if(isNaN(price)==true)
		{
			bootbox.alert('Invalid Selling Price !');
			$('#price').val('');
		}
        else if(parseInt(price)<0)
		{
			bootbox.alert('Invalid Selling Price !');
			$('#price').val('');
		}			
	   
	   });
	   
	   $( "#discount" ).keyup(function() {
		var discount = $('#discount').val();
		
		if(isNaN(discount)==true)
		{
			bootbox.alert('Invalid Discount !');
			$('#discount').val('');
		}	
	   
	   });
	   
	    $( "#tax" ).keyup(function() {
		var tax = $('#tax').val();
		
		if(isNaN(tax)==true)
		{
			bootbox.alert('Invalid Tax !');
			$('#tax').val('');
		}
       else if(parseInt(tax)<0)
		{
			bootbox.alert('Invalid Tax !');
			$('#tax').val('');
		}		
	   
	   });
	   
	});
   
           </script>
           <script>
   $(document).ready(function(){
	   
	 $('#products').on('change',function(){
	   var products = $('#products').val();
	   if(products!=null){
	   $.ajax({
                type:'POST',
                url:'<?php echo$urlQuantity;?>',
                data:'products='+products,
                success:function(data){
					dataArr=data.split('^&');
					$('#rem_quantity').html(dataArr[0]);
					$('#price').val(dataArr[1]);		
                }		
            });
	   $('#quantity').attr('disabled', false);
	   }

	   <!--- start quantity !-->
        $( "#quantity" ).keyup(function() {
        var quantity = $('#quantity').val();
		var price = $('#price').val();
		var rem_quantity = $('#rem_quantity').text();
		if(parseInt(quantity)>parseInt(rem_quantity) || parseInt(quantity)<=0 ){
		        bootbox.alert('Insufficient quantity !');
				$('#quantity').val('');
				//$('#tprice').text('');
				//return false;
		         //window.location.href = "http://localhost/furniture/billing.php";
		}
		else{
		var discount = $('#discount').val();
		
		var total = quantity*price;
		var afterDiscount = (total * discount)/100;
		var faterDisPrice = total-afterDiscount;
		
		var discounttax = $('#tax').val();	
		//var tprice2 = $('#tprice').text();	
		var afterDiscounttax = (total * discounttax)/100;
		$('#medicine_tax').val(afterDiscounttax.toFixed(2));
		var faterDistaxPrice = faterDisPrice+afterDiscounttax;
		
		$('#tprice').val(faterDistaxPrice);
		//alert(total);
		}
      });
	    <!-- end quantity -->
		
		
		
		<!--- start selling price----->
        $( "#price" ).keyup(function() {
        var quantity = $('#quantity').val();
		var price = $('#price').val();
		
		var discount = $('#discount').val();
		var total = quantity*price;
		var afterDiscount = (total * discount)/100;
		var faterDisPrice = total-afterDiscount;
		var discounttax = $('#tax').val();	
		//var tprice2 = $('#tprice').text();	
		var afterDiscounttax = (total * discounttax)/100;
		var faterDistaxPrice = faterDisPrice+afterDiscounttax;
		$('#tprice').val(faterDistaxPrice);
		
      });
	    <!--end quantity !-->
		
		
	   
	    <!----start discount !-->
     $( "#discount" ).keyup(function() {
		var quantity = $('#quantity').val();
		var discount = $('#discount').val();
		var price = $('#price').val();
		
		if(parseInt(discount)<0)
		{
			bootbox.alert('Invalid Discount !');
			$('#discount').val('');
		}	
	if(quantity!='' && quantity>0){
		if(discount!='' && discounttax=='')
		{
		var quantity = $('#quantity').val();
		var total = quantity*price;
		var discount = $(this).val();
		var discounttax = $('#tax').val();
		var afterDiscount = (total * discount)/100;
		var faterDisPrice = total-afterDiscount;
		$('#tprice').val(faterDisPrice);
		}
		
		 if(discount=='' && discounttax!='')
		{
		var quantity = $('#quantity').val();
		var discount = $(this).val();
		var total = quantity*price;
		var afterDiscount = (total * discount)/100;
		var faterDisPrice = total-afterDiscount;
		var discounttax = $('#tax').val();	
		//var tprice2 = $('#tprice').text();	
		var afterDiscounttax = (total * discounttax)/100;
		$('#medicine_tax').val(afterDiscounttax.toFixed(2));
		var faterDistaxPrice = faterDisPrice+afterDiscounttax;
		$('#tprice').val(faterDistaxPrice);
		}
		if(discount!='' && discounttax!='')
		{
		var quantity = $('#quantity').val();
		var discount = $(this).val();
		var total = quantity*price;
		var afterDiscount = (total * discount)/100;
		var faterDisPrice = total-afterDiscount;
		var discounttax = $('#tax').val();	
		//var tprice2 = $('#tprice').text();	
		var afterDiscounttax = (total * discounttax)/100;
		$('#medicine_tax').val(afterDiscounttax.toFixed(2));
		var faterDistaxPrice = faterDisPrice+afterDiscounttax;
		$('#tprice').val(faterDistaxPrice);
		}
		if(discount=='' && discounttax=='')
		{
		 var quantity = $('#quantity').val();
         var total = parseFloat(Math.round((quantity*price) * 100) / 100).toFixed(2);  
		
	     $('#tprice').val(total);		
		}
	}	
	else
	{
	var total = 0*price;
	$('#tprice').val(price);	
	}
	});
	 <!--end discount!-->
	 
	 <!----start tax---->
     $( "#tax" ).keyup(function() {
		var quantity = $('#quantity').val();
		var price = $('#price').val();
		var discount = $('#discount').val();
		var tax = $('#tax').val();
		
		var total = quantity*price;
		
		var afterDiscount = (total * discount)/100;
		
		var faterDisPrice = total-afterDiscount;
		var discounttax = $(this).val();	
		//var tprice2 = $('#tprice').text();	
		
		var afterDiscounttax = (faterDisPrice * discounttax)/100;
		
		$('#medicine_tax').val(afterDiscounttax.toFixed(2));
		
		var faterDistaxPrice = faterDisPrice+afterDiscounttax;
		$('#tprice').val(faterDistaxPrice.toFixed(2));
	 });
	 <!----end tax---->  
	
	
	
	
	
	
	
	
	
	
	<!---insert billing insert--->
	$('#add').unbind().click(function(){
		
	var doctor_name1 = $('#doctor_name').val();
	var customer_id1 = $('#customer_id').val();
	var customer_name1 = $('#customer_name').val();
	var customer_phone1 = $('#customer_phone').val();
	var products = $('#products').val();
	var quantity = $('#quantity').val();
	var price = $('#price').val();
	var discount = $('#discount').val();
	var tax= $('#tax').val();
	var medicine_tax= $('#medicine_tax').val();
	var tprice = $('#tprice').val();
	var  BillingCusTypeNew=$('#BillingCusTypeNew').val();
	var  BillingCusTypeOld=$('#BillingCusTypeOld').val();
	
	if(quantity=="")
	{
		bootbox.alert("Quantity Required !");			
	}
	if(products==null)
	{
		bootbox.alert("Please Select Medicine !");			
	}
	if(BillingCusTypeNew="")
	{
	var cus_type1 = "New";				
	}
	
     if(quantity!="" && price!=''){
	            $.ajax({
                type:"POST",
                url:"<?php echo$urlinsert;?>",			
                data: {
                           "cus_type": cus_type1,
			   "doctor_name": doctor_name1,
                           "customer_id": customer_id1,
	                   "customer_name": customer_name1,
	                   "customer_phone": customer_phone1,
	                   "product_id": products,
	                   "quantity": quantity,
	                   "price": price,
	                   "discount": discount,
	                   "tax": tax,
			   "medicine_tax":medicine_tax,
	                   "tprice": tprice
					   
	            },
		    success: function(data){
                    $("#responsedata").html(data);
  }
             });
		    $("#products").val('').trigger('change');
		    $('#quantity').val("");
	            $('#price').val("");
	            $('#discount').val("");
	            $('#tax').val("");
	            $('#tprice').val("");
		    $('#rem_quantity').text("");
		    
		    
		    
	
     }
			});
        
	<!---end billing insert--->    
	   
	   
	   
	   });
	   
	   });
	   
	   </script>
	   <script>
   $(document).ready(function(){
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
	<?php $url=$this->Html->url(array('controller'=>'Billings','action'=>'search'));?>    
	<script>
$(document).ready(function(){
$( ".productName" ).select2({        
    ajax: {
        url:"<?php echo$url;?>",
        dataType: 'json',
        delay: 250,
        data: function (params) {
            return {
                q: params.term // search term
            };
        },
        processResults: function (data) {
         
            // parse the results into the format expected by Select2.
            // since we are using custom formatting functions we do not need to
            // alter the remote JSON data
            return {
                results: data
            };
        },
        cache: true
    },
    minimumInputLength: 1
});
});

</script>
<?php $urlMember=$this->Html->url(array('controller'=>'Billings','action'=>'searchmember'));?>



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




<script>
$(document).ready(function(){
	
	$('#customer_id').keyup(function () {
		var customer_id=$('#customer_id').val();
	    		$.ajax({
                type:'POST',
                url:'<?php echo$urlchkcusId;?>',
                data:'member_id='+customer_id,
                success:function(p){
			$('#cus_id').val(p);
						
					
                }		
            });
	    });		
$('#customer_id').blur(function () {
	    var customer_id=$('#customer_id').val();
	    		$.ajax({
                type:'POST',
                url:'<?php echo$urlchkcusId;?>',
                data:'member_id='+customer_id,
                success:function(p){
			$('#cus_id').val(p);
						
					
                }		
            });
		if(customer_id!="" && $('#BillingCusTypeNew').prop('checked')){
				$.ajax({
                type:'POST',
                url:'<?php echo$urlchkcusId;?>',
                data:'member_id='+customer_id,
                success:function(p){
			if(p>0){
			bootbox.alert('Customer ID Already Exist! Try Another One');
			$('#customer_id').val("");
			return false;
			}			
					
                }		
            });			
		}
		
		
            });

});
</script>

<?php $urlchkcusphone=$this->Html->url(array('controller'=>'Billings','action'=>'chkcusphone'));?>
<script>
$(document).ready(function(){
	$('#customer_phone').keyup(function () {
		var customer_phone=$('#customer_phone').val();
		
	    		$.ajax({
                type:'POST',
                url:'<?php echo$urlchkcusphone;?>',
                data:'customer_phone='+customer_phone,
                success:function(p){
			$('#cus_phone').val(p);
                }		
            });
	});
	
	
$('#customer_phone').blur(function () {
            var customer_phone=$('#customer_phone').val();    
		if(customer_phone!="" && $('#BillingCusTypeNew').prop('checked')){
			$.ajax({
                type:'POST',
                url:'<?php echo$urlchkcusphone;?>',
                data:'customer_phone='+customer_phone,
                success:function(p){
			if(p>0){
			bootbox.alert('Customer contact Already Exist! Try Another One');
			$('#customer_phone').val("");
			}			
					
                }		
            });				
		}
		
		
            });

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

