<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Room_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all_rooms() {
        return $this->db->get('rooms')->result();
    }

    public function get_room_by_id($id) {
        return $this->db->get_where('rooms', array('id' => $id))->row();
    }

    public function add_room($data) {
        return $this->db->insert('rooms', $data);
    }

    public function update_room($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('rooms', $data);
    }

    public function delete_room($id) {
        return $this->db->delete('rooms', array('id' => $id));
    }

    public function get_available_rooms() {
        $this->db->where('status', 'available');
        return $this->db->get('rooms')->result();
    }

    public function get_rooms_by_type($room_type) {
        $this->db->where('room_type', $room_type);
        return $this->db->get('rooms')->result();
    }
}
