<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beranda extends CI_Controller{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('Mkeycard');
    $this->load->helper('form_helper');
		$this->load->helper('path');
  }

  function index()
  {
    $data = array(
			'page' => 'application/views/chart.php',
			'm1' =>  'class = active',
			'm2' => '',
			'm3' => '',
			'm4' => ''
		);

    // data
    $data['graph'] = $this->Mkeycard->graph();
    $this->load->view('beranda_view',$data);
  }

  public function sumsip()
  {
    $data = array(
			'page' => 'application/views/content/sumsip.php',
			'm1' => '',
			'm2' => 'class = active',
			'm3' => '',
			'm4' => ''
		);
		$this->load->view('beranda_view',$data);
  }

  public function listsip()
  {
    $data = $this->Mkeycard->GetAllSip();
    echo json_encode($data);
  }

  public function ajaxedit($value)
  {
    $data = array(
      'isi' => $this->Mkeycard->GetNosip($value),
      'isi2' => $this->Mkeycard->QtyUseSip($value)
    );
    echo json_encode($data);
  }

  public function sumjf()
  {
    $data = array(
			'page' => 'application/views/content/sumjf.php',
			'm1' => '',
			'm2' => '',
			'm3' => 'class = active',
			'm4' => ''
		);
		$this->load->view('beranda_view',$data);
  }

  public function listjf()
  {
    $data = $this->Mkeycard->GetAllJf();
    echo json_encode($data);
  }

  public function Filterjfbysip($value)
  {
    $data = array(
			'page' => 'application/views/content/filterjf.php',
			'm1' => '',
			'm2' => '',
			'm3' => '',
			'm4' => 'class = active',
      'nosip' => $value
		);
		$this->load->view('beranda_view',$data);
  }

  public function JfbySip($value)
  {
    $data = $this->Mkeycard->jfbysip($value);
    echo json_encode($data);
  }

  public function Other($value='')
  {
    $data = array(
			'page' => 'application/views/content/kirimof.php',
			'm1' => '',
			'm2' => '',
			'm3' => '',
			'm4' => 'class = active'
		);
		$this->load->view('beranda_view',$data);
  }

  public function listof()
  {
    $data = $this->Mkeycard->Getof();
    echo json_encode($data);
  }

}
