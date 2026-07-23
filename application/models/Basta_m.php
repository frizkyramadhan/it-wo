<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Basta_m extends CI_Model
{

   function getAllBasta()
   {
      $this->db->select('*');
      $this->db->from('basta');
      $this->db->join('wo', 'basta.id_wo = wo.id_wo', 'left');
      $this->db->join('karyawan', 'basta.id_karyawan = karyawan.id_karyawan', 'left');
      $this->db->join('jabatan', 'karyawan.id_jabatan = jabatan.id_jabatan', 'left');
      $this->db->order_by('basta.id_basta desc');
      $query = $this->db->get();
      return $query->result();
   }

   function insert($set)
   {
      $this->db->insert('basta', $set);
   }

   function update($id)
   {
      $this->db->where('id_basta', $id)->update('basta', $_POST);
   }

   function select($id)
   {
      return $this->db->get_where('basta', array('id_basta' => $id))->row();
   }


   function getBastaDetail($id)
   {
      $this->db->select('*');
      $this->db->from('basta');
      $this->db->join('karyawan k1', 'basta.id_karyawan = k1.id_karyawan', 'left');
      $this->db->join('jabatan j1', 'k1.id_jabatan = j1.id_jabatan', 'left');
      $this->db->where('id_basta', $id);

      $query = $this->db->get();
      return $query->row();
   }

   function getWoBastaDetail($id)
   {
      $this->db->select('*');
      $this->db->from('basta');
      $this->db->join('wo w1', 'basta.id_wo = w1.id_wo', 'left');
      $this->db->join('jabatan j1', 'w1.id_jabatan = j1.id_jabatan', 'left');
      $this->db->join('project p1', 'w1.id_project = p1.id_project', 'left');
      $this->db->join('subkategori s1', 'w1.id_subkat = s1.id_subkat', 'left');
      $this->db->where('id_basta', $id);

      $query = $this->db->get();
      return $query->row();
   }

   function generateAutoid()
   {

      $query = $this->db->query("select max(id_basta) as id from basta");
      $result = $query->row_array();
      $num = $result['id'] + 1;
      switch (strlen($num)) {
         case 1:
            $no_basta = "0000" . $num;
            break;
         case 2:
            $no_basta = "000" . $num;
            break;
         case 3:
            $no_basta = "00" . $num;
            break;
         case 4:
            $no_basta = "0" . $num;
            break;
         default:
            $no_basta = $num;
      }
      return $no_basta;
   }

   function delete($id)
   {
      $this->db->where('id_basta', $id);
      $this->db->delete('basta');
   }

   function select_it($id)
   {
      $this->db->select('karyawan.id_karyawan');
      $this->db->from('karyawan, basta');
      $this->db->where('karyawan.id_karyawan = basta.id_karyawan');
      $this->db->order_by('karyawan.nama ASC');
      $this->db->where(array('id_basta' => $id));
      $id = $this->db->get()->row_array();
      return $id;
   }
}

/* End of file perbekalan_m.php */
/* Location: ./application/models/perbekalan_m.php */
