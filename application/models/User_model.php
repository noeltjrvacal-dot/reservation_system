<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function register($data) {
        return $this->db->insert('users', $data);
    }

    public function login($email, $password) {
        $this->db->where('email', $email);
        $this->db->where('password', $password);
        $user = $this->db->get('users')->row();
        return $user ? $user : false;
    }

    public function get_user_by_id($id) {
        return $this->db->get_where('users', array('id' => $id))->row();
    }

    public function get_user_by_email($email) {
        return $this->db->get_where('users', array('email' => $email))->row();
    }

    public function get_users_with_booking_counts() {
        if (!$this->db->table_exists('bookings')) return array();
        $this->db->select('users.id, users.full_name, users.email, users.phone, users.created_at,
            COUNT(bookings.id) as total_bookings,
            SUM(CASE WHEN bookings.status = "pending" THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN bookings.status = "confirmed" THEN 1 ELSE 0 END) as confirmed_count,
            SUM(CASE WHEN bookings.status = "checked_out" THEN 1 ELSE 0 END) as checked_out_count,
            MAX(bookings.created_at) as last_booking_date');
        $this->db->from('users');
        $this->db->join('bookings', 'bookings.user_id = users.id');
        $this->db->where('users.role', 'user');
        $this->db->group_by('users.id');
        $this->db->order_by('last_booking_date', 'DESC');
        return $this->db->get()->result();
    }
}
