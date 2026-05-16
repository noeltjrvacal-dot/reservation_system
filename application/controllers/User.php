<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        if ($this->session->userdata('role') != 'user') {
            redirect('dashboard');
        }
    }

    public function dashboard() {
        $this->load->model('Room_model');
        $this->load->model('Booking_model');
        $this->load->model('Review_model');
        $data['user']        = $this->session->userdata();
        $data['rooms']       = $this->Room_model->get_available_rooms();
        $data['my_bookings'] = $this->db->table_exists('bookings')
            ? $this->Booking_model->get_user_bookings($this->session->userdata('user_id'))
            : array();
        $ratings_raw = $this->db->table_exists('reviews')
            ? $this->Review_model->get_all_reviews_with_ratings()
            : array();
        $data['ratings'] = array();
        foreach ($ratings_raw as $r) {
            $data['ratings'][$r->room_id] = $r;
        }
        $data['reviewed_bookings'] = array();
        if ($this->db->table_exists('reviews')) {
            $reviewed = $this->db->select('booking_id')->get_where('reviews',
                array('user_id' => $this->session->userdata('user_id')))->result();
            foreach ($reviewed as $rv) {
                $data['reviewed_bookings'][] = $rv->booking_id;
            }
        }
        $this->load->view('user/dashboard', $data);
    }

    public function book_room($room_id) {
        $this->load->model('Room_model');
        $data['user'] = $this->session->userdata();
        $data['room'] = $this->Room_model->get_room_by_id($room_id);
        $this->load->view('user/book_room', $data);
    }

    public function submit_booking() {
        $this->load->model('Booking_model');
        $this->load->model('Room_model');
        $room_id   = $this->input->post('room_id');
        $check_in  = $this->input->post('check_in_date');
        $check_out = $this->input->post('check_out_date');
        $room      = $this->Room_model->get_room_by_id($room_id);
        $nights    = (strtotime($check_out) - strtotime($check_in)) / 86400;
        $total     = $nights * $room->price;

        $data = array(
            'user_id'        => $this->session->userdata('user_id'),
            'room_id'        => $room_id,
            'check_in_date'  => $check_in,
            'check_out_date' => $check_out,
            'total_price'    => $total,
            'notes'          => $this->input->post('notes'),
            'payment_method' => $this->input->post('payment_method'),
            'payment_status' => 'unpaid',
            'status'         => 'pending'
        );

        if ($this->Booking_model->create_booking($data)) {
            $this->session->set_flashdata('success', 'Booking submitted! Please wait for admin confirmation.');
        } else {
            $this->session->set_flashdata('error', 'Booking failed. Please try again.');
        }
        redirect('user/dashboard');
    }

    public function pay_booking($booking_id) {
        $this->load->model('Booking_model');
        $user_id = $this->session->userdata('user_id');
        $booking = $this->Booking_model->get_booking_with_payment($booking_id, $user_id);

        if (!$booking || $booking->payment_status === 'paid') {
            $this->session->set_flashdata('error', 'Invalid booking or already paid.');
            redirect('user/dashboard');
        }

        $data['user']    = $this->session->userdata();
        $data['booking'] = $booking;
        $this->load->view('user/pay_booking', $data);
    }

    public function submit_payment() {
        $this->load->model('Booking_model');
        $user_id    = $this->session->userdata('user_id');
        $booking_id = $this->input->post('booking_id');
        $booking    = $this->Booking_model->get_booking_with_payment($booking_id, $user_id);

        if (!$booking || $booking->payment_status === 'paid') {
            $this->session->set_flashdata('error', 'Invalid booking or already paid.');
            redirect('user/dashboard');
        }

        $update = array(
            'payment_method'    => $this->input->post('payment_method'),
            'payment_status'    => 'paid',
            'payment_reference' => $this->input->post('reference_number'),
        );

        if ($this->Booking_model->update_payment($booking_id, $update)) {
            $this->session->set_flashdata('success', 'Payment submitted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Payment failed. Please try again.');
        }
        redirect('user/dashboard');
    }

    public function submit_review() {
        $this->load->model('Booking_model');
        $this->load->model('Review_model');

        $booking_id = $this->input->post('booking_id');
        $room_id    = $this->input->post('room_id');
        $rating     = (int) $this->input->post('rating');
        $comment    = trim($this->input->post('comment'));
        $user_id    = $this->session->userdata('user_id');

        $booking = $this->Booking_model->get_booking_with_payment($booking_id, $user_id);
        if (!$booking || $booking->status !== 'checked_out') {
            $this->session->set_flashdata('error', 'You can only review completed stays.');
            redirect('user/dashboard');
        }

        if ($this->Review_model->has_reviewed($booking_id)) {
            $this->session->set_flashdata('error', 'You have already reviewed this booking.');
            redirect('user/dashboard');
        }

        if (empty($comment) || $rating < 1 || $rating > 5) {
            $this->session->set_flashdata('error', 'Please provide a valid rating and comment.');
            redirect('user/dashboard');
        }

        $data = array(
            'user_id'    => $user_id,
            'room_id'    => $room_id,
            'booking_id' => $booking_id,
            'rating'     => $rating,
            'comment'    => $comment,
        );

        if ($this->Review_model->add_review($data)) {
            $this->session->set_flashdata('success', 'Thank you for your feedback!');
        } else {
            $this->session->set_flashdata('error', 'Failed to submit review. Please try again.');
        }
        redirect('user/dashboard');
    }
}
