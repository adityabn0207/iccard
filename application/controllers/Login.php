<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller{

  public function __construct()
  {
    parent::__construct();
    //Codeigniter : Write Less Do More
    $this->load->model('Mkeycard');
  }

  function index()
  {
        $this->load->view('backend/vlogin.php');
  }

  public function signin()
  {
    $username=$this->security->sanitize_filename($_POST['username']);
    $password=$this->security->sanitize_filename($_POST['password']);
    $ceknum=$this->Mkeycard->ceknum($username,md5($password))->num_rows();
    $rows=$this->Mkeycard->ceknum($username,md5($password))->row_array();
      if($ceknum>0){
        $this->session->set_userdata('username',$username);
        $this->session->set_userdata('logged',TRUE);
        $this->session->set_userdata('name',$rows['name']);
        $data = array(
    			'page' => 'application/views/backend/teras.php',
    			'm1' =>  'class = current',
    			'm2' => '',
    			'm3' => '',
    			'm4' => ''
    		);
        redirect('Inside', $data);
      }
      else
      {
        $this->session->set_flashdata('error','Maaf Anda Gagal Login');
        redirect('Login');
      }

  }

  public function logout()
  {
    $this->session->sess_destroy();
    redirect('Login');
  }

}
