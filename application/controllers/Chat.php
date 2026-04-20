<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chat extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['User_model', 'Conversation_model', 'Message_model']);
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);

        // Auth guard
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        // Keep status online
        $this->User_model->update_status($this->session->userdata('user_id'), 'online');
    }

    public function index($conv_id = null) {
        $user_id   = $this->session->userdata('user_id');
        $user      = $this->User_model->get_user($user_id);
        $conversations = $this->Conversation_model->get_user_conversations($user_id);

        $active_conv      = null;
        $messages         = [];
        $other_user       = null;
        $group_members    = [];

        if ($conv_id) {
            // Verify member
            if (!$this->Conversation_model->is_member($conv_id, $user_id)) {
                redirect('chat');
            }
            $active_conv = $this->Conversation_model->get_conversation($conv_id);

            if ($active_conv) {
                $messages = $this->Message_model->get_messages($conv_id, 60);
                $this->Message_model->mark_read($conv_id, $user_id);

                if ($active_conv->type === 'private') {
                    $other_user = $this->Conversation_model->get_other_user($conv_id, $user_id);
                } else {
                    $group_members = $this->Conversation_model->get_members($conv_id);
                }
            }
        }

        $all_users = $this->User_model->get_all_users($user_id);

        $data = [
            'title'         => 'ChatApp',
            'user'          => $user,
            'conversations' => $conversations,
            'active_conv'   => $active_conv,
            'active_conv_id'=> (int) $conv_id,
            'messages'      => $messages,
            'other_user'    => $other_user,
            'group_members' => $group_members,
            'all_users'     => $all_users,
        ];

        $this->load->view('chat/index', $data);
    }
}
