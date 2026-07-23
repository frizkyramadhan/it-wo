<?php

class Job extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        check_not_login();
        $this->load->model('job_m');
        $this->load->model('login_m');
        $this->load->model('category_m');
    }

    function index()
    {
        $data['title'] = "Job Activity Data";
        $data['subtitle'] = "Job Activity Data";
        $data['job'] = $this->job_m->selectAll();
        $this->load->view('header', $data);
        $this->load->view('nav');
        $this->load->view('job/job', $data);
    }

    function add()
    {
        $data['title'] = "Job Activity Data";
        $data['subtitle'] = "Add Job Activity Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        if ($_POST == NULL) {
            $this->load->view('job/add_job');
        } else {
            $this->job_m->insert($_POST);
            redirect('job');
        }
    }

    function delete($id)
    {
        $this->job_m->delete($id);
        redirect('job');
    }

    function edit($id)
    {
        $data['title'] = "Job Activity Data";
        $data['subtitle'] = "Edit Job Activity Data";
        $this->load->view('header', $data);
        $this->load->view('nav');

        if ($_POST == NULL) {
            $data['job'] = $this->job_m->select($id);
            $this->load->view('job/edit_job', $data);
        } else {
            $this->job_m->update($id);
            redirect('job');
        }
    }

    function detail($id)
    {
        $data['title'] = "Job Activity Data";
        $data['subtitle'] = "Detail Job Activity Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        if ($_POST == NULL) {
            $data['job'] = $this->job_m->select($id);
            $data['subcategories'] = $this->category_m->getSubCat();
            $data['kpis'] = $this->category_m->getKpibyJob($id);
            $this->load->view('job/detail_job', $data);
        } else {
            foreach ($_POST['id_subkat'] as $row => $value) {
                $data = array(
                    'id_job' => $id,
                    'id_subkat' => $_POST['id_subkat'][$row],
                    'score' => $_POST['score'][$row],
                );
                // insert id_job, id_subkat, score ke tabel job_subkategori
                $this->db->insert('job_subkategori', $data);
            }
            redirect('job/detail/' . $id);
        }
    }

    function edit_score($id_job, $id)
    {
        $data = array(
            'score' => $_POST['score'],
        );
        $this->db->update('job_subkategori', $data, array('id_jobsub' => $id));
        redirect('job/detail/' . $id_job);
    }

    function delete_score($id_job, $id)
    {
        $this->category_m->delete_score($id);
        redirect('job/detail/' . $id_job);
    }
}
