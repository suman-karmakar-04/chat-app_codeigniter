<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Conversation_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get or create a private conversation between two users
    public function get_or_create_private($user1_id, $user2_id) {
        // Find existing private conversation with both members
        $sql = "SELECT c.id FROM conversations c
                INNER JOIN conversation_members cm1 ON cm1.conversation_id = c.id AND cm1.user_id = ?
                INNER JOIN conversation_members cm2 ON cm2.conversation_id = c.id AND cm2.user_id = ?
                WHERE c.type = 'private'
                LIMIT 1";
        $query = $this->db->query($sql, [$user1_id, $user2_id]);
        if ($query->num_rows() > 0) {
            return $query->row()->id;
        }

        // Create new private conversation
        $this->db->insert('conversations', [
            'type'       => 'private',
            'created_by' => $user1_id,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $conv_id = $this->db->insert_id();

        // Add both members
        $this->db->insert_batch('conversation_members', [
            ['conversation_id' => $conv_id, 'user_id' => $user1_id, 'joined_at' => date('Y-m-d H:i:s')],
            ['conversation_id' => $conv_id, 'user_id' => $user2_id, 'joined_at' => date('Y-m-d H:i:s')]
        ]);

        return $conv_id;
    }

    // Create a group conversation
    public function create_group($name, $creator_id, $member_ids) {
        $this->db->insert('conversations', [
            'type'       => 'group',
            'name'       => $name,
            'created_by' => $creator_id,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $conv_id = $this->db->insert_id();

        $members = [
            ['conversation_id' => $conv_id, 'user_id' => $creator_id, 'joined_at' => date('Y-m-d H:i:s')]
        ];
        foreach ($member_ids as $uid) {
            if ($uid != $creator_id) {
                $members[] = ['conversation_id' => $conv_id, 'user_id' => $uid, 'joined_at' => date('Y-m-d H:i:s')];
            }
        }
        $this->db->insert_batch('conversation_members', $members);

        return $conv_id;
    }

    // Get all conversations for a user, ordered by last message
    public function get_user_conversations($user_id) {
        $sql = "SELECT 
                    c.id,
                    c.type,
                    c.name AS group_name,
                    u.id   AS other_user_id,
                    u.username AS other_username,
                    u.avatar AS other_avatar,
                    u.status AS other_status,
                    m.message AS last_message,
                    m.msg_type AS last_msg_type,
                    m.created_at AS last_message_at,
                    ms.sender_id AS last_sender_id,
                    (SELECT COUNT(*) FROM messages WHERE conversation_id = c.id AND is_read = 0 AND sender_id != ?) AS unread_count
                FROM conversations c
                INNER JOIN conversation_members cm ON cm.conversation_id = c.id AND cm.user_id = ?
                LEFT JOIN conversation_members cm2 ON cm2.conversation_id = c.id AND cm2.user_id != ? AND c.type = 'private'
                LEFT JOIN users u ON u.id = cm2.user_id
                LEFT JOIN messages m ON m.id = (
                    SELECT id FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC LIMIT 1
                )
                LEFT JOIN messages ms ON ms.id = m.id
                ORDER BY COALESCE(m.created_at, c.created_at) DESC";
        return $this->db->query($sql, [$user_id, $user_id, $user_id])->result();
    }

    // Get a single conversation by ID
    public function get_conversation($id) {
        return $this->db->where('id', $id)->get('conversations')->row();
    }

    // Check if user is a member of a conversation
    public function is_member($conv_id, $user_id) {
        return $this->db->where(['conversation_id' => $conv_id, 'user_id' => $user_id])
                        ->count_all_results('conversation_members') > 0;
    }

    // Get members of a conversation
    public function get_members($conv_id) {
        return $this->db->select('u.id, u.username, u.avatar, u.status')
                        ->from('conversation_members cm')
                        ->join('users u', 'u.id = cm.user_id')
                        ->where('cm.conversation_id', $conv_id)
                        ->get()
                        ->result();
    }

    // Get the other user in a private conversation
    public function get_other_user($conv_id, $my_id) {
        return $this->db->select('u.id, u.username, u.avatar, u.status, u.last_seen')
                        ->from('conversation_members cm')
                        ->join('users u', 'u.id = cm.user_id')
                        ->where('cm.conversation_id', $conv_id)
                        ->where('cm.user_id !=', $my_id)
                        ->get()
                        ->row();
    }
}
