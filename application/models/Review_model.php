<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review_model extends CI_Model {

    public function add_review($data) {
        return $this->db->insert('reviews', $data);
    }

    public function get_room_reviews($room_id) {
        $this->db->select('reviews.*, users.full_name');
        $this->db->from('reviews');
        $this->db->join('users', 'users.id = reviews.user_id');
        $this->db->where('reviews.room_id', $room_id);
        $this->db->order_by('reviews.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_room_avg_rating($room_id) {
        $this->db->select_avg('rating', 'avg_rating');
        $this->db->select('COUNT(id) as total_reviews', FALSE);
        $this->db->where('room_id', $room_id);
        return $this->db->get('reviews')->row();
    }

    public function has_reviewed($booking_id) {
        return $this->db->get_where('reviews', array('booking_id' => $booking_id))->row();
    }

    public function get_all_reviews_with_ratings() {
        $this->db->select('room_id, AVG(rating) as avg_rating, COUNT(id) as total_reviews');
        $this->db->from('reviews');
        $this->db->group_by('room_id');
        return $this->db->get()->result();
    }
}
