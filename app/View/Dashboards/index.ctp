<?php echo $this->Session->flash();?>
<?php
echo $this->Html->css('/design400/css/perfect-scrollbar.css');
echo $this->Html->css('/design400/fullcalendar/css/fullcalendar.min.css');
echo $this->Html->css('/design400/css/profile.css');
echo $this->Html->script('/design400/fullcalendar/js/fullcalendar.min.js');
echo $this->Html->script('/design400/js/perfect-scrollbar.js');
?>

<?php

  $dateArr=array();
   foreach($leave as $value):
   $dateArr[]=array('start'=>$value['Application']['leave_date'],'color'=>'grey','title'=>$value['Leavetype']['name'],'tip'=>'');
   endforeach; unset($value);
   foreach($calender as $value):
   $dateArr[]=array('start'=>$value['Attendance']['date'],'color'=>'red','title'=>'Absent'.' '.$value['Leavetype']['name'],'tip'=>'');
   endforeach; unset($value);
   foreach($holiday as $value):
   $dateArr[]=array('start'=>$value['Holiday']['date'],'color'=>'grey','title'=>$value['Holiday']['occasion'],'tip'=>'');
   endforeach; unset($value);
   foreach($present as $value):
     if($value['Attendance']['check_in']){
   $dateArr[]=array('start'=>$value['Attendance']['date'].' '.$value['Attendance']['check_in'],'color'=>'#5cb85c','title'=>'','tip'=>$this->Time->format('h:i:s A',$value['Attendance']['check_in']));
     }
   endforeach; unset($value);
    foreach($present as $value):
    if($value['Attendance']['check_out']){
   $dateArr[]=array('start'=>$value['Attendance']['date'].' '.$value['Attendance']['check_out'],'color'=>'#d9534f','title'=>'','tip'=>$this->Time->format('h:i:s A',$value['Attendance']['check_out']));
    }
   endforeach; unset($value);
   
   foreach($present as $value):
   if($value['Attendance']['check_in']==null || $value['Attendance']['check_out']==null){
   $dateArr[]=array('start'=>$value['Attendance']['date'],'color'=>'blue','title'=>'Present','tip'=>'');
   }
   endforeach; unset($value);
   $dataArr=json_encode($dateArr);
?>
<div class="row">	
			<div class="col-sm-2">
			<?php if($checkInStatus){echo$this->Html->link('<i class="fa fa-tasks"></i>&nbsp;'.__('Check In'),array('controller'=>'Dashboards','action'=>'checkin'),array('escape'=>false,'class'=>'btn btn-success'));}
			   elseif($checkOut) {echo$this->Html->link('<i class="fa fa-sign-out"></i>&nbsp;'.__('Check Out'),array('controller'=>'Dashboards','action'=>'checkout'),array('escape'=>false,'class'=>'btn btn-danger'));}?><br/><br/>
			<?php
			if($post['Dashboard']['photo'])
			     $memberImg='photo/'.$post['Dashboard']['photo'];
			     else
			     $memberImg='default.jpg';?>
			<?php echo$this->Html->image($memberImg,array('class'=>'img-responsive img-thumbnail','height'=>100,'alt' => $post['Dashboard']['name']));?>
				        <p>
            				<h3 style="text-align: center"><?php echo $post['Dashboard']['name'];?></h3>
            				<h6 style="text-align: center"><?php echo $post['DepartmentsDesignation']['name'];?></h6>
            				<h6 style="text-align: center;background: rgb(235, 235, 235);padding: 10px;"><strong><?php echo __('At work for');?> : </strong>
					<?php if($post['Dashboard']['date_of_joining']){ echo $this->Function->remainingTime($post['Dashboard']['date_of_joining'],$currentDateTime);}else{echo __('Not Specified');}?>
                                        </h6>
            				</p>
			</div>
			
			<div class="col-sm-6">
			<div class="box box-danger">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-pencil"></i>&nbsp;<?php echo __('Personal Details');?></h3>
                </div>
                <div class="box-body contentHolder">
		<table class="table table-bordered">
		<tr>
		<td class="text-primary"><?php echo __('Name');?></td><td ><?php if($post['Dashboard']['name']){ echo $post['Dashboard']['name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Father Name');?></td><td ><?php if($post['Dashboard']['father_name']){ echo $post['Dashboard']['father_name']; }else{echo __('Not Specified');}?></td>
                </tr>	
                <tr>
		<td class="text-primary"><?php echo __('Date of Birth');?></td><td ><?php if($post['Dashboard']['dob']){ echo $this->Time->format($dtFormat,$post['Dashboard']['dob']); }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Gender');?></td><td ><?php if($post['Dashboard']['sex']){ echo $post['Dashboard']['sex']; }else{echo __('Not Specified');}?></td>
                </tr>         
		<tr>
		<td class="text-primary"><?php echo __('Phone');?></td><td ><?php if($post['Dashboard']['phone']){ echo $post['Dashboard']['phone']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Local Address');?></td><td ><?php if($post['Dashboard']['local_address']){ echo $post['Dashboard']['local_address']; }else{echo __('Not Specified');}?></td>
                </tr>
		<tr>
		<td class="text-primary"><?php echo __('Permanent Address');?></td><td ><?php if($post['Dashboard']['permanent_address']){ echo $post['Dashboard']['permanent_address']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('E-Mail');?></td><td ><?php if($post['Dashboard']['email']){ echo $post['Dashboard']['email']; }else{echo __('Not Specified');}?></td>
                </tr>
		</table>
            
                </div></div>
		
		
			</div>
			<div class="col-sm-4">
				<div class="box box-primary panel-profile">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-bullhorn"></i>&nbsp;<?php echo __('Notice Board');?></h3>
                </div>
                <div class="box-body">
			<div id="scrollbar2" class="contentHolder">
			<?php $url=$this->Html->url(array('controller'=>'News'));
			        foreach($news as $value):$newsId=$value['News']['id'];?>
				<div class="profile-event">
				<div class="date-formats">
				<span><?php echo$this->Time->format('d',$value['News']['created']);?></span>
				<small><?php echo$this->Time->format('m ,Y',$value['News']['created']);?></small>
				</div>
				<div class="overflow-h">
				<h3 class="heading-xs">
				<?php echo$this->Html->link($value['News']['news_title'],'javascript:void(0)',array('onclick'=>"show_modal('$url/show/$newsId');",'escape'=>false));?>
				</h3>
				<p><p><?php echo substr($value['News']['news_desc'],0,50);?></p></p>
				</div>
				</div>
			<?php endforeach;unset($value);?>	
			</div>

                </div></div>
        
	</div>
</div>





<div class="row">	
			<div class="col-sm-2">
				 <div class="alert alert-danger text-center">
                                                                            <strong><?php echo __('Attendance');?> </strong>
                                                                            <div> <?php if($totalEmployeeAttendance!=null && $totalAttendance!=null){ echo  $totalEmployeeAttendance.'/'.$totalAttendance;}else{echo __('N/A');}?> </div>
                                                                    </div>
								    <div class="alert alert-danger text-center">
                                                                             <strong><?php echo __('Attendance %');?></strong>
                                                                             <?php $percentAge=null; if($totalAttendance!=0){$percentAge=($totalEmployeeAttendance*100)/$totalAttendance;}?>
                                                                            <div> <?php if($percentAge){ echo number_format($percentAge,2);}else{echo __('N/A');}?> </div>
                                                                        </div>
									
								    
			</div>
			
			<div class="col-sm-6">
			<div class="box box-danger">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-briefcase"></i>&nbsp;<?php echo __('Company Details');?></h3>
                </div>
                <div class="box-body contentHolder">
		<table class="table table-bordered">
		<tr>
		<td class="text-primary"><?php echo __('Employee ID');?></td><td ><?php if($post['Dashboard']['emp_id']){ echo $post['Dashboard']['emp_id']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Department');?></td><td ><?php if($post['Department']['name']){ echo $post['Department']['name']; }else{echo __('Not Specified');}?></td>
                </tr>	
                <tr>
		<td class="text-primary"><?php echo __('Designation');?></td><td ><?php if($post['DepartmentsDesignation']['name']){ echo $post['DepartmentsDesignation']['name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Date of Joining');?></td><td ><?php if($post['Dashboard']['date_of_joining']){ echo $this->Time->format($dtFormat,$post['Dashboard']['date_of_joining']); }else{echo __('Not Specified');}?></td>
                </tr>         
		<tr>
		<td class="text-primary"><?php echo __('Exit Date');?></td><td ><?php if($post['Dashboard']['exit_date']){ echo $this->Time->format($dtFormat,$post['Dashboard']['exit_date']); }else{echo __('Not Specified');}?></td>
                <td class="text-primary"><?php echo __('Basic Salary');?></td><td ><?php if($post['Dashboard']['joining_sal']){ echo $currency.''.$post['Dashboard']['joining_sal']; }else{echo __('Not Specified');}?></td>
                </tr>
		<tr>
		<td class="text-primary"><?php echo __('Status');?></td><td colspan="3"><span class="label label-<?php if($post['Dashboard']['status']=="1")echo"success";else echo"danger";?>"><?php if($post['Dashboard']['status']=="1"){echo __('Active');}else{echo __('Inactive');} ?></span></td>
		</tr>
		</table>
            
                </div></div>
		
	
		
		
			</div>
			<div class="col-sm-4">
			<div class="box box-primary">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-send"></i>&nbsp;<?php echo __('Upcoming Holidays');?></h3>
                </div>
                <div class="box-body contentHolder">
			<?php  foreach($allHoliday as $value):?>
				<div class="table-responsive"> 	
				    <table class="table">
				     <tr>
					<td width="50%" align="left"><?php if($value['Holiday']['occasion']){ echo '<strong><span class="text-danger">'.$value['Holiday']['occasion'].'</span></strong>';}else{echo __('Not Specified');} ?></td>
					<td width="50%" align="right"><?php if($value['Holiday']['date']){ echo '<strong><span class="text-default">'.$this->Time->format('d F Y',$value['Holiday']['date']).'</span></strong>';}else{echo __('Not Specified');}?></td>
				    </tr>
				    </table>
				</div>    
			<?php endforeach;unset($value);?>

                </div></div>
			
			
				
			</div>
</div>




<div class="row">	
			<div class="col-sm-2">
			
									<div class="alert alert-info text-center">
                                                                            <strong><?php echo __('Award');?> </strong>
                                                                            <div> <?php if($awardCount){ echo$awardCount;}else{?>0<?php }?> </div>
                                                                    </div>
				<div class="alert alert-info text-center">
                                                                            <strong><?php echo __('Leave');?> </strong>
                                                                            <div> <?php  echo  $empLeaveCount.'/'.$allLeaveTypeCount;?> </div>
                                                                    </div>
			</div>
			
			<div class="col-sm-6">
			<div class="box box-danger">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-pencil"></i>&nbsp;<?php echo __('Bank Account Details');?></h3>
                </div>
                <div class="box-body contentHolder">
		<table class="table table-bordered">
		<tr>
		<td class="text-primary"><?php echo __('Account Holder Name');?></td><td ><?php if($post['Dashboard']['account_name']){ echo $post['Dashboard']['account_name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('Account Number');?></td><td ><?php if($post['Dashboard']['account_number']){ echo $post['Dashboard']['account_number']; }else{echo __('Not Specified');}?></td>
                </tr>	
                <tr>
		<td class="text-primary"><?php echo __('Bank Name');?></td><td ><?php if($post['Dashboard']['bank_name']){ echo $post['Dashboard']['bank_name']; }else{echo __('Not Specified');}?></td>
		<td class="text-primary"><?php echo __('IFSC Code');?></td><td ><?php if($post['Dashboard']['ifsc_code']){ echo $post['Dashboard']['ifsc_code']; }else{echo __('Not Specified');}?></td>
                </tr>         
		<tr>
		<td class="text-primary"><?php echo __('PAN Number');?></td><td ><?php if($post['Dashboard']['pan_number']){ echo $post['Dashboard']['pan_number']; }else{echo __('Not Specified');}?></td>
                <td class="text-primary"><?php echo __('Branch');?></td><td ><?php if($post['Dashboard']['branch']){ echo $post['Dashboard']['branch']; }else{echo __('Not Specified');}?></td>
                </tr>
		</table>
                </div></div>
        
	
		
		
			</div>
			<div class="col-sm-4">
				<div class="box box-primary">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-trophy"></i>&nbsp;<?php echo __('Awards');?></h3>
                </div>
                <div class="box-body contentHolder">
			
			<?php  foreach($awardRecord as $value):?>
				    <table class="table">
				     <tr>
					<td  width="30%" align="left"><?php if($value['Employee']['name']){ echo '<strong><span class="text-danger">'.$value['Employee']['name'].'</span></strong>';}else{echo __('Not Specified');} ?></td>
					<td width="30%" align="left"><?php if($value['Award']['name']){ echo '<strong><span class="text-info">'.$value['Award']['name'].'</span></strong>';}else{echo __('Not Specified');} ?></td>
					<td width="40%" align="right"><?php if($value['Award']['date']){ echo '<strong><span class="text-default">'.$this->Time->format('F Y',$value['Award']['date']).'</span></strong>';}else{echo __('Not Specified');}?></td>
				    </tr>
				    </table>
				  
			<?php endforeach;unset($value);?>	
			

                </div></div>
			</div>
</div>
	
	
	
	
	
	<div class="row">	
			<div class="col-sm-2">
				<div class="box box-primary">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-birthday-cake"></i>&nbsp;<?php echo __('Birthdays');?></h3>
                </div>
                <div class="box-body contentHolder">
			<?php  foreach($birtdayArr as $value):?>
				    <table class="table">
				     <tr>
					<td   align="left"><?php if($value['Employee']['name']){ echo '<strong><span class="text-danger">'.$value['Employee']['name'].'</span></strong>'.'&nbsp;<strong>'.__('has birthday on').'</strong>';}else{echo __('Not Specified');} ?>
					<br/>
					<?php if($value['Employee']['dob']){ echo '<strong><span class="text-primary">'.$this->Time->format('d F',$value['Employee']['dob']).'</span></strong>';}else{echo __('Not Specified');}?>
					</td>
					</tr>
				    </table>
			<?php endforeach;unset($value);?>
				
			

                </div></div>
			</div>
			
			<div class="col-sm-10">
			
	                <div class="box box-success">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-tasks"></i>&nbsp;<?php echo __('Attendance');?></h3>
                  
                </div><!-- /.box-header -->
                <div class="box-body no-padding">
                  <div class="row">	
			
			<div class="col-sm-12">
				<div class="panel panel-midnightblue">
					<div class="panel-heading">
					<span ><label  class="btn" style="background-color: gray;"></label> <?php echo __('Holiday');?></span>
					<span style="padding-left:16px;"><label  class="btn" style="background-color: blue;"></label> <?php echo __('Present');?></span>
				        <span style="padding-left:16px;"><label  class="btn" style="background-color: red;"></label> <?php echo __('Absent');?></span>
					<span style="padding-left:16px;"><label  class="btn btn-success"></label> <?php echo __('Check In');?></span>
                                        <span style="padding-left:16px;"><label class="btn btn-danger"></label> <?php echo __('Check Out');?></span>
					<br/>
					<span class="text-info"><strong><?php echo __('Last Absent');?> : </strong></span><span class="text-danger"><strong><?php  echo$this->Function->attandanceAbsent($post['Dashboard']['id'],$currentDateTime);?></strong></span></div>
					<div id="calendar"></div><div style="margin-top: 155px;">&nbsp;</div>
				</div>
			</div>
		</div>
	
                </div><!-- /.box-body -->
              </div><!-- /.box -->
		
		
			
				
			</div>
</div>



 <script type="text/javascript">
    $(document).ready(function() {
	var currentLangCode = 'en';
    /* initialize the calendar
    -----------------------------------------------------------------*/
    $('#calendar').fullCalendar({
      header: {
        left: 'prev,next today',
        center: 'title',
        right: 'month,basicWeek,basicDay'
      },
      defaultDate: '<?php echo$currentDateTime;?>',
      lang: currentLangCode,
      editable: false,
      eventLimit: true, // allow "more" link when too many events
      events: <?php echo$dataArr; ?>,
       eventRender: function(event, element) {
      $(element).tooltip({title: '<h6>'+event.title+'</h6>'+event.tip,placement:'bottom',delay: 50,container:'body',html:true});             
  }
    });
      });
</script>
<script>
    $(document).ready(function() {
        $('.contentHolder').perfectScrollbar();
    });
</script>
