<?php

//use const Dom\VALIDATION_ERR;
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->library('form_validation','pagination');

	}

	public function index()
	{
		$this->load->view('signup');

	}

	public function signup_action()
	{

		//echo "this is signup action";
		//print_r($_POST);
		//die("cant execute");
		// $this->load->model('Auth');
		// $post = $this->input->post();

		// $this->Auth->signup_insert($post);
		// redirect('Auth/login');

		$name = trim($this->input->post('name'));
		$email = trim($this->input->post('email'));
		$password = password_hash($this->input->post('password'),PASSWORD_DEFAULT);

		$data = [
			'name' => $name,
			'email' => $email,
			'password' => $password
		];


		if ($this->User_model->signup_insert($data)) {
			redirect('Auth/login');
		} else {
			echo "Error";
		}
	}

	public function login()
	{
		$this->load->view('login');
	}

	public function login_action()
	{
		//echo "hiiii"; die();
		//print_r($_POST);
		$email = $this->input->post('email');
		$password = $this->input->post('password');

		//$this->load->model('User_model');

		$user = $this->User_model->getUserByEmail($email);
	//	echo "<pre>";
//print_r($user);
//exit;
		//print_r($user); die();
		if ($user && password_verify($password, $user->password)) {
            $this->session->set_userdata([
            'user_id' => $user->id,
            'name' => $user->name,
            'logged_in' => TRUE
        ]);
			//echo "login successfull";
			redirect('Auth/dashboard');
		} else {
			echo "invalid email and password";
		}
	}


	public function dashboard()
	{

		if (!$this->session->userdata('logged_in')) {
			redirect('Auth/login');
		} else {


			$this->load->library('pagination');
         //paginarion start 
			$config['base_url'] = base_url('Auth/dashboard');
			$config['total_rows'] = $this->db->count_all('dashboard');
			$config['per_page'] = 5;


//bootstrap ui start here

$config['full_tag_open'] = '<ul class="pagination">';
$config['full_tag_close'] = '</ul>';

$config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
$config['num_tag_close'] = '</span></li>';

$config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
$config['cur_tag_close'] = '</span></li>';

$config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
$config['next_tag_close'] = '</span></li>';

$config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
$config['prev_tag_close'] = '</span></li>';


//bootstrap end
			$this->pagination->initialize($config);

			$start = $this->uri->segment(3);

			$this->db->limit($config['per_page'], $start);

			$data['student'] = $this->db->get('dashboard')->result_array();

			$data['links'] = $this->pagination->create_links();
			

			$this->load->view('dashboard', $data);

		}
	}


	//Logout:-
	public function logout()
	{

		$this->session->sess_destroy();
		redirect('Auth/login');




	}


	public function add_user(
	) {
		//echo "function called";
		//print_r($_POST);
		//die('cant call');

		$this->form_validation->set_rules('name', 'Name', 'required|min_length[3]');
		$this->form_validation->set_rules('city', 'City', 'required');

		if ($this->form_validation->run() == FALSE) {
			//$this->load->view('dashboard', $data);
			echo validation_errors();
			die();

		} else {
			//echo "<pre>"; print_r($_POST); die("sfjls");
			$name = $this->input->post('name', 'TRUE');
			$city = $this->input->post('city', 'TRUE');
			$phone = $this->input->post('phone', 'TRUE');
			//$this->load->view('dashboard');

			$data = array(
				'name' => $name,
				'city' => $city,
				'phone' => $phone
			);

			//	$this->session->user_data($data);
			//print_r($data);



			if ($this->User_model->add_new_user($data)) {
				echo "form submitted successfully";
				redirect('Auth/dashboard');

			} else {
				print_r($this->db->error());
				die('can not execute query');
			}

		}
	}




	public function delete($id = NULL)
	{

		if ($id == NULL) {
			redirect('Auth/dashboard');
			//echo "not deleted";
		} else {
			$this->load->model("User_model");
			$this->User_model->delete_user($id);
			redirect('Auth/dashboard');
			echo "deleted successfully";
			//$this->load->view('Addstudent');
		}
	}



	public function update($id)
	{
		$update_data = array(
			'name' => $this->input->post('name'),
			'city' => $this->input->post('city'),
			'phone' => $this->input->post('phone'),


		);

		if ($this->User_model->update_student_record($id, $update_data)) {
			$this->session->set_flashdata('success', 'Data updated successfully!');
			redirect('Auth/dashboard');
		} else {
			die("can not updated");
		}


	}

	public function edit($id)
	{
		// die("Controller tak ID pahunch gayi hai: " . $id);

		$data['student'] = $this->User_model->get_student_by_id($id);

		$this->load->view('update_view', $data);
	}



}
