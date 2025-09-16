<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mkeycard extends CI_Model{

  public function __construct()
  {
    parent::__construct();
    //Codeigniter : Write Less Do More
  }

  public function GetAllSip()
  {
    $q = $this->db->query('
						    SELECT
						        sip.nosip as nosip, sip.qtysip as qtysip, MIN(keycard.receive) as tanggal, sip.usefor as usefor
						    FROM sip
						    JOIN keycard
						      ON sip.nosip = keycard.nosip
						    GROUP BY sip.nosip
						        ');
    return $q->result();
  }

  public function GetNosip($value)
  {
    $y = $this->db->query('
									SELECT
											sip.nosip as nosip,
											sip.type as type,
											sip.usefor as usefor,
											sip.qtysip as qtysip,
											SUM(keycard.qty) AS terima
									FROM sip
									JOIN keycard
									ON sip.nosip = keycard.nosip
									WHERE sip.nosip = ?',$value);


    return $y->row();
  }

  public function QtyUseSip($value)
  {
    $x = $this->db->query('
									SELECT
										SUM(record.qtygen) AS pemakaian
									FROM record
									JOIN keycard
									ON record.cardno = keycard.cardno
									JOIN sip
									ON keycard.nosip = sip.nosip
									WHERE sip.nosip = ?'
									,$value);
    return $x->row();
  }

  public function GetAllJf()
  {
    $j = $this->db->query('
              SELECT
              tgl, jf, qtygen, usefor
              FROM record
              ORDER BY tgl DESC
              ');
    return $j->result();
  }

  public function ceknum($username,$password)
	{
		$this->db->where('username', $username);
		$this->db->where('password', $password);
		$q = $this->db->get('user');
		return $q;
	}

  public function GetSip()
  {
    $this->db->from('sip');
    $query = $this->db->get();
    return $query->result();
  }

  public function SipAdd($data)
  {
    $this->db->insert('sip', $data);
    return $this->db->insert_id();
  }

  public function GetSipId($value)
  {
    $this->db->from('sip');
    $this->db->where('nosip',$value);
    $query = $this->db->get();
    return $query->row();
  }

  public function UpdateSip($where,$data)
  {
    $this->db->update('sip', $data, $where);
    return $this->db->affected_rows();
  }

  public function DeleteSip($id)
  {
    $this->db->where('nosip',$id);
    $this->db->delete('sip');
  }

  public function GetCard()
  {
    $this->db->from('keycard');
    $query = $this->db->get();
    return $query->result();
  }

  public function CardAdd($data)
  {
    $this->db->insert('keycard', $data);
    return $this->db->insert_id();
  }

  public function GetCardNo($value)
  {
    $this->db->from('keycard');
    $this->db->where('cardno',$value);
    $query = $this->db->get();
    return $query->row();
  }

  public function GetNosipforDrop()
  {
    $this->db->select('nosip');
    $query = $this->db->get('sip');
    return $query->result();
  }

  public function UpdateCard($where,$data)
  {
    $this->db->update('keycard', $data, $where);
    return $this->db->affected_rows();
  }

  public function DeleteCard($id)
  {
    $this->db->where('cardno',$id);
    $this->db->delete('keycard');
  }

  public function GetRec()
  {
    $this->db->from('record');
    $query = $this->db->get();
    return $query->result();
  }

  public function GetCardnoforDrop()
  {

    $j = $this->db->query('
              SELECT
              cardno
              FROM sisapakai
              where
              sisa > 0
              OR
              pakai is NULL
              ');
    return $j->result();

    /*
    $this->db->select('cardno');
    $query = $this->db->get('keycard');
    return $query->result();
    */
  }

  public function RecAdd($data)
  {
    $this->db->insert('record', $data);
    return $this->db->insert_id();
  }

  public function GetRecNo($value)
  {
    $this->db->from('record');
    $this->db->where('no',$value);
    $query = $this->db->get();
    return $query->row();
  }

  public function UpdateRec($where,$data)
  {
    $this->db->update('record', $data, $where);
    return $this->db->affected_rows();
  }

  public function DeleteRec($id)
  {
    $this->db->where('no',$id);
    $this->db->delete('record');
  }

  public function jfbysip($value)
  {
    $result = $this->db->query(
      ' SELECT record.tgl, record.jf, record.qtygen, record.usefor
        FROM record
        JOIN keycard
        ON keycard.cardno = record.cardno
        JOIN sip
        ON sip.nosip = keycard.nosip
        WHERE sip.nosip = ?
        ORDER BY record.tgl ASC'
        ,$value
    );
    return $result -> result();
  }

  public function Getof()
  {
    $db2 = $this->load->database('db2', TRUE);

    $db2->select('product, tgl_pengiriman_of');
    $db2->from('kirimof');
    $db2->order_by('');
    $j = $db2->get();

    return $j->result();
  }

  public function graph()
  {
    $data = $this->db->query("
    SELECT
      MONTH(tgl) AS no,
      MONTHNAME(tgl) AS bulan,
      SUM(qtygen) AS jumlah
    FROM record 
    WHERE YEAR(tgl) = YEAR(CURDATE()) 
    GROUP BY bulan 
    ORDER BY no ASC
    ");
		return $data->result();
  }
}
