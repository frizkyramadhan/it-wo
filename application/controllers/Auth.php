<?php

class Auth extends CI_Controller
{

  public function login()
  {
    check_already_login();
    $this->load->view('login');
  }

  public function process()
  {
    $post = $this->input->post(null, TRUE);
    if (isset($post['login'])) {
      $this->load->model('login_m');
      $query = $this->login_m->login($post);
      if ($query->num_rows() > 0) {
        $row = $query->row();
        $data = $this->login_m->dataPengguna($row->nik);
        $params = array(
          'nik' => $data->nik,
          'level' => $data->level
        );
        $this->session->set_userdata($params);
        redirect('welcome');
      } else {
        echo "<script>
					alert('Login gagal, username atau password salah ');
					window.location='" . site_url('auth/login') . "';
					</script>";
      }
    }
  }

  public function logout()
  {
    $params = array('nik', 'level');
    $this->session->unset_userdata($params);
    $this->session->unset_userdata('search');
    redirect('auth/login');
  }
}
