<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Posts extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Post_model');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'upload', 'session'));
    }

    public function index() {
        $data['posts'] = $this->Post_model->get_all();
        $data['title'] = 'All Posts';
        $this->load->view('posts/index', $data);
    }

    public function create() {
        $data['title'] = 'Create New Post';
        $this->load->view('posts/create', $data); 
    }

    public function store() {
        // 1. Validasi Input Teks
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('author', 'Author', 'required');
        $this->form_validation->set_rules('article', 'Article', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('posts/create');
        } else {
            // 2. CEK: Apakah user pilih file?
            if (!empty($_FILES['image']['name'])) {
                $upload = $this->_upload_image();
                
                if ($upload['status'] === FALSE) {
                    // JIKA GAGAL: Langsung STOP di sini.
                    $this->session->set_flashdata('error', $upload['error']);
                    redirect('posts/create');
                    return; // Memastikan kode di bawah tidak jalan
                }
                $image_name = 'posts/' . $upload['file_name'];
            } else {
                $image_name = null;
            }

            // 3. JIKA LOLOS UPLOAD: Baru simpan ke Database
            $data = array(
                'title'   => $this->input->post('title'),
                'author'  => $this->input->post('author'),
                'article' => $this->input->post('article'),
                'image'   => $image_name
            );

            $this->Post_model->insert($data);
            $this->session->set_flashdata('success', 'Post created successfully!');
            redirect('posts');
        }
    }

    public function edit($id) {
        $data['post'] = $this->Post_model->get_by_id($id);
        if (!$data['post']) show_404();
        
        $data['title'] = 'Edit Post';
        $this->load->view('posts/edit', $data);
    }

    public function update($id) {
        $data = [
            'title'   => $this->input->post('title'),
            'author'  => $this->input->post('author'),
            'article' => $this->input->post('article')
        ];

        if (!empty($_FILES['image']['name'])) {
            $upload = $this->_upload_image();
            if ($upload['status'] === TRUE) {
                $data['image'] = 'posts/' . $upload['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload['error']);
                redirect('posts/edit/' . $id);
                return;
            }
        }

        $this->Post_model->update($id, $data);
        $this->session->set_flashdata('success', 'Post updated successfully!');
        redirect('posts');
    }

    public function delete($id) {
        $this->Post_model->delete($id);
        $this->session->set_flashdata('success', 'Post deleted successfully!');
        redirect('posts');
    }

    private function _upload_image() {
        $config['upload_path']   = './uploads/posts/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 5120; // 5MB
        $config['file_name']     = time() . '_' . $_FILES['image']['name'];

        $this->upload->initialize($config);

        if ($this->upload->do_upload('image')) {
            return array('status' => TRUE, 'file_name' => $this->upload->data('file_name'));
        } else {
            return array('status' => FALSE, 'error' => $this->upload->display_errors('', ''));
        }
    }
}