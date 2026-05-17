	
               <div class="row">
				<div class="col-md-12">
				<!--Start table-->
				<div class="panel panel-default">
									   <div class="panel-heading"><?php echo __('Print Preview');?></div>      
									<div class="panel-body" >
									<div class="table-responsive">
									<div style="float:right;">
									<!--<b style="margin-left:2px;">Tin No : <span class="text-danger">09212725968S</span></b>-->
			                        
									<b style="margin-left:2px;">Date : <span class="text-danger"><?php echo $this->Time->format($dtFormat.'  ',$date); ?></span></b>
			                                   <b style="margin-left:2px;"><?php echo __('Bill Number');?> : <span class="text-danger"><?php  echo $bill_num;?></span></b>
			                                 </div>
									<!--First table-->
									
									<table class="table table-bordered table-striped" >
											<tbody>
												<tr>
												<td style="font-weight:bold;"><?php echo __('Customer details');?></td>
													</tr>
												<tr>
												<td><?php echo __('Doctor Name');?> : <?php echo $docName;?></td>
												</tr>
												<tr>
												<td><?php echo __('Customer ID');?> : <?php echo $cusId;?></td>
													</tr>
													<tr>
												<td><?php echo __('Customer Name');?> : <?php echo $cusName;?></td>
													</tr>
													<tr>
												<td><?php echo __('Contact');?> : <?php echo $cusPhone;?></td>
													
													</tr>
													
											</tbody>
										</table></div>
										<!--End first table-->
										
										<!--second table-->
									
		                          <div class="table-responsive">
		                              <table class="table table-bordered table-striped">
											<thead>
												<tr>
													<th><?php echo __('#');?></th>
													<th><?php echo __('Medicine Name');?></th>
													<th><?php echo __('Quantity');?></th>
													<th><?php echo __('Price');?></th>
													<th><?php echo __('Discount (%)');?></th>
													<th><?php echo __('Tax (%)');?></th>
													<th><?php echo __('Total');?></th>
													
												</tr>
											</thead>
											<tbody>
											<?php $total=0; $tQty=0;foreach($posts as $k=>$post):$total=$total+$post['Soldbilling']['actualprice'];$cashBack=$post['Soldbilling']['cashback'];$finaltax=$post['Soldbilling']['finaltax'];;$finaldiscount=$post['Soldbilling']['finaldiscount'];$tQty=$tQty+$post['Soldbilling']['quantity']; ?>
												<tr>
												<td><?php echo ++$k; ?>.</td>
												<td><?php echo $post['Soldbilling']['medicine_name'];?></td>
												<td><?php echo $post['Soldbilling']['quantity'];?></td>
												<td><?php echo $post['Soldbilling']['price'];?></td>
												<td><?php echo $post['Soldbilling']['discount'];?></td>
												<td><?php echo $post['Soldbilling']['tax'];?></td>
												<td><?php echo number_format($post['Soldbilling']['actualprice'],2);?></td>
				                        </tr>
										 <?php endforeach;unset($post);  ?>
						<tr>
			  <td></td>
			   <td>  		  
              </td>
			  
			  
			  <td> 
			  <?php echo __('T.Q');?>=<?php echo $tQty;  ?></td>
			  <td></td>
			  
			  <td><?php echo __('F.D');?>=<?php
                                                                                         echo $finaldiscount;
                                                                                 ?><br/>
										 <?php echo __('CashBack');?>=<?php echo$cashBack;?></td>
										<td><?php echo __('F.T');?>=<?php 
                                                                                           echo $finaltax;
                                                                                 ?></td>
										<td>
										<?php echo __('T');?>=<?php 
                                                                                         echo number_format($total,2);
                                                                                  ?>
										<br/>
										<?php echo __('F.T');?>=<?php 
                                                                                         echo round($finaltotal);
                                                                                  ?>
										</td>
			 </tr>					

                                </tbody>
										</table></div>
										
										
										<!--End second table-->
									<div class="table-responsive">	
								<table class="table table-bordered table-striped">
								<tr>
								<td>
								<?php echo $this->Html->link('<span class="fa fa-arrow-left"></span>&nbsp;'.__('Back'),array('action'=>'index'),array('escape' => false,'class'=>'btn btn-info'));?>
								<?php echo $this->Html->link('<span class="fa fa-print"></span>&nbsp;'.__('Print'),array('action'=>'printbill',$bill_num),array('target'=>'_blank','escape' => false,'class'=>'btn btn-default'));?>
								</td>
								</tr>
								
									</table></div>	
									</div>
								</div>
				 
				            </div>
								</div>
				 
		           </div>

			