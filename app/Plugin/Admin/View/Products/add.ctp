    <?php echo $this->Session->flash();
    
    echo $this->Html->script('typeahead.min');
echo $this->fetch('script');
    ?>
 <script type="text/javascript">
    $(document).ready(function(){
        $('#purchase_date').datetimepicker({locale:'<?php echo$configLanguage;?>',format:'<?php echo $dpFormat;?>'});
         $('#expiry_date').datetimepicker({locale:'<?php echo$configLanguage;?>',format:'<?php echo $dpFormat;?>'});
         });
</script> 
  
    <style type="text/css">
.bs-example{
	font-family: sans-serif;
	position: relative;
	margin: 50px;
}
.typeahead, .tt-query, .tt-hint {
	border: 2px solid #CCCCCC;
	border-radius: 8px;
	font-size: 24px;
	height: 40px;
	line-height: 30px;
	outline: medium none;
	padding: 8px 12px;
	width: 870px;
	
}
.typeahead {
	background-color: #FFFFFF;
}
.typeahead:focus {
	border: 2px solid #0097CF;
}
.tt-query {
	box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset;
}
.tt-hint {
	color: #999999;
}
.tt-dropdown-menu {
	background-color: #FFFFFF;
	border: 1px solid rgba(0, 0, 0, 0.2);
	border-radius: 8px;
	box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
	margin-top: 12px;
	padding: 8px 0;
	width: 870px;
}
.tt-suggestion {
	font-size: 24px;
	line-height: 24px;
	padding: 3px 20px;
}
.tt-suggestion.tt-is-under-cursor {
	background-color: #0097CF;
	color: #FFFFFF;
}
.tt-suggestion p {
	margin: 0;
}
</style>

    <div class="panel panel-default">
        <div class="panel-heading"><?php echo __('ADD Product');?></div>
        <div class="panel-body">
        <?php echo $this->Form->create('Product', array('class'=>'form-horizontal'));?>
            <div class="form-group">
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Rack');?><span class="text-danger"> *</span></small></label>
                <div class="col-sm-4">
                   <?php  echo $this->Form->select('rack_id',$rack,array('required'=>true,'style'=>'width:100%','class'=>'select2','empty'=>__('Please Select')));  ?>
                </div>
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Category');?><span class="text-danger"> *</span></small></label>
                <div class="col-sm-4">
                   <?php  echo $this->Form->select('category_id',$category,array('required'=>true,'style'=>'width:100%','class'=>'select2','empty'=>__('Please Select')));  ?>
                </div>
            </div>
            <div class="form-group">
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Medicine Name');?><span class="text-danger"> *</span></small></label>
                <div class="col-sm-10">
                   <?php echo $this->Form->input('name',array('required'=>true,'label' => false,'class'=>'form-control typeahead tt-query','placeholder'=>__('Press Any Key'),'div'=>false));?>
                </div>
        </div>
        
        <div class="form-group">
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Medicine Batch No');?><span class="text-danger"> *</span></small></label>
                <div class="col-sm-4">
                    <?php echo $this->Form->input('batch_no',array('required'=>true,'label' => false,'class'=>'form-control','placeholder'=>__('Medicine Batch No'),'div'=>false));?>
                </div>
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Medicine Expiry');?><span class="text-danger"> *</span></small></label>
                <div class="col-sm-4">
                <div class="input-group date" id="expiry_date">                        
                    <?php echo $this->Form->input('expiry_date',array('required'=>true,'type'=>'text','label' => false,'class'=>'form-control','div'=>false));?>
                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                </div>
                </div>
        </div>
        <div class="form-group">
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Packet');?><span class="text-danger"> *</span></small></label>
                <div class="col-sm-4 col-md-4" style="padding-left:0px;">
                        <div class="col-sm-5 col-md-5">
                        <?php for ($i = 1; $i <= 100; $i++) {
                            $packet[$i]=$i;
                         }?>
                        <?php  echo $this->Form->select('packet',$packet,array('required'=>true,'style'=>'width:100%','class'=>'select2','empty'=>__('No.Of Packet')));  ?>
                        </div>
                        <div class="col-sm-1 col-md-1" >
                                <span class="glyphicon glyphicon-remove"></span>
                        </div>
                        <div class="col-sm-5 col-md-5">
                         <?php for ($j = 1; $j <= 100; $j++) {
                            $quantity_piece[$j]=$j;
                         }?>
                        <?php  echo $this->Form->select('quantity_piece',$quantity_piece,array('required'=>true,'style'=>'width:100%','class'=>'select2','empty'=>__('Pack Quantity')));  ?>
                        </div>
                </div>
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Price');?><span class="text-danger"> *</span></small> </label>
                <div class="col-sm-4">
                     <?php echo $this->Form->input('onlyprice',array('required'=>true,'label' => false,'class'=>'form-control','placeholder'=>__('Price'),'div'=>false));?>
                </div>
                
                
        </div>
        <div class="form-group">
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Discount (%)');?></small></label>
                <div class="col-sm-4">
                   <?php echo $this->Form->input('discount',array('label' => false,'class'=>'form-control','placeholder'=>__('Discount (%)'),'div'=>false));?>
                </div>
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Tax (%)');?></small></label>
                <div class="col-sm-4">
                    <?php echo $this->Form->input('tax',array('label' => false,'class'=>'form-control','placeholder'=>__('Tax (%)'),'div'=>false));?>
                </div>
        </div>
        <div class="form-group">
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('MRP (per quantity)');?><span class="text-danger"> *</span></small></label>
                <div class="col-sm-4">
                    <?php echo $this->Form->input('mrp',array('required'=>true,'type'=>'text','label' => false,'class'=>'form-control','div'=>false));?>
                </div>
                <label class="col-sm-2 control-label"><small><?php echo __('Purchasing Date');?><span class="text-danger"> *</span></small></label>
               <div class="col-sm-4">
                <div class="input-group date" id="purchase_date">                        
                    <?php echo $this->Form->input('purchase_date',array('required'=>true,'value'=>date('d-m-Y'),'type'=>'text','label' => false,'class'=>'form-control','div'=>false));?>
                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                </div>
               </div>
        </div>
        <div class="form-group">
                <label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Supplier');?><span class="text-danger"> *</span></small></label>
                <div class="col-sm-4">
                    <?php  echo $this->Form->select('supplier_id',$supplier,array('required'=>true,'style'=>'width:100%','class'=>'select2','empty'=>__('Please Select')));  ?>
                </div>
		<label for="group_name" class="col-sm-2 control-label"><small><?php echo __('Supplier Inv. No.');?><span class="text-danger"> *</span></small></label>
                <div class="col-sm-4">
                   <?php echo $this->Form->input('invoice_no',array('required'=>true,'label' => false,'class'=>'form-control','placeholder'=>__('Supplier Inv. No.'),'div'=>false));?>
                 </div>
                              
        </div>
        
        
        
        
        
            <div class="form-group text-left">
                <div class="col-sm-offset-2 col-sm-6">
                    <button type="submit" class="btn btn-success"><span class="fa fa-plus-circle"></span> <?php echo __('Save');?></button>
                    <?php echo$this->Html->link('<span class="fa fa-close"></span> '.__('Close'),array('controller'=>'Products','action'=>'index'),array('class'=>'btn btn-danger','escape'=>false));?>
                </div>
            </div>
        <?php echo$this->Form->end();?>
        </div>
    </div>
    <?php $url=$this->Html->url(array('controller'=>'Products','action'=>'search'));?>
<script>
    $(document).ready(function(){
    $('input.typeahead').typeahead({
        name: 'typeahead',
        remote:'<?php echo$url;?>?key=%QUERY',
        limit : 100
    });
});
    </script>