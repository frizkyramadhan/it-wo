<?php

class Activity extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        check_not_login();
        $this->load->model('job_m');
        $this->load->model('login_m');
        $this->load->model('activity_m');
    }

    function add($id)
    {
        $id = $this->input->post('id_wo');
        $data = array(
            'id_wo' => $_POST['id_wo'],
            // 'start' => $_POST['start'],
            // 'finish' => $_POST['finish'],
            'start_date' => $_POST['start_date'],
            'start_time' => $_POST['start_time'],
            'finish_date' => $_POST['finish_date'],
            'finish_time' => $_POST['finish_time'],
            // 'id_job' => $_POST['id_job'],
            'id_jobsub' => $_POST['id_jobsub'],
            'detail' => $_POST['detail'],
            'id_karyawan' => $_POST['id_karyawan'],
        );
        $this->db->insert('activity', $data);

        // email config
        $this->email_config();
        $wo = "select * from wo 
                join jabatan on wo.id_jabatan = jabatan.id_jabatan
                join project on wo.id_project = project.id_project
                join departemen on jabatan.id_dept = departemen.id_dept
                join karyawan on wo.acknowledge = karyawan.id_karyawan
                join kategori on wo.id_kategori = kategori.id_kategori
                join subkategori on wo.id_subkat = subkategori.id_subkat
                where wo.id_wo = " . $id;
        $w = $this->db->query($wo)->row();

        $act = "select * from activity 
                join job_subkategori on activity.id_jobsub = job_subkategori.id_jobsub
                join job on job_subkategori.id_job = job.id_job
                join wo on activity.id_wo = wo.id_wo
                join karyawan on activity.id_karyawan = karyawan.id_karyawan
                where wo.id_wo = " . $id;
        $a = $this->db->query($act)->result();

        $this->email->clear();

        $body = 'Dear All IT,
                <br /><br />Ini adalah pemberitahuan dari Arkananta IT Work Order.<br> Silahkan akses ke http://192.168.32.37/it-wo. </p>
                <br>Di bawah ini adalah catatan aktifitas dari IT WO nomor <b>' . $w->no_wo . '</b> dengan rincian sebagai berikut:<br> 
                <table>
                   <tr>
                        <td>Date</td>
                        <td>:</td>
                        <td><b>' . $w->date . '</b></td>
                    </tr>
                    <tr>
                        <td>Name</td>
                        <td>:</td>
                        <td><b>' . $w->name . '</b></td>
                    </tr>
                    <tr>
                        <td>Project</td>
                        <td>:</td>
                        <td><b>' . $w->kode_project . '</b></td>
                    </tr>
                    <tr>
                        <td>Issue</td>
                        <td>:</td>
                        <td><b>' . $w->issue . '</b></td>
                    </tr>
                </table>
                <table width="100%" border="1" cellspacing="5" cellpadding="5">
                   <tr>
                        <th bgcolor="#CCCCCC">No</th>
                        <th bgcolor="#CCCCCC">Technician</th>
                        <th bgcolor="#CCCCCC">Start</th>
                        <th bgcolor="#CCCCCC">Finish</th>
                        <th bgcolor="#CCCCCC">Job</th>
                        <th bgcolor="#CCCCCC">Activity</th>
                    </tr>
                    <tr>';
        $i = 1;
        foreach ($a as $row) :
            $body .= '
                        <td>' . $i++ . '</td>
                        <td>' . $row->nama . '</td>
                        <td>' . $row->start_date . ' ' . $row->start_time . '</td>
                        <td>' . $row->finish_date . ' ' . $row->finish_time . '</td>
                        <td>' . $row->job_code . ' - ' . $row->job_name . '</td>
                        <td>' . $row->detail . '</td>
                    </tr>';
        endforeach;
        $body .= '</table>
                <br>
                Terima kasih, Salam ARKA BISA!';

        //$list = array($w->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
        // $list = array($w->cp, $w->email);
        //$this->email->initialize($config);
        $this->email->from('notification@it.arka.co.id', 'Noreply Notification IT');
        //$this->email->to($row->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
        // $this->email->to($list);
        $this->email->to('eko.huri@arka.co.id, hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id, muhammad.fadhlan@arka.co.id, nabila.ayu@arka.co.id');
        $this->email->subject('Activity Logs ' . $row->nama . ' on Arkananta IT Work Order #' . $w->no_wo);
        $this->email->message($body);

        if ($this->email->send()) {
            redirect('wo/detail/' . $id);
        } else {
            echo $this->email->print_debugger();
        };
    }

    function edit($id_wo, $id)
    {
        $id_wo = $this->input->post('id_wo');
        $id = $this->input->post('id_act');
        $data = array(
            // 'start' => $_POST['start'],
            // 'finish' => $_POST['finish'],
            'start_date' => $_POST['start_date'],
            'start_time' => $_POST['start_time'],
            'finish_date' => $_POST['finish_date'],
            'finish_time' => $_POST['finish_time'],
            // 'id_job' => $_POST['id_job'],
            'id_jobsub' => $_POST['id_jobsub'],
            'detail' => $_POST['detail'],
            'id_karyawan' => $_POST['id_karyawan'],
        );
        $where = array('id_act' => $id);
        $this->db->update('activity', $data, $where);

        // email config
        $this->email_config();
        $wo = "select * from wo 
                join jabatan on wo.id_jabatan = jabatan.id_jabatan
                join project on wo.id_project = project.id_project
                join departemen on jabatan.id_dept = departemen.id_dept
                join karyawan on wo.acknowledge = karyawan.id_karyawan
                join kategori on wo.id_kategori = kategori.id_kategori
                join subkategori on wo.id_subkat = subkategori.id_subkat
                where wo.id_wo = " . $id_wo;
        $w = $this->db->query($wo)->row();

        $act = "select * from activity 
                join job_subkategori on activity.id_jobsub = job_subkategori.id_jobsub
                join job on job_subkategori.id_job = job.id_job
                join wo on activity.id_wo = wo.id_wo
                join karyawan on activity.id_karyawan = karyawan.id_karyawan
                where wo.id_wo = " . $id_wo;
        $a = $this->db->query($act)->result();

        $this->email->clear();

        $body = 'Dear All IT,
                <br /><br />Ini adalah pemberitahuan dari Arkananta IT Work Order.<br> Silahkan akses ke http://192.168.32.37/it-wo. </p>
                <br>Di bawah ini adalah catatan aktifitas dari IT WO nomor <b>' . $w->no_wo . '</b> dengan rincian sebagai berikut:<br> 
                <table>
                   <tr>
                        <td>Date</td>
                        <td>:</td>
                        <td><b>' . $w->date . '</b></td>
                    </tr>
                    <tr>
                        <td>Name</td>
                        <td>:</td>
                        <td><b>' . $w->name . '</b></td>
                    </tr>
                    <tr>
                        <td>Project</td>
                        <td>:</td>
                        <td><b>' . $w->kode_project . '</b></td>
                    </tr>
                    <tr>
                        <td>Issue</td>
                        <td>:</td>
                        <td><b>' . $w->issue . '</b></td>
                    </tr>
                </table>
                <table width="100%" border="1" cellspacing="5" cellpadding="5">
                   <tr>
                        <th bgcolor="#CCCCCC">No</th>
                        <th bgcolor="#CCCCCC">Technician</th>
                        <th bgcolor="#CCCCCC">Start</th>
                        <th bgcolor="#CCCCCC">Finish</th>
                        <th bgcolor="#CCCCCC">Job</th>
                        <th bgcolor="#CCCCCC">Activity</th>
                    </tr>
                    <tr>';
        $i = 1;
        foreach ($a as $row) :
            $body .= '
                        <td>' . $i++ . '</td>
                        <td>' . $row->nama . '</td>
                        <td>' . $row->start_date . ' ' . $row->start_time . '</td>
                        <td>' . $row->finish_date . ' ' . $row->finish_time . '</td>
                        <td>' . $row->job_code . ' - ' . $row->job_name . '</td>
                        <td>' . $row->detail . '</td>
                    </tr>';
        endforeach;
        $body .= '</table>
                <br>
                Terima kasih, Salam ARKA BISA!';

        //$list = array($w->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
        // $list = array($w->cp, $w->email);
        //$this->email->initialize($config);
        $this->email->from('notification@it.arka.co.id', 'Noreply Notification IT');
        //$this->email->to($row->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
        // $this->email->to($list);
        $this->email->to('eko.huri@arka.co.id, hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id, muhammad.fadhlan@arka.co.id, nabila.ayu@arka.co.id');
        $this->email->subject('Activity Logs Arkananta IT Work Order');
        $this->email->message($body);

        if ($this->email->send()) {
            redirect('wo/detail/' . $id_wo);
        } else {
            echo $this->email->print_debugger();
        };
    }

    function help($id_wo, $id)
    {
        $data = array(
            'help' => 1
        );
        $where = array('id_act' => $id);
        $this->db->update('activity', $data, $where);

        // email config
        // $this->email_config();
        // $wo = "select * from wo 
        //         join jabatan on wo.id_jabatan = jabatan.id_jabatan
        //         join project on wo.id_project = project.id_project
        //         join departemen on jabatan.id_dept = departemen.id_dept
        //         join karyawan on wo.acknowledge = karyawan.id_karyawan
        //         join kategori on wo.id_kategori = kategori.id_kategori
        //         join subkategori on wo.id_subkat = subkategori.id_subkat
        //         where wo.id_wo = " . $id_wo;
        // $w = $this->db->query($wo)->row();

        // $act = "select * from activity 
        //         join job on activity.id_job = job.id_job
        //         join wo on activity.id_wo = wo.id_wo
        //         join karyawan on activity.id_karyawan = karyawan.id_karyawan
        //         where wo.id_wo = " . $id_wo;
        // $a = $this->db->query($act)->result();

        // $this->email->clear();

        // $body = 'Dear All IT,
        //         <br /><br />Ini adalah pemberitahuan dari Arkananta IT Work Order.<br> Silahkan akses ke http://192.168.32.37/it-wo. </p>
        //         <br>Di bawah ini adalah catatan aktifitas dari IT WO nomor <b>' . $w->no_wo . '</b> dengan rincian sebagai berikut:<br> 
        //         <table>
        //            <tr>
        //                 <td>Date</td>
        //                 <td>:</td>
        //                 <td><b>' . $w->date . '</b></td>
        //             </tr>
        //             <tr>
        //                 <td>Name</td>
        //                 <td>:</td>
        //                 <td><b>' . $w->name . '</b></td>
        //             </tr>
        //             <tr>
        //                 <td>Project</td>
        //                 <td>:</td>
        //                 <td><b>' . $w->kode_project . '</b></td>
        //             </tr>
        //             <tr>
        //                 <td>Issue</td>
        //                 <td>:</td>
        //                 <td><b>' . $w->issue . '</b></td>
        //             </tr>
        //         </table>
        //         <table width="100%" border="1" cellspacing="5" cellpadding="5">
        //            <tr>
        //                 <th bgcolor="#CCCCCC">No</th>
        //                 <th bgcolor="#CCCCCC">Technician</th>
        //                 <th bgcolor="#CCCCCC">Start</th>
        //                 <th bgcolor="#CCCCCC">Finish</th>
        //                 <th bgcolor="#CCCCCC">Job</th>
        //                 <th bgcolor="#CCCCCC">Activity</th>
        //             </tr>
        //             <tr>';
        // $i = 1;
        // foreach ($a as $row) :
        //     $body .= '
        //                 <td>' . $i++ . '</td>
        //                 <td>' . $row->nama . '</td>
        //                 <td>' . $row->start_date . ' ' . $row->start_time . '</td>
        //                 <td>' . $row->finish_date . ' ' . $row->finish_time . '</td>
        //                 <td>' . $row->job_code . ' - ' . $row->job_name . '</td>
        //                 <td>' . $row->detail . '</td>
        //             </tr>';
        // endforeach;
        // $body .= '</table>
        //         <br>
        //         Terima kasih, Salam ARKA BISA!';

        // //$list = array($w->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
        // // $list = array($w->cp, $w->email);
        // //$this->email->initialize($config);
        // $this->email->from('notification@it.arka.co.id', 'Noreply Notification IT');
        // //$this->email->to($row->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
        // // $this->email->to($list);
        // $this->email->to('eko.huri@arka.co.id, hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id, muhammad.fadhlan@arka.co.id');
        // $this->email->subject('Activity Logs Arkananta IT Work Order');
        // $this->email->message($body);

        // $this->email->send();

        redirect('wo/detail/' . $id_wo);
    }

    function helped($id_wo, $id)
    {
        $data = array(
            'help' => 0
        );
        $where = array('id_act' => $id);
        $this->db->update('activity', $data, $where);

        // email config
        // $this->email_config();
        // $wo = "select * from wo 
        //         join jabatan on wo.id_jabatan = jabatan.id_jabatan
        //         join project on wo.id_project = project.id_project
        //         join departemen on jabatan.id_dept = departemen.id_dept
        //         join karyawan on wo.acknowledge = karyawan.id_karyawan
        //         join kategori on wo.id_kategori = kategori.id_kategori
        //         join subkategori on wo.id_subkat = subkategori.id_subkat
        //         where wo.id_wo = " . $id_wo;
        // $w = $this->db->query($wo)->row();

        // $act = "select * from activity 
        //         join job on activity.id_job = job.id_job
        //         join wo on activity.id_wo = wo.id_wo
        //         join karyawan on activity.id_karyawan = karyawan.id_karyawan
        //         where wo.id_wo = " . $id_wo;
        // $a = $this->db->query($act)->result();

        // $this->email->clear();

        // $body = 'Dear All IT,
        //         <br /><br />Ini adalah pemberitahuan dari Arkananta IT Work Order.<br> Silahkan akses ke http://192.168.32.37/it-wo. </p>
        //         <br>Di bawah ini adalah catatan aktifitas dari IT WO nomor <b>' . $w->no_wo . '</b> dengan rincian sebagai berikut:<br> 
        //         <table>
        //            <tr>
        //                 <td>Date</td>
        //                 <td>:</td>
        //                 <td><b>' . $w->date . '</b></td>
        //             </tr>
        //             <tr>
        //                 <td>Name</td>
        //                 <td>:</td>
        //                 <td><b>' . $w->name . '</b></td>
        //             </tr>
        //             <tr>
        //                 <td>Project</td>
        //                 <td>:</td>
        //                 <td><b>' . $w->kode_project . '</b></td>
        //             </tr>
        //             <tr>
        //                 <td>Issue</td>
        //                 <td>:</td>
        //                 <td><b>' . $w->issue . '</b></td>
        //             </tr>
        //         </table>
        //         <table width="100%" border="1" cellspacing="5" cellpadding="5">
        //            <tr>
        //                 <th bgcolor="#CCCCCC">No</th>
        //                 <th bgcolor="#CCCCCC">Technician</th>
        //                 <th bgcolor="#CCCCCC">Start</th>
        //                 <th bgcolor="#CCCCCC">Finish</th>
        //                 <th bgcolor="#CCCCCC">Job</th>
        //                 <th bgcolor="#CCCCCC">Activity</th>
        //             </tr>
        //             <tr>';
        // $i = 1;
        // foreach ($a as $row) :
        //     $body .= '
        //                 <td>' . $i++ . '</td>
        //                 <td>' . $row->nama . '</td>
        //                 <td>' . $row->start_date . ' ' . $row->start_time . '</td>
        //                 <td>' . $row->finish_date . ' ' . $row->finish_time . '</td>
        //                 <td>' . $row->job_code . ' - ' . $row->job_name . '</td>
        //                 <td>' . $row->detail . '</td>
        //             </tr>';
        // endforeach;
        // $body .= '</table>
        //         <br>
        //         Terima kasih, Salam ARKA BISA!';

        // //$list = array($w->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
        // // $list = array($w->cp, $w->email);
        // //$this->email->initialize($config);
        // $this->email->from('notification@it.arka.co.id', 'Noreply Notification IT');
        // //$this->email->to($row->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
        // // $this->email->to($list);
        // $this->email->to('eko.huri@arka.co.id, hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id, muhammad.fadhlan@arka.co.id');
        // $this->email->subject('Activity Logs Arkananta IT Work Order');
        // $this->email->message($body);

        // $this->email->send();

        redirect('wo/detail/' . $id_wo);
    }

    function delete($id_wo, $id)
    {
        $this->db->delete('activity', array('id_act' => $id));
        redirect('wo/detail/' . $id_wo);
    }
}
