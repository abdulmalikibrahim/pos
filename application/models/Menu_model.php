<?php
class Menu_model extends CI_Model {
    public function get_categories() {
        return $this->db->get('categories')->result_array();
    }

    public function insert_category($data) {
        // Data yang dikirim: ['name' => 'Food']
        return $this->db->insert('categories', $data);
    }

    public function get_menus() {
        // Ambil menus.* dan nama kategori dari tabel categories
        $this->db->select('menus.*, categories.name as category_name');
        $this->db->from('menus');
        $this->db->join('categories', 'categories.id = menus.id_category');
        return $this->db->get()->result_array();
    }

    public function insert_menu($data) {
        return $this->db->insert('menus', $data);
    }
}
