<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['User_model', 'Conversation_model', 'Message_model']);
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);

        // Auth guard
        if (!$this->session->userdata('user_id')) {
            $this->output->set_status_header(401)
                         ->set_content_type('application/json')
                         ->set_output(json_encode(['error' => 'Unauthorized']));
            exit;
        }

        // Heartbeat: keep status online
        $this->User_model->update_status($this->session->userdata('user_id'), 'online');
    }

    private function json($data, $status = 200) {
        $this->output->set_status_header($status)
                     ->set_content_type('application/json')
                     ->set_output(json_encode($data));
    }

    // ─── GET /api/messages/{conv_id}?last_id=N ───────────────────────────────
    public function messages($conv_id) {
        $user_id = $this->session->userdata('user_id');

        if (!$this->Conversation_model->is_member($conv_id, $user_id)) {
            return $this->json(['error' => 'Forbidden'], 403);
        }

        $last_id = (int) $this->input->get('last_id');

        if ($last_id > 0) {
            $msgs = $this->Message_model->get_new_messages($conv_id, $last_id);
        } else {
            $msgs = $this->Message_model->get_messages($conv_id, 60);
        }

        // Mark read
        $this->Message_model->mark_read($conv_id, $user_id);

        $this->json(['messages' => $msgs, 'ts' => time()]);
    }

    // ─── POST /api/send ───────────────────────────────────────────────────────
    public function send() {
        if ($this->input->method() !== 'post') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        $user_id  = $this->session->userdata('user_id');
        $conv_id  = (int) $this->input->post('conversation_id');
        $message  = trim($this->security->xss_clean($this->input->post('message')));

        if (!$this->Conversation_model->is_member($conv_id, $user_id)) {
            return $this->json(['error' => 'Forbidden'], 403);
        }
        if (empty($message)) {
            return $this->json(['error' => 'Empty message'], 422);
        }

        $msg_id = $this->Message_model->send([
            'conversation_id' => $conv_id,
            'sender_id'       => $user_id,
            'message'         => $message,
            'msg_type'        => 'text',
        ]);

        $user = $this->User_model->get_user($user_id);

        $this->json([
            'success' => true,
            'message' => [
                'id'              => $msg_id,
                'conversation_id' => $conv_id,
                'sender_id'       => $user_id,
                'message'         => $message,
                'msg_type'        => 'text',
                'file_path'       => null,
                'is_read'         => 0,
                'created_at'      => date('Y-m-d H:i:s'),
                'username'        => $user->username,
                'avatar'          => $user->avatar,
            ]
        ]);
    }

    // ─── POST /api/upload ─────────────────────────────────────────────────────
    public function upload() {
        if ($this->input->method() !== 'post') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        $user_id = $this->session->userdata('user_id');
        $conv_id = (int) $this->input->post('conversation_id');

        if (!$this->Conversation_model->is_member($conv_id, $user_id)) {
            return $this->json(['error' => 'Forbidden'], 403);
        }

        if (empty($_FILES['file']['name'])) {
            return $this->json(['error' => 'No file uploaded'], 422);
        }

        $ext       = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        $img_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $msg_type  = in_array($ext, $img_types) ? 'image' : 'file';

        $this->load->library('upload', [
            'upload_path'   => FCPATH . 'assets/uploads/files/',
            'allowed_types' => 'jpg|jpeg|png|gif|webp|pdf|doc|docx|txt|zip|xlsx',
            'max_size'      => 10240,
            'encrypt_name'  => true,
        ]);

        if (!$this->upload->do_upload('file')) {
            return $this->json(['error' => $this->upload->display_errors('', '')], 422);
        }

        $file_name = $this->upload->data('file_name');
        $user      = $this->User_model->get_user($user_id);

        $msg_id = $this->Message_model->send([
            'conversation_id' => $conv_id,
            'sender_id'       => $user_id,
            'message'         => $this->upload->data('orig_name'),
            'msg_type'        => $msg_type,
            'file_path'       => $file_name,
        ]);

        $this->json([
            'success' => true,
            'message' => [
                'id'              => $msg_id,
                'conversation_id' => $conv_id,
                'sender_id'       => $user_id,
                'message'         => $this->upload->data('orig_name'),
                'msg_type'        => $msg_type,
                'file_path'       => $file_name,
                'is_read'         => 0,
                'created_at'      => date('Y-m-d H:i:s'),
                'username'        => $user->username,
                'avatar'          => $user->avatar,
            ]
        ]);
    }

    // ─── GET /api/conversations ───────────────────────────────────────────────
    public function conversations() {
        $user_id = $this->session->userdata('user_id');
        $convs   = $this->Conversation_model->get_user_conversations($user_id);
        $this->json(['conversations' => $convs]);
    }

    // ─── GET /api/search?q=… ─────────────────────────────────────────────────
    public function search() {
        $user_id = $this->session->userdata('user_id');
        $query   = $this->security->xss_clean($this->input->get('q'));
        if (strlen($query) < 1) {
            return $this->json(['users' => []]);
        }
        $users = $this->User_model->search_users($query, $user_id);
        $this->json(['users' => $users]);
    }

    // ─── POST /api/start_conversation ────────────────────────────────────────
    public function start_conversation() {
        if ($this->input->method() !== 'post') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }
        $user_id    = $this->session->userdata('user_id');
        $other_id   = (int) $this->input->post('user_id');

        if ($other_id === $user_id || $other_id < 1) {
            return $this->json(['error' => 'Invalid user'], 422);
        }

        $conv_id = $this->Conversation_model->get_or_create_private($user_id, $other_id);
        $this->json(['success' => true, 'conversation_id' => $conv_id]);
    }

    // ─── POST /api/create_group ───────────────────────────────────────────────
    public function create_group() {
        if ($this->input->method() !== 'post') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }
        $user_id    = $this->session->userdata('user_id');
        $name       = trim($this->security->xss_clean($this->input->post('name')));
        $member_ids = $this->input->post('members');

        if (empty($name)) {
            return $this->json(['error' => 'Group name required'], 422);
        }
        if (!is_array($member_ids) || count($member_ids) < 1) {
            return $this->json(['error' => 'Select at least one member'], 422);
        }

        $conv_id = $this->Conversation_model->create_group($name, $user_id, $member_ids);
        $this->json(['success' => true, 'conversation_id' => $conv_id]);
    }

    // ─── POST /api/status ─────────────────────────────────────────────────────
    public function status() {
        $user_id = $this->session->userdata('user_id');
        $status  = $this->input->post('status');
        $allowed = ['online', 'away', 'offline'];
        if (!in_array($status, $allowed)) {
            $status = 'online';
        }
        $this->User_model->update_status($user_id, $status);
        $this->json(['success' => true]);
    }

    // ─── GET /api/unread ──────────────────────────────────────────────────────
    public function unread() {
        $user_id = $this->session->userdata('user_id');
        $counts  = $this->Message_model->get_unread_counts($user_id);
        $this->json(['unread' => $counts]);
    }
}
