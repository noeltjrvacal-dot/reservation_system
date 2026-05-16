<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking_model extends CI_Model {

    public function create_booking($data) {
        return $this->db->insert('bookings', $data);
    }

    public function get_all_bookings() {
        $this->db->select('bookings.*, users.full_name, users.email, users.phone, rooms.room_number, rooms.room_type, rooms.image_url');
        $this->db->from('bookings');
        $this->db->join('users', 'users.id = bookings.user_id');
        $this->db->join('rooms', 'rooms.id = bookings.room_id');
        $this->db->order_by('bookings.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_user_bookings($user_id) {
        $this->db->select('bookings.*, rooms.room_number, rooms.room_type, rooms.image_url, rooms.price');
        $this->db->from('bookings');
        $this->db->join('rooms', 'rooms.id = bookings.room_id');
        $this->db->where('bookings.user_id', $user_id);
        $this->db->order_by('bookings.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_booking_with_payment($id, $user_id) {
        $this->db->select('bookings.*, rooms.room_number, rooms.room_type, rooms.price');
        $this->db->from('bookings');
        $this->db->join('rooms', 'rooms.id = bookings.room_id');
        $this->db->where('bookings.id', $id);
        $this->db->where('bookings.user_id', $user_id);
        return $this->db->get()->row();
    }

    public function get_booking_by_id($id) {
        $this->db->select('bookings.*, users.full_name, users.email, rooms.room_number, rooms.room_type, rooms.price');
        $this->db->from('bookings');
        $this->db->join('users', 'users.id = bookings.user_id');
        $this->db->join('rooms', 'rooms.id = bookings.room_id');
        $this->db->where('bookings.id', $id);
        return $this->db->get()->row();
    }

    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('bookings', array('status' => $status));
    }

    public function update_payment($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('bookings', $data);
    }

    public function get_pending_count() {
        if (!$this->db->table_exists('bookings')) return 0;
        $this->db->where('status', 'pending');
        return $this->db->count_all_results('bookings');
    }

    public function get_total_bookings_count() {
        if (!$this->db->table_exists('bookings')) return 0;
        return $this->db->count_all_results('bookings');
    }

    public function get_confirmed_count() {
        if (!$this->db->table_exists('bookings')) return 0;
        $this->db->where('status', 'confirmed');
        return $this->db->count_all_results('bookings');
    }

    public function get_checked_out_count() {
        if (!$this->db->table_exists('bookings')) return 0;
        $this->db->where('status', 'checked_out');
        return $this->db->count_all_results('bookings');
    }

    public function get_unique_bookers_count() {
        if (!$this->db->table_exists('bookings')) return 0;
        $this->db->distinct();
        $this->db->select('user_id');
        return $this->db->count_all_results('bookings');
    }
}
