<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Post_model extends CI_Model {

    // Nama tabel yang digunakan di database
    private $table = 'posts';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        // Helper URL wajib diload agar fungsi base_url() bisa jalan
        $this->load->helper('url');
    }

    /**
     * Mengambil semua data posts
     */
    public function get_all()
    {
        $query = $this->db->get($this->table);
        $posts = $query->result();
        
        // Memperbaiki URL gambar untuk setiap baris data
        foreach ($posts as $post) {
            if (!empty($post->image)) {
                // Menggunakan base_url agar gambar muncul secara dinamis
                $post->image_url = base_url('uploads/' . $post->image);
            } else {
                $post->image_url = null;
            }
        }
        
        return $posts;
    }

    /**
     * Mengambil satu data post berdasarkan ID
     */
    public function get_by_id($id)
    {
        $query = $this->db->get_where($this->table, array('id' => $id));
        $post = $query->row();
        
        if ($post && !empty($post->image)) {
            // Menggunakan base_url agar gambar muncul secara dinamis
            $post->image_url = base_url('uploads/' . $post->image);
        } else if ($post) {
            $post->image_url = null;
        }
        
        return $post;
    }

    /**
     * Menambah data baru
     */
    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Memperbarui data lama
     */
    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Menghapus data
     */
    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Mengecek apakah ID post ada di database
     */
    public function exists($id)
    {
        $query = $this->db->get_where($this->table, array('id' => $id));
        return $query->num_rows() > 0;
    }
}