<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Register a new user
    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    // Check if username exists
    public function username_exists($username) {
        return $this->db->where('username', $username)->count_all_results('users') > 0;
    }

    // Check if email exists
    public function email_exists($email) {
        return $this->db->where('email', $email)->count_all_results('users') > 0;
    }

    // Authenticate user login
    public function login($login, $password) {
        $user = $this->db->where('username', $login)
                         ->or_where('email', $login)
                         ->get('users')
                         ->row();
        if ($user && password_verify($password, $user->password)) {
            // Update status to online
            $this->db->where('id', $user->id)->update('users', [
                'status'    => 'online',
                'last_seen' => date('Y-m-d H:i:s')
            ]);
            return $user;
        }
        return false;
    }

    // Get user by ID
    public function get_user($id) {
        return $this->db->where('id', $id)->get('users')->row();
    }

    // Update user status and last_seen
    public function update_status($id, $status) {
        $this->db->where('id', $id)->update('users', [
            'status'    => $status,
            'last_seen' => date('Y-m-d H:i:s')
        ]);
    }

    // Search users by username or email (exclude self)
    public function search_users($query, $exclude_id) {
        return $this->db->select('id, username, email, avatar, status, last_seen')
                        ->like('username', $query)
                        ->or_like('email', $query)
                        ->where('id !=', $exclude_id)
                        ->limit(10)
                        ->get('users')
                        ->result();
    }

    // Get all users except self
    public function get_all_users($exclude_id) {
        return $this->db->select('id, username, avatar, status')
                        ->where('id !=', $exclude_id)
                        ->get('users')
                        ->result();
    }

    // Update user profile
    public function update_profile($id, $data) {
        $this->db->where('id', $id)->update('users', $data);
    }

    // Get online users count
    public function get_online_count() {
        return $this->db->where('status', 'online')->count_all_results('users');
    }

    // Get multiple users by IDs (for group member lookup)
    public function get_users_by_ids($ids) {
        return $this->db->select('id, username, avatar, status')
                        ->where_in('id', $ids)
                        ->get('users')
                        ->result();
    }
}
