<?php
class Post_model extends CI_Model {
    public function get_all() {
        // Pastikan nama tabelnya benar, 'produk' atau 'posts'? 
        // Sesuaikan dengan database kamu
        return $this->db->get('produk')->result(); 
    }

    public function insert($data) {
        return $this->db->insert('produk', $data);
    }
    
    // Tambahkan fungsi update & delete agar fitur Edit/Hapus jalan
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('produk', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('produk');
    }
}