<!DOCTYPE html>
<html lang="<?php echo$configLanguage;?>" dir="<?php echo$dirType;?>">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="<?php echo$siteName;?>" />
    <meta name="google-translate-customization" content="839d71f7ff6044d0-328a2dc5159d6aa2-gd17de6447c9ba810-f">
    <?php echo $this->Html->charset();?>
    <title><?php echo$siteName;?></title>
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tell the browser to be responsive to screen width -->
    <!-- Bootstrap 3.3.5 -->
    <?php
		echo $this->Html->meta('icon');
		echo $this->Html->css('style');
		echo $this->Html->css('bootstrap-switch.min.css');
        	echo $this->Html->css('/design300/assets/css/glyphicons.min');
		echo $this->Html->css('/design300/assets/css/font-awesome.min');
		echo $this->Html->css('/design400/css/bootstrap.min.css');
		echo $this->Html->css('/design400/css/AdminLTE.min.css');
		
		echo $this->Html->css('/design400/css/_all-skins.min.css');
		echo $this->Html->css('/design400/css/jquery-jvectormap-1.2.2.css');
		echo $this->Html->css('/design400/plugins/select2/select2.min.css');
		echo $this->Html->script('bootbox.min');

		 
		echo $this->fetch('meta');
		echo $this->fetch('css');
		echo $this->Html->script('/design400/js/jQuery-2.1.4.min.js');
		echo $this->Html->script('/design400/js/jquery-ui.min.js');
		echo $this->Html->script('/design400/js/bootstrap.min.js');
		echo $this->Html->script('/design400/js/Chart.min.js');
		echo $this->Html->script('/design400/js/legend.js');
		echo $this->Html->script('/design400/js/app.min.js');		
		echo $this->Html->script('/design400/js/jquery-jvectormap-1.2.2.min.js');
		echo $this->Html->script('/design400/js/jquery-jvectormap-world-mill-en.js');
		echo $this->Html->script('/design400/plugins/select2/select2.full.min.js');
		echo $this->Html->script('bootstrap-switch.min.js'); 
		echo $this->Html->script('moment-with-locales');
	        echo $this->Html->script('bootstrap-datetimepicker.min');  
	        echo $this->Html->script('main.custom.min');
		echo $this->Html->script('print');
		echo $this->fetch('script');
                echo $this->Js->writeBuffer();
		$UserArr=$this->Session->read('frontUser');
?>         <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <?php if($translate>0){?>
<div id="google_translate_element"></div><script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en', layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');
}
</script><script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<?php }?>
  <?php if($this->Session->check('frontUser')){?>
    <body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

      <header class="main-header">
        <!-- Logo -->
        
          <a href="#" class="logo">
          <!-- mini logo for sidebar mini 50x50 pixels -->
          <span class="logo-mini"><b><?php echo$siteName;?></b></span>
          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg"><b><?php echo$siteName;?> </b></span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
	      
	      
           <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <i class="fa fa-user"></i>
                  <span class="hidden-xs"><?php echo $UserArr['User']['name'];?></span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
                    <i class="fa fa-user"></i>
                    <p>
                      <?php echo $UserArr['User']['name'];?>
                      <small><?php echo __('Employee since');?> <?php echo $this->Time->format($dtFormat,$UserArr['User']['date_of_joining']);?></small>
		      <?php echo $this->Html->link(__('Change Password'),array('controller' => 'Changepasswords','action' => 'index'),array('class'=>'btn btn-default btn-flat','escape' => false));?>
		    
                    </p>
                  </li>
                  <!-- Menu Body -->
                 
                  <!-- Menu Footer-->
                  <li class="user-footer">
                    <div class="pull-left">
                      <?php echo $this->Html->link(__('Profile'),array('controller' => 'MyProfiles','action' => 'index'),array('class'=>'btn btn-default btn-flat','escape' => false));?>
                    </div>
                    <div class="pull-right">
                      <?php echo $this->Html->link(__('Sign Out'),array('controller' => 'Users','action' => 'logout'),array('class'=>'btn btn-default btn-flat','escape' => false));?>
                    </div>
                  </li>
                </ul>
              </li>
           </ul>
          </div>
        </nav>
      </header>
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          
          <!-- search form -->
          
          <!-- /.search form -->
          <ul class="sidebar-menu">
            <li class="header"><?php echo __('MAIN NAVIGATION');?></li>
	  </ul> 
          <!-- sidebar menu: : style can be found in sidebar.less -->
            
                    <ul id="sidebar-main" class="sidebar-menu">
	      <?php foreach($menuArr as $menuName=>$menu): $menuIcon=$menu['icon'];h($menuName);if(($menuName=="Payment" || $menuName=="Transaction History")){?>
	      <li <?php echo (strtolower($this->params['controller'])==strtolower($menu['controller']))?"class=\"active\"":"";?>><?php echo $this->Html->link("<i class=\"icon- $menuIcon\"></i><span class=\"menu-title\">&nbsp;$menuName</span>",array('controller' => $menu['controller'],'action'=>$menu['action']),array('escape' => false));?></li><?php }else{
	      if($menuName!="Payment" && $menuName!="Transaction History"){?>
	      <li <?php echo (strtolower($this->params['controller'])==strtolower($menu['controller']))?"class=\"active\"":"";?>><?php echo $this->Html->link("<i class=\"icon- $menuIcon\"></i><span class=\"menu-title\">&nbsp;$menuName</span>",array('controller' => $menu['controller'],'action'=>$menu['action']),array('escape' => false));?></li><?php }}?>
	      <?php endforeach;unset($menu);unset($menuName);unset($menuIcon);?>    
	    </ul>
        </section>
        <!-- /.sidebar -->
      </aside>

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        
        <!-- Main content -->
        <section class="content">
        <?php echo $this->fetch('content');?>
            </section><!-- /.Left col -->
                    </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      <footer class="main-footer">
           <?php echo$siteName;?> &copy; <?php echo $this->Time->format('Y',$siteYear);?>-<?php echo $this->Time->format('Y',$siteTimezone);?>
     </footer>
    
<?php } else{?>
	<body class="hold-transition login-page">
	<div class="verticalcenter">
	</div>
	
    <div class="login-box">
      <div class="login-logo">
       <?php echo$this->Html->image($frontLogo,array('alt'=>$siteName,'class'=>'brand'));?>
       </div><!-- /.login-box -->
	<?php echo $this->fetch('content');
	
	  }?>
	  
    
    </div><!-- /.login-logo -->
    <div class="modal fade" id="targetModal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-content">        
  </div>
</div>
</body>
</html>