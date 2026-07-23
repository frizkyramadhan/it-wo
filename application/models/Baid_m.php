<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Baid_m extends CI_Model
{

    function insert($set)
    {
        $this->db->insert('baid', $set);
    }

    function update($id)
    {
        $this->db->where('id_baid', $id)->update('baid', $_POST);
    }

    //        function select_position($id) {
    //        $this->db->select('jabatan.id_jabatan');
    //        $this->db->from('jabatan, wo');
    //        $this->db->where('jabatan.id_jabatan = wo.id_jabatan');
    //        $this->db->where(array('id_wo'=> $id));
    //        $id = $this->db->get()->row_array();
    //        return $id;
    //         }
    //         
    //         function select_project($id) {
    //        $this->db->select('project.id_project');
    //        $this->db->from('project, wo');
    //        $this->db->where('project.id_project = wo.id_project');
    //        $this->db->where(array('id_wo'=> $id));
    //        $id = $this->db->get()->row_array();
    //        return $id;
    //         }
    //         
    //         function select_name($id) {
    //        $this->db->select('karyawan.nama');
    //        $this->db->from('karyawan, wo');
    //        $this->db->where('karyawan.id_karyawan = wo.id_karyawan');
    //        $this->db->order_by('karyawan.nama ASC');
    //        $this->db->where(array('id_wo'=> $id));
    //        $id = $this->db->get()->row_array();
    //        return $id;
    //         }
    //         
    function select($id)
    {
        return $this->db->get_where('baid', array('id_baid' => $id))->row();
    }

    //        function getAllWo() {
    //            return $this->db->query('SELECT * FROM wo, karyawan, jabatan, project, departemen
    //                           WHERE karyawan.id_jabatan = jabatan.id_jabatan
    //                                AND karyawan.id_project = project.id_project
    //                                AND jabatan.id_dept = departemen.id_dept
    //                                AND wo.id_karyawan = karyawan.id_karyawan
    //                                ORDER BY wo.id_wo desc')->result();
    //        }

    function getAllBaid()
    {
        $this->db->select('*');
        $this->db->from('baid');
        $this->db->from('wo');
        $this->db->where('baid.id_wo = wo.id_wo');
        $this->db->order_by('id_baid desc');
        $query = $this->db->get();
        return $query->result();
    }

    function getAllWoByProject()
    {

        $nik = $this->session->userdata('nik');
        $kode_project = $this->login_m->dataPengguna($nik);

        $this->db->select('*');
        $this->db->from('wo');
        $this->db->from('project');
        $this->db->where('wo.id_project = project.id_project');
        $this->db->where('wo.place = "' . $kode_project->kode_project . '"');
        $this->db->order_by('wo.id_wo', 'desc');

        $query = $this->db->get();
        return $query->result();
    }

    function getSectionHeadName()
    {
        $nik = $this->session->userdata('nik');
        $crit = $this->login_m->dataPengguna($nik);

        $this->db->select('nik');
        $this->db->select('nama');
        $this->db->select('kode_project');
        $this->db->select('nama_jabatan');
        $this->db->select('nama_dept');
        $this->db->from('karyawan');
        $this->db->from('project');
        $this->db->from('departemen');
        $this->db->from('jabatan');
        $this->db->where('karyawan.id_project = project.id_project');
        $this->db->where('karyawan.id_jabatan = jabatan.id_jabatan');
        $this->db->where('jabatan.id_dept = departemen.id_dept');
        $this->db->where('jabatan.nama_jabatan like "%head%"');
        $this->db->where('project.kode_project = "' . $crit->kode_project . '"');
        $this->db->where('departemen.nama_dept = "' . $crit->nama_dept . '"');
        $query = $this->db->get();
        return $query->row();
    }


    function getBaidDetail($id)
    {
        $this->db->select('*');
        $this->db->from('baid');
        // $this->db->from('wo');
        //        $this->db->from('karyawan');
        //        $this->db->from('jabatan');
        //        $this->db->from('project');
        //        $this->db->from('departemen');
        //        $this->db->where('karyawan.id_jabatan = jabatan.id_jabatan');
        //        $this->db->where('karyawan.id_project = project.id_project');
        //        $this->db->where('jabatan.id_dept = departemen.id_dept');
        //        $this->db->where('wo.id_karyawan = karyawan.id_karyawan');
        //        $this->db->where('baid.id_karyawan = karyawan.id_karyawan');
        //        $this->db->where('wo.id_jabatan = jabatan.id_jabatan');
        //        $this->db->where('wo.id_project = project.id_project');
        // $this->db->where('baid.id_wo = wo.id_wo');
        $this->db->where('baid.id_baid = "' . $id . '"');

        $query = $this->db->get();
        return $query->row();
    }

    function getBaidCustDetail($id)
    {
        $this->db->select('*');
        $this->db->from('baid');
        $this->db->join('wo', 'baid.id_wo = wo.id_wo');
        $this->db->join('jabatan', 'wo.id_jabatan = jabatan.id_jabatan');
        $this->db->join('project', 'wo.id_project = project.id_project');
        $this->db->join('departemen', 'jabatan.id_dept = departemen.id_dept');
        $this->db->join('subkategori', 'wo.id_subkat = subkategori.id_subkat');
        $this->db->where('baid.id_baid = "' . $id . '"');

        $query = $this->db->get();
        return $query->row();
    }

    function generateAutoid()
    {

        $query = $this->db->query("select max(id_baid) as id from baid");
        $result = $query->row_array();
        $num = $result['id'] + 1;
        switch (strlen($num)) {
            case 1:
                $no_baid = "000000" . $num;
                break;
            case 2:
                $no_baid = "00000" . $num;
                break;
            case 3:
                $no_baid = "0000" . $num;
                break;
            case 4:
                $no_baid = "000" . $num;
                break;
            case 5:
                $no_baid = "00" . $num;
                break;
            case 6:
                $no_baid = "0" . $num;
                break;
            default:
                $no_baid = $num;
        }
        return $no_baid;
    }


    //	function getAllPerbekalan(){
    //		return $this->db->query("SELECT b.`id_perbekalan`,a.`nik`,a.`nama`,c.`nama_aset`,`jumlah`,`remarks`,`tanggal` 
    //                    FROM karyawan a JOIN perbekalan b ON a.`id_karyawan`=b.`id_karyawan`
    //                    JOIN `aset` c ON b.`id_aset`=c.`id_aset`")->result_array();
    //	}

    //        function get_karyawan_by_nik($nik) {
    //            return $this->db->query('SELECT karyawan.nik, karyawan.nama, jabatan.nama_jabatan, departemen.nama_dept, project.nama_project
    //            FROM karyawan, jabatan, departemen, project
    //            WHERE karyawan.id_jabatan=jabatan.id_jabatan
    //            AND jabatan.id_dept=departemen.id_dept
    //            AND karyawan.id_project=project.id_project
    //            AND karyawan.nik ='.$nik)->result_array();
    //        }
    //        
    //        function get_perbekalan_by_nik($nik) {
    //            return $this->db->query('SELECT perbekalan.id_perbekalan, karyawan.id_karyawan, karyawan.nik, karyawan.nama, jabatan.nama_jabatan, departemen.nama_dept, project.nama_project, aset.nama_aset, kategori.nama_kategori, perbekalan.jumlah, perbekalan.remarks, perbekalan.tanggal
    //                            FROM perbekalan, karyawan, aset, kategori, jabatan, departemen, project
    //                            WHERE perbekalan.id_karyawan=karyawan.id_karyawan
    //                            AND perbekalan.id_aset=aset.id_aset
    //                            AND karyawan.id_jabatan=jabatan.id_jabatan
    //                            AND jabatan.id_dept=departemen.id_dept
    //                            AND karyawan.id_project=project.id_project
    //                            AND aset.id_kategori=kategori.id_kategori
    //                            AND karyawan.nik ='.$nik)->result_array();
    //        }

    function deleteBaid($id)
    {
        $this->db->query("delete from baid where id_baid = " . $id);
    }

    //	function getPerbekalanById($id){
    //		return $this->db->query("SELECT * FROM perbekalan WHERE `id_perbekalan` = ".$id)->result_array();
    //	}

    //	function updatePerbekalan($id,$idKaryawan,$idAsset,$jumlah,$remarks,$tanggal){
    //		$this->db->query("UPDATE `perbekalan`
    //							SET `id_karyawan` = '".$idKaryawan."',
    //							  `id_aset` = '".$idAsset."',
    //							  `jumlah` = '".$jumlah."',
    //							  `remarks` = '".$remarks."',
    //							  `tanggal` = '".$tanggal."'
    //							WHERE `id_perbekalan` = '".$id."';");
    //	}

    //        function get_search() {
    //            $match = $this->input->post('nik');
    //            $this->db->select('*');
    //            //$this->db->from('perbekalan, karyawan, aset');
    //            $this->db->where('perbekalan.id_karyawan = karyawan.id_karyawan');
    //            $this->db->where('perbekalan.id_aset = aset.id_aset');
    //            $this->db->like('karyawan.nik',$match);
    //            $query = $this->db->get('perbekalan, karyawan, aset');
    //            return $query->row();
    //        }

}

/* End of file perbekalan_m.php */
/* Location: ./application/models/perbekalan_m.php */