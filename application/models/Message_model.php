<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Message_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get messages for a conversation (paginated, newest last)
    public function get_messages($conv_id, $limit = 50, $offset = 0) {
        return $this->db->select('m.id, m.conversation_id, m.sender_id, m.message, m.msg_type, m.file_path, m.is_read, m.created_at, u.username, u.avatar')
                        ->from('messages m')
                        ->join('users u', 'u.id = m.sender_id')
                        ->where('m.conversation_id', $conv_id)
                        ->order_by('m.created_at', 'ASC')
                        ->limit($limit, $offset)
                        ->get()
                        ->result();
    }

    // Get new messages after a specific message ID
    public function get_new_messages($conv_id, $last_id) {
        return $this->db->select('m.id, m.conversation_id, m.sender_id, m.message, m.msg_type, m.file_path, m.is_read, m.created_at, u.username, u.avatar')
                        ->from('messages m')
                        ->join('users u', 'u.id = m.sender_id')
                        ->where('m.conversation_id', $conv_id)
                        ->where('m.id >', $last_id)
                        ->order_by('m.created_at', 'ASC')
                        ->get()
                        ->result();
    }

    // Send a new message
    public function send($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('messages', $data);
        return $this->db->insert_id();
    }

    // Mark messages as read (all unread messages in a conversation not sent by the reader)
    public function mark_read($conv_id, $reader_id) {
        $this->db->where('conversation_id', $conv_id)
                 ->where('sender_id !=', $reader_id)
                 ->where('is_read', 0)
                 ->update('messages', ['is_read' => 1]);
    }

    // Get unread count for all conversations of a user
    public function get_unread_counts($user_id) {
        $sql = "SELECT m.conversation_id, COUNT(*) as cnt
                FROM messages m
                INNER JOIN conversation_members cm ON cm.conversation_id = m.conversation_id AND cm.user_id = ?
                WHERE m.is_read = 0 AND m.sender_id != ?
                GROUP BY m.conversation_id";
        $result = $this->db->query($sql, [$user_id, $user_id])->result();
        $counts = [];
        foreach ($result as $row) {
            $counts[$row->conversation_id] = $row->cnt;
        }
        return $counts;
    }

    // Get last message of a conversation
    public function get_last_message($conv_id) {
        return $this->db->where('conversation_id', $conv_id)
                        ->order_by('created_at', 'DESC')
                        ->limit(1)
                        ->get('messages')
                        ->row();
    }

    // Get total message count for a conversation
    public function count_messages($conv_id) {
        return $this->db->where('conversation_id', $conv_id)->count_all_results('messages');
    }
}
