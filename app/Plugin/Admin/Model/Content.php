<?php
class Content extends AppModel
{
   public $validationDomain = 'validation';
  public $actsAs = array('search-master.Searchable');
  public $filterArgs = array('keyword' => array('type' => 'like','field'=>'Content.link_name'));
}
?>