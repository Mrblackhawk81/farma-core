<?php echo $this->Html->css('/design300/assets/css/font-awesome.min');?>
<style>
 @media print {
  @page { margin: 0; }
  body { margin: 1.6cm; }
}
 </style>
<table class="logo">
    <tr>
        <td>

        </td>
        <td><p style="text-align: right;">
	    <?php  if(strlen($frontLogo)>0){?><?php echo$this->Html->image($frontLogo,array('alt'=>$siteName,'class'=>'img-responsive'));} else{?><?php echo$siteName;?><?php }?> 
           </p>
            <p style="text-align: right;">

                <b><?php echo$siteOrganization;?></b><br />
		<span class="fa fa-home"> </span> <?php echo$contact[2]; ?><br/>
                 <span class="fa fa-phone"> </span> <?php echo$contact[0]; ?><br/>
		 <span class="fa fa-envelope"> </span> <?php echo$contact[1]; ?>

            </p>
        </td>
    </tr>
</table>
<!-- Table for Details -->
<table class="details">

    <tr>
        <!-- Payment Info Slip Start-->
        <td>

            <table class="payment_details">
                <tr><th colspan="9"><?php echo __('Details');?></th></tr>
                <tr>
                <th ><b><?php echo __('#');?></b></th>
                <th ><b><?php echo __('Invoice Number');?></b></th>
                <th ><b><?php echo __('Supplier Mobile');?></b></th>
                <th ><b><?php echo __('Medicine Name');?></b></th>
                <th ><b><?php echo __('Quantity');?></b></th>
                <th ><b><?php echo __('Price Per Piece');?></b></th>
                <th ><b><?php echo __('Price');?></b></th>
                <th ><b><?php echo __('Expiry Date');?></b></th>
                <th><b><?php echo __('Return Date');?></b></th>
                </tr>
                <?php $sumQunatity=0;$sumPrice=0;  foreach($posts as $k=>$post):$sumQunatity=$sumQunatity+$post['Managereturnsupplier']['qty'];$sumPrice=$sumPrice+$post['Managereturnsupplier']['price'];?>
                  <tr>
                        <td><?php echo ++$k;?></td>
                        <td><?php echo $post['Managereturnsupplier']['invoice_no']; ?></td>
                        <td><?php echo $post['Supplier']['mobile']; ?></td>
                        <td><?php echo $post['Managereturnsupplier']['medicine_name']; ?></td>
                        <td><?php echo $post['Managereturnsupplier']['qty']; ?></td>
                        <td><?php echo $currency.' '.number_format($post['Managereturnsupplier']['price_one_piece'],2); ?></td>
                        <td><?php echo $currency.' '.number_format($post['Managereturnsupplier']['price'],2); ?></td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Managereturnsupplier']['expiry']); ?></td>
                        <td><?php echo $this->Time->format($dtFormat,$post['Managereturnsupplier']['created']); ?></td>
                </tr>
                    <?php endforeach; ?>
                    <?php unset($post);?>
                <tr>
			  <td></td>
			  <td></td>
			  <td></td>
			  <td></td>
                          <td> T.Q=<?php  echo$sumQunatity;?></td>
                          <td></td>
         		  <td>T=<?php  echo number_format($sumPrice,2);?> </td>
			  <td></td>
			  <td></td>
			 </tr>			    
                    
            </table>
            <!-- Table for Details -->
        </td>
        
    </tr>

</table>
<!-- Table for Details -->
<hr>


<style type="text/css">
        @media  print {
            body {
                -webkit-print-color-adjust: exact;
            }
            table.details tr th
            {
                background-color:#F2F2F2 !important;
            }

            .print_bg{
                background-color:#F2F2F2 !important;
            }


        }
        .print_bg{
            background-color:#F2F2F2 !important;
        }
        body{
            font-family: arial,helvetica;
            font-size: 13px;
            color: #000000;
        }

        table.logo{
            --border: 1px solid #000;
            border-collapse: inherit;
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;


            border-bottom: 2px solid #25221F;

        }
        table.emp{
            --border: 1px solid #000;
            width: 100%;
            margin-bottom: 10px;
             --background-color:#F2F2F2;

        }
        table.details,table.payment_details{
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;

        }
        table.payment_total{
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 10px;

        }
        table.emp tr td{
            width:30%;
            padding: 10px
        }
        table.details tr th{
            border: 1px solid #000000;
            background-color:#F2F2F2;
            font-size: 15px;
            padding: 10px
        }

        table.details tr td{
            vertical-align: top;
            width:30%;
            padding: 3px
        }

        table.payment_details>tbody>tr>td{
            border: 1px solid #000000;
            padding: 5px;

        }
        table.payment_total>tbody>tr>td{
            padding: 5px;
            width: 60%
        }
        table.logo >tbody>tr>td {
            border: 1px solid transparent;
        }
    </style>
         
<script type="text/javascript">
  setTimeout(function(){if (typeof(window.print) != 'undefined') {
    window.print();
    window.close();
}}, 1500);
</script>