<?php
class Menu extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Menu_model');
    }

    public function index() {
        $data['categories'] = $this->Menu_model->get_categories();
        $data['menus'] = $this->Menu_model->get_menus();
        $this->load->view('menu_view', $data);
    }

    public function add_category() {
        $data = ['name' => $this->input->post('name')]; // Kolom cuma 'name'
        $this->Menu_model->insert_category($data);
        redirect('menu');
    }
	
	public function update_category($id) {
		$this->db->where('id', $id);
		$this->db->update('categories', ['name' => $this->input->post('name')]);
		redirect('menu');
	}

	public function delete_category($id) {
		// Cek dulu apakah kategori ini dipakai di menu
		$count = $this->db->get_where('menus', ['id_category' => $id])->num_rows();
		if ($count > 0) {
			$this->session->set_flashdata('error', 'Kategori gagal dihapus karena masih dipakai di menu!');
		} else {
			$this->db->delete('categories', ['id' => $id]);
		}
		redirect('menu');
	}

    public function add_menu() {
        $image = $this->input->post('image_link'); 

        $data = [
            'id_category' => $this->input->post('id_category'),
            'name'        => $this->input->post('name'),
            'stock'        => $this->input->post('stock'),
            'price'       => $this->input->post('price'),
            'link_image'  => $image
        ];
        $this->Menu_model->insert_menu($data);
        redirect('menu');
    }

	public function update_menu($id) {
		$image = $this->input->post('image_link');
		$data = [
			'id_category' => $this->input->post('id_category'),
			'name'        => $this->input->post('name'),
			'stock'        => $this->input->post('stock'),
			'price'       => $this->input->post('price'),
		];

		if(!empty($image)) {
			$data['link_image'] = $image;
		}

		$this->db->where('id', $id);
		$this->db->update('menus', $data);

		redirect('menu');
	}

    public function delete_menu($id) {
        $this->db->delete('menus', ['id' => $id]);
        redirect('menu');
    }
}
