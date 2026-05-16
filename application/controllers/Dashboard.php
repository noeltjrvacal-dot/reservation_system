<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        if ($this->session->userdata('role') == 'user') {
            redirect('user/dashboard');
        }
    }

    public function index() {
        $this->load->model('Room_model');
        $this->load->model('Booking_model');
        $data['user']            = $this->session->userdata();
        $data['rooms']           = $this->Room_model->get_all_rooms();
        $data['pending_count']   = $this->Booking_model->get_pending_count();
        $data['confirmed_count'] = $this->Booking_model->get_confirmed_count();
        $data['total_bookings']  = $this->Booking_model->get_total_bookings_count();
        $data['total_bookers']   = $this->Booking_model->get_unique_bookers_count();
        $data['checked_out']     = $this->Booking_model->get_checked_out_count();
        $this->load->view('dashboard/index', $data);
    }

    public function add_room() {
        $this->load->model('Room_model');
        if ($this->input->post()) {
            $image_url = '';

            if (!empty($_FILES['image_file']['name'])) {
                $upload_path = FCPATH . 'uploads/rooms/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0755, TRUE);
                }
                $this->load->library('upload', array(
                    'upload_path'   => $upload_path,
                    'allowed_types' => 'jpg|jpeg|png|gif|webp',
                    'max_size'      => 5120,
                    'encrypt_name'  => TRUE,
                ));
                if ($this->upload->do_upload('image_file')) {
                    $image_url = base_url('uploads/rooms/' . $this->upload->data('file_name'));
                } else {
                    $this->session->set_flashdata('error', 'Upload failed: ' . $this->upload->display_errors('', ''));
                    $data['user'] = $this->session->userdata();
                    $this->load->view('dashboard/add_room', $data);
                    return;
                }
            } else {
                $this->session->set_flashdata('error', 'Please select an image to upload.');
                $data['user'] = $this->session->userdata();
                $this->load->view('dashboard/add_room', $data);
                return;
            }

            $room_data = array(
                'room_number' => $this->input->post('room_number'),
                'room_type'   => $this->input->post('room_type'),
                'price'       => $this->input->post('price'),
                'capacity'    => $this->input->post('capacity'),
                'features'    => $this->input->post('features'),
                'image_url'   => $image_url,
                'status'      => 'available'
            );
            if ($this->Room_model->add_room($room_data)) {
                $this->session->set_flashdata('success', 'Room added successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to add room.');
            }
            redirect('dashboard');
        }
        $data['user'] = $this->session->userdata();
        $this->load->view('dashboard/add_room', $data);
    }

    public function edit_room($id) {
        $this->load->model('Room_model');
        if ($this->input->post()) {
            $image_url = $this->input->post('image_url');

            if (!empty($_FILES['image_file']['name'])) {
                $upload_path = FCPATH . 'uploads/rooms/';
                if (!is_dir($upload_path)) mkdir($upload_path, 0755, TRUE);
                $config = array(
                    'upload_path'   => $upload_path,
                    'allowed_types' => 'jpg|jpeg|png|gif|webp',
                    'max_size'      => 5120,
                    'encrypt_name'  => TRUE,
                );
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('image_file')) {
                    $image_url = base_url('uploads/rooms/' . $this->upload->data('file_name'));
                } else {
                    $this->session->set_flashdata('error', 'Image upload failed: ' . $this->upload->display_errors('', ''));
                    redirect('dashboard/edit_room/' . $id);
                }
            }

            $room_data = array(
                'room_number' => $this->input->post('room_number'),
                'room_type'   => $this->input->post('room_type'),
                'price'       => $this->input->post('price'),
                'capacity'    => $this->input->post('capacity'),
                'features'    => $this->input->post('features'),
                'image_url'   => $image_url
            );
            if ($this->Room_model->update_room($id, $room_data)) {
                $this->session->set_flashdata('success', 'Room updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update room.');
            }
            redirect('dashboard');
        }
        $data['user'] = $this->session->userdata();
        $data['room'] = $this->Room_model->get_room_by_id($id);
        $this->load->view('dashboard/edit_room', $data);
    }

    public function delete_room($id) {
        $this->load->model('Room_model');
        if ($this->Room_model->delete_room($id)) {
            $this->session->set_flashdata('success', 'Room deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete room.');
        }
        redirect('dashboard');
    }

    public function room_types() {
        $data['user'] = $this->session->userdata();
        $this->load->view('dashboard/room_types', $data);
    }

    public function checkin() {
        $this->load->model('Booking_model');
        $data['user']          = $this->session->userdata();
        $data['bookings']      = $this->db->table_exists('bookings') ? $this->Booking_model->get_all_bookings() : array();
        $data['pending_count'] = $this->Booking_model->get_pending_count();
        $this->load->view('dashboard/bookings_view', $data);
    }

    public function confirm_booking($id) {
        $this->load->model('Booking_model');
        $this->Booking_model->update_status($id, 'confirmed');
        $this->session->set_flashdata('success', 'Booking confirmed!');
        redirect('dashboard/checkin');
    }

    public function reject_booking($id) {
        $this->load->model('Booking_model');
        $this->Booking_model->update_status($id, 'rejected');
        $this->session->set_flashdata('success', 'Booking rejected.');
        redirect('dashboard/checkin');
    }

    public function checkout_booking($id) {
        $this->load->model('Booking_model');
        $this->Booking_model->update_status($id, 'checked_out');
        $this->session->set_flashdata('success', 'Guest checked out!');
        redirect('dashboard/checkin');
    }

    public function confirm_payment($id) {
        $this->load->model('Booking_model');
        $this->Booking_model->update_payment($id, array('payment_status' => 'paid'));
        $this->session->set_flashdata('success', 'Payment confirmed!');
        redirect('dashboard/checkin');
    }

    public function guests() {
        $this->load->model('User_model');
        $this->load->model('Booking_model');
        $data['user']          = $this->session->userdata();
        $data['guests']        = $this->db->table_exists('bookings')
            ? $this->User_model->get_users_with_booking_counts()
            : array();
        $data['pending_count'] = $this->Booking_model->get_pending_count();
        $this->load->view('dashboard/guests', $data);
    }

    public function filter_rooms($room_type) {
        $this->load->model('Room_model');
        $room_type_clean   = str_replace('-', ' ', urldecode($room_type));
        $data['user']      = $this->session->userdata();
        $data['room_type'] = $room_type_clean;
        $data['rooms']     = $this->Room_model->get_rooms_by_type($room_type_clean);
        $this->load->view('dashboard/filtered_rooms', $data);
    }
}
