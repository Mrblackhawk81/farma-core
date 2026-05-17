<?php
App::uses('SimplePasswordHasher', 'Controller/Component/Auth');
class ChangepasswordsController extends AppController
{
    public $helpers = array('Html', 'Form','Session');
    public $components = array('Session');
    public function index()
    {
       if ($this->request->is(array('post', 'put')))
        {
            $passwordHasher = new SimplePasswordHasher(array('hashType' => 'sha256'));
            $userValue=$this->Session->read('frontUser');
            $oldPassword=$passwordHasher->hash($this->request->data['Changepassword']['oldPassword']);
            $newPassword=$passwordHasher->hash($this->request->data['Changepassword']['password']);
            if($userValue['User']['password']==$oldPassword)
            {
                $this->Changepassword->id = $userValue['User']['id'];
                $this->request->data['Changepassword']['password']=$newPassword;
                if ($this->Changepassword->save($this->request->data))
                {
                    $this->Session->setFlash(__('Password Changed Successfully'),'flash',array('alert'=>'success'));
                }
            }
            else
            {
                $this->Session->setFlash(__('Invalid Password.'),'flash',array('alert'=>'danger'));
            }
            $this->redirect(array('action' => 'index'));
        }   
    }
}