<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inside extends CI_Controller{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('Mkeycard');
    $this->load->helper('form_helper');
    if ($this->session->userdata('logged')<>1)
    {
        redirect(site_url('Login'));
    }
  }

  function index()
  {
    $data = array(
			'page' => 'application/views/backend/teras.php',
			'm1' =>  'class = active',
			'm2' => '',
			'm3' => '',
			'm4' => ''
		);
		$this->load->view('shelter',$data);
  }

  public function sumsip()
  {
    $data = array(
			'page' => 'application/views/backend/sumsip.php',
			'm1' =>  '',
			'm2' => 'class = active',
			'm3' => '',
			'm4' => ''
		);
		$this->load->view('shelter',$data);
  }

  public function GetSipData()
  {
    $data = $this->Mkeycard->GetSip();
    echo json_encode($data);
  }

  public function addsip()
  {
    $data = array(
      'nosip' => $this->input->post('nosip'),
      'type' => $this->input->post('type'),
      'qtysip' => $this->input->post('qtysip'),
      'usefor' => $this->input->post('usefor'),
      'qtyawal' => $this->input->post('qtyawal'),
      'tahun' => $this->input->post('tahun')
    );
    $insert = $this->Mkeycard->SipAdd($data);
    echo json_encode(array("status" => true));
  }

  public function sipedit($value)
  {
    $data= $this->Mkeycard->GetSipId($value);
    echo json_encode($data);
  }

  public function updatesip()
  {
    $data = array(
      'type' => $this->input->post('type'),
      'qtysip' => $this->input->post('qtysip'),
      'usefor' => $this->input->post('usefor'),
      'qtyawal' => $this->input->post('qtyawal'),
      'tahun' => $this->input->post('tahun')
    );
    $this->Mkeycard->UpdateSip(array('nosip' => $this->input->post('nosip')),$data);
    echo json_encode(array("status" => true));
  }

  public function deletesip($id)
  {
    $this->Mkeycard->DeleteSip($id);
    echo json_encode(array("status" => true));
  }

  public function sumcard()
  {
    $data = array(
			'page' => 'application/views/backend/sumcard.php',
			'm1' =>  '',
			'm2' => '',
			'm3' => 'class = active',
			'm4' => ''
		);
		$this->load->view('shelter',$data);
  }

  public function dropnosip()
  {
    $data = $this->Mkeycard->GetNosipforDrop();
    echo json_encode($data);
  }

  public function GetCardData()
  {
    $data = $this->Mkeycard->GetCard();
    echo json_encode($data);
  }

  public function addcard()
  {
    $data = array(
      'cardno' => $this->input->post('cardno'),
      'nosip' => $this->input->post('nosip'),
      'receive' => $this->input->post('receive'),
      'qty' => $this->input->post('qty')
    );
    $insert = $this->Mkeycard->CardAdd($data);
    echo json_encode(array("status" => true));
  }

  public function editcard($value)
  {
    $value = str_replace('%20', ' ', $value);
    $data = $this->Mkeycard->GetCardNo($value);
    echo json_encode($data);
  }

  public function updatecard()
  {
    $data = array(
      'nosip' => $this->input->post('nosip'),
      'receive' => $this->input->post('receive'),
      'qty' => $this->input->post('qty')
    );
    $this->Mkeycard->UpdateCard(array('cardno' => $this->input->post('cardno')),$data);
    echo json_encode(array("status" => true));
  }

  public function deletecard($id)
  {
    $this->Mkeycard->DeleteCard($id);
    echo json_encode(array("status" => true));
  }

  public function record()
  {
    $data = array(
			'page' => 'application/views/backend/record_view.php',
			'm1' =>  '',
			'm2' => '',
			'm3' => '',
			'm4' => 'class = active'
		);
		$this->load->view('shelter',$data);
  }

  public function dropcardno()
  {
    $data = $this->Mkeycard->GetCardnoforDrop();
    echo json_encode($data);
  }

  public function GetRecordData()
  {
    $data = $this->Mkeycard->GetRec();
    echo json_encode($data);
  }

  public function addrec()
  {
    $data = array(
      'cardno' => $this->input->post('cardno'),
      'tgl' => $this->input->post('tgl'),
      'project' => $this->input->post('project'),
      'qtygen' => $this->input->post('qtygen'),
      'jf' => $this->input->post('jf'),
      'usefor' => $this->input->post('usefor')
    );
    $insert = $this->Mkeycard->RecAdd($data);
    echo json_encode(array("status" => true));
  }

  public function editrec($value)
  {
    $data= $this->Mkeycard->GetRecNo($value);
    echo json_encode($data);
  }

  public function updaterec()
  {
    $data = array(
      'cardno' => $this->input->post('cardno'),
      'tgl' => $this->input->post('tgl'),
      'project' => $this->input->post('project'),
      'qtygen' => $this->input->post('qtygen'),
      'jf' => $this->input->post('jf'),
      'usefor' => $this->input->post('usefor')
    );
    $this->Mkeycard->UpdateRec(array('no' => $this->input->post('no')),$data);
    echo json_encode(array("status" => true));
  }

  public function deleterec($id)
  {
    $this->Mkeycard->DeleteRec($id);
    echo json_encode(array("status" => true));
  }

}
