<div class="container">
<div class="row">
<?php echo $this->Session->flash();?>
    <div class="col-sm-9 col-sm-offset-2">
        <div class="panel panel-default mrg">
            <div class="panel-heading"><?php echo h($newsPost['News']['news_title']);?><button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button></div>
                <div class="panel-body">
			<div><strong></strong></div><br/>
			<div><?php echo str_replace("<script","",($newsPost['News']['news_desc']));?></div> 	
                </div>
            </div>
        </div>
    </div>
</div>
</div>