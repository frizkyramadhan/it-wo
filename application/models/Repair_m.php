<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Repair_m extends CI_Model
{

    public function get_repair_pagination($limit = null, $start = null)
    {
        $post = $this->session->userdata('repair');
        $this->db->select('*, repair.status');
        $this->db->from('repair');
        $this->db->join('karyawan', 'repair.id_karyawan = karyawan.id_karyawan', 'left');
        $this->db->join('wo', 'repair.id_wo = wo.id_wo', 'left');
        $this->db->join('jabatan', 'wo.id_jabatan = jabatan.id_jabatan', 'left');
        $this->db->join('esis.perbekalan', 'wo.id_perbekalan = perbekalan.id_perbekalan', 'left');
        $this->db->join('esis.aset', 'perbekalan.id_aset = aset.id_aset', 'left');
        $this->db->join('project', 'repair.id_project = project.id_project', 'left');
        $this->db->join('departemen', 'repair.id_dept = departemen.id_dept', 'left');
        $this->db->join('vendor', 'repair.id_vendor = vendor.id_vendor', 'vendor');
        if (!empty($post['date1']) && !empty($post['date2'])) {
            $this->db->where("date_received BETWEEN '$post[date1]' AND '$post[date2]'");
        }
        if (!empty($post['project'])) {
            if ($post['project'] == 'null') {
                $this->db->where("repair.id_project IS NULL");
            } else {
                $this->db->where("repair.id_project", $post['project']);
            }
        }
        if (!empty($post['technician'])) {
            if ($post['technician'] == 'null') {
                $this->db->where("repair.id_karyawan IS NULL");
            } else {
                $this->db->where("repair.id_karyawan", $post['technician']);
            }
        }
        if (!empty($post['vendor'])) {
            if ($post['vendor'] == 'null') {
                $this->db->where("repair.id_vendor IS NULL");
            } else {
                $this->db->where("repair.id_vendor", $post['vendor']);
            }
        }
        if (!empty($post['no_repair'])) {
            $this->db->like("no_repair", $post['no_repair']);
        }
        if (!empty($post['no_wo'])) {
            $this->db->like("no_wo", $post['no_wo']);
        }
        if (!empty($post['pic'])) {
            $this->db->like("pic", $post['pic']);
        }
        if (!empty($post['item'])) {
            $this->db->like("item", $post['item']);
        }
        if (!empty($post['damage'])) {
            $this->db->like("issue", $post['damage']);
        }
        if (!empty($post['status'])) {
            $this->db->like("repair.status", $post['status']);
        }
        $this->db->limit($limit, $start);
        $this->db->order_by('repair.id_repair', 'desc');
        $repair = $this->db->get();
        return $repair;
    }

    function insert($set)
    {
        $this->db->insert('repair', $set);
    }

    function update($id)
    {
        $this->db->where('id_repair', $id)->update('repair', $_POST);
    }

    function select_dept($id)
    {
        $this->db->select('departemen.id_dept');
        $this->db->from('departemen, repair');
        $this->db->where('departemen.id_dept = repair.id_dept');
        $this->db->where(array('id_repair' => $id));
        $id = $this->db->get()->row_array();
        return $id;
    }

    function select_vendor($id)
    {
        $this->db->select('vendor.id_vendor');
        $this->db->from('vendor, repair');
        $this->db->where('vendor.id_vendor = repair.id_vendor');
        $this->db->where(array('id_repair' => $id));
        $id = $this->db->get()->row_array();
        return $id;
    }

    function select_project($id)
    {
        $this->db->select('project.id_project');
        $this->db->from('project, repair');
        $this->db->where('project.id_project = repair.id_project');
        $this->db->where(array('id_repair' => $id));
        $id = $this->db->get()->row_array();
        return $id;
    }

    function select_name($id)
    {
        $this->db->select('karyawan.id_karyawan');
        $this->db->from('karyawan, repair');
        $this->db->where('karyawan.id_karyawan = repair.id_karyawan');
        $this->db->order_by('karyawan.id_karyawan ASC');
        $this->db->where(array('id_repair' => $id));
        $id = $this->db->get()->row_array();
        return $id;
    }

    function select($id)
    {
        return $this->db->get_where('repair', array('id_repair' => $id))->row();
    }

    function getAllRepair()
    {
        $this->db->select('*');
        $this->db->from('repair');
        $this->db->join('karyawan', 'repair.id_karyawan = karyawan.id_karyawan', 'left');
        $this->db->join('wo', 'repair.id_wo = wo.id_wo', 'left');
        $this->db->join('jabatan', 'wo.id_jabatan = jabatan.id_jabatan', 'left');
        $this->db->join('esis.perbekalan', 'wo.id_perbekalan = perbekalan.id_perbekalan', 'left');
        $this->db->join('esis.aset', 'perbekalan.id_aset = aset.id_aset', 'left');
        $this->db->join('project', 'repair.id_project = project.id_project', 'left');
        $this->db->join('departemen', 'repair.id_dept = departemen.id_dept', 'left');
        $this->db->join('vendor', 'repair.id_vendor = vendor.id_vendor', 'vendor');
        $this->db->order_by('repair.id_repair desc');
        $query = $this->db->get();
        return $query->result();
    }


    function getRepairDetail($id)
    {
        $this->db->select('*, repair.status');
        $this->db->from('repair');
        $this->db->from('project');
        $this->db->from('departemen');
        $this->db->from('vendor');
        $this->db->join('karyawan', 'repair.id_karyawan = karyawan.id_karyawan', 'left');
        $this->db->join('wo', 'repair.id_wo = wo.id_wo', 'left');
        $this->db->join('jabatan', 'wo.id_jabatan = jabatan.id_jabatan', 'left');
        $this->db->where('repair.id_project = project.id_project');
        $this->db->where('repair.id_dept = departemen.id_dept');
        $this->db->where('repair.id_vendor = vendor.id_vendor');
        $this->db->where('repair.id_repair = "' . $id . '"');

        $query = $this->db->get();
        return $query->row();
    }

    function getDamageDetail($id)
    {
        $this->db->select('damage.id_damage, repair.id_wo, damage.id_repair, damage.id_spesifikasi, damage.damage, damage.cost, damage.remarks');
        $this->db->from('damage');
        $this->db->join('repair', 'damage.id_repair = repair.id_repair', 'left');
        $this->db->where('damage.id_repair = "' . $id . '"');

        $query = $this->db->get();
        return $query->result();
    }

    function getDamageDetailJson($id)
    {
        $this->db->select('damage.id_damage, repair.id_wo, damage.id_repair, damage.id_spesifikasi, damage.damage, damage.cost, damage.remarks, specifications.specification, components.component_name');
        $this->db->from('damage');
        $this->db->join('repair', 'damage.id_repair = repair.id_repair', 'left');
        $this->db->join('arka_assets.specifications', 'damage.id_spesifikasi = specifications.id', 'left');
        $this->db->join('arka_assets.components', 'specifications.component_id = components.id', 'left');
        $this->db->where('damage.id_repair = "' . $id . '"');

        $query = $this->db->get();
        return json_encode($query->result());
    }

    function generateAutoid()
    {

        $query = $this->db->query("select max(id_repair) as id from repair");
        $result = $query->row_array();
        $num = $result['id'] + 1;
        switch (strlen($num)) {
            case 1:
                $rep_no = "0000" . $num;
                break;
            case 2:
                $rep_no = "000" . $num;
                break;
            case 3:
                $rep_no = "00" . $num;
                break;
            case 4:
                $rep_no = "0" . $num;
                break;
            default:
                $rep_no = $num;
        }
        return $rep_no;
    }

    function deleteRepair($id)
    {
        $tables = array('repair', 'damage');
        $this->db->where('id_repair', $id);
        $this->db->delete($tables);
    }

    function deleteDamage($id)
    {
        $this->db->where('id_damage', $id);
        $this->db->delete('damage');
    }
}

/* End of file perbekalan_m.php */
/* Location: ./application/models/perbekalan_m.php */
