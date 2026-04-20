<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?> — Messages</title>
    <meta name="description" content="Real-time chat powered by ChatApp.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/chat.css'); ?>">
</head>
<body class="chat-body">

<!-- ═══════════════════════════════════════════════════════════════ LAYOUT -->
<div class="chat-layout" id="chatLayout">

    <!-- ─── SIDEBAR ─────────────────────────────────────────────────────── -->
    <aside class="sidebar" id="sidebar">

        <!-- Sidebar Header -->
        <div class="sidebar-header">
            <div class="app-brand">
                <div class="brand-icon">
                    <svg width="22" height="22" viewBox="0 0 34 34" fill="none">
                        <path d="M17 2C8.716 2 2 8.164 2 15.75c0 3.86 1.7 7.34 4.44 9.81L5 30.5l5.56-1.64A15.58 15.58 0 0017 29.5c8.284 0 15-6.164 15-13.75S25.284 2 17 2z" fill="url(#g1)"/>
                        <defs><linearGradient id="g1" x1="2" y1="2" x2="32" y2="32" gradientUnits="userSpaceOnUse"><stop stop-color="#818cf8"/><stop offset="1" stop-color="#06b6d4"/></linearGradient></defs>
                    </svg>
                </div>
                <span class="brand-name">ChatApp</span>
            </div>
            <div class="sidebar-actions">
                <button class="icon-btn" id="newChatBtn" title="New conversation">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
                <button class="icon-btn" id="newGroupBtn" title="New group">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>

        <!-- Search bar -->
        <div class="search-wrap">
            <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <input type="text" id="searchInput" placeholder="Search conversations or users…" autocomplete="off">
            <div class="search-results" id="searchResults"></div>
        </div>

        <!-- Conversation list -->
        <div class="conv-list" id="convList">
            <?php if (empty($conversations)): ?>
                <div class="conv-empty">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" stroke="currentColor" stroke-width="1.5"/></svg>
                    <p>No conversations yet</p>
                    <span>Search for a user to start chatting</span>
                </div>
            <?php else: ?>
                <?php foreach ($conversations as $conv): ?>
                    <?php
                        $is_active = ($active_conv_id == $conv->id);
                        $unread    = (int) $conv->unread_count;
                        if ($conv->type === 'group') {
                            $display_name   = $conv->group_name;
                            $display_avatar = 'group';
                        } else {
                            $display_name   = $conv->other_username;
                            $display_avatar = $conv->other_avatar ?? 'default.png';
                        }
                        $last_msg = '';
                        if ($conv->last_msg_type === 'image') $last_msg = '📷 Photo';
                        elseif ($conv->last_msg_type === 'file') $last_msg = '📎 File';
                        else $last_msg = htmlspecialchars(mb_substr($conv->last_message ?? '', 0, 40));
                        $last_time = $conv->last_message_at ? date('g:i A', strtotime($conv->last_message_at)) : '';
                    ?>
                    <a href="<?= base_url('chat/' . $conv->id); ?>" class="conv-item <?= $is_active ? 'active' : ''; ?>" data-conv-id="<?= $conv->id; ?>">
                        <div class="conv-avatar-wrap">
                            <?php if ($conv->type === 'group'): ?>
                                <div class="conv-avatar group-avatar">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                </div>
                            <?php else: ?>
                                <img src="<?= base_url('assets/uploads/avatars/' . $display_avatar); ?>" alt="<?= $display_name; ?>" class="conv-avatar" onerror="this.src='<?= base_url('assets/img/default_avatar.svg'); ?>'">
                                <span class="status-dot status-<?= $conv->other_status ?? 'offline'; ?>"></span>
                            <?php endif; ?>
                        </div>
                        <div class="conv-info">
                            <div class="conv-top">
                                <span class="conv-name"><?= htmlspecialchars($display_name); ?></span>
                                <span class="conv-time"><?= $last_time; ?></span>
                            </div>
                            <div class="conv-bottom">
                                <span class="conv-last"><?= $last_msg ?: '<em>No messages yet</em>'; ?></span>
                                <?php if ($unread > 0): ?>
                                    <span class="unread-badge"><?= $unread; ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- User profile strip at bottom -->
        <div class="sidebar-user">
            <div class="su-avatar-wrap">
                <img src="<?= base_url('assets/uploads/avatars/' . $user->avatar); ?>" alt="<?= $user->username; ?>" class="su-avatar" onerror="this.src='<?= base_url('assets/img/default_avatar.svg'); ?>'">
                <span class="status-dot status-online"></span>
            </div>
            <div class="su-info">
                <span class="su-name"><?= htmlspecialchars($user->username); ?></span>
                <span class="su-email"><?= htmlspecialchars($user->email); ?></span>
            </div>
            <div class="su-actions">
                <div class="status-dropdown" id="statusDropdown">
                    <button class="icon-btn status-btn" id="statusBtn" title="Change status">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v4l3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                    <div class="status-menu" id="statusMenu">
                        <button class="status-opt" data-status="online"><span class="dot dot-online"></span>Online</button>
                        <button class="status-opt" data-status="away"><span class="dot dot-away"></span>Away</button>
                        <button class="status-opt" data-status="offline"><span class="dot dot-offline"></span>Appear Offline</button>
                    </div>
                </div>
                <a href="<?= base_url('auth/logout'); ?>" class="icon-btn" title="Logout" id="logoutBtn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
        </div>
    </aside>

    <!-- ─── MAIN CHAT AREA ──────────────────────────────────────────────── -->
    <main class="chat-main" id="chatMain">

        <?php if ($active_conv && $active_conv_id): ?>

            <!-- Chat Header -->
            <div class="chat-header" id="chatHeader">
                <button class="icon-btn mobile-back" id="mobileBack" title="Back">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M19 12H5M12 5l-7 7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>

                <?php if ($active_conv->type === 'private' && $other_user): ?>
                    <div class="ch-avatar-wrap">
                        <img src="<?= base_url('assets/uploads/avatars/' . ($other_user->avatar ?? 'default.png')); ?>" alt="<?= $other_user->username; ?>" class="ch-avatar" onerror="this.src='<?= base_url('assets/img/default_avatar.svg'); ?>'">
                        <span class="status-dot status-<?= $other_user->status; ?>" id="headerStatusDot"></span>
                    </div>
                    <div class="ch-info">
                        <h2 class="ch-name"><?= htmlspecialchars($other_user->username); ?></h2>
                        <span class="ch-sub" id="headerStatusText">
                            <?= $other_user->status === 'online' ? '<span class="online-text">Online</span>' : 'Last seen ' . date('M j, g:i A', strtotime($other_user->last_seen)); ?>
                        </span>
                    </div>
                <?php else: ?>
                    <div class="ch-avatar-wrap">
                        <div class="ch-avatar group-avatar-sm">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        </div>
                    </div>
                    <div class="ch-info">
                        <h2 class="ch-name"><?= htmlspecialchars($active_conv->name ?? 'Group'); ?></h2>
                        <span class="ch-sub"><?= count($group_members); ?> members</span>
                    </div>
                <?php endif; ?>

                <div class="ch-actions">
                    <button class="icon-btn" id="infoBtn" title="Conversation info">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8h.01M12 12v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                </div>
            </div>

            <!-- Messages Area -->
            <div class="messages-area" id="messagesArea">
                <div class="messages-inner" id="messagesInner">
                    <?php foreach ($messages as $msg): ?>
                        <?php $is_mine = ($msg->sender_id == $user->id); ?>
                        <div class="msg-row <?= $is_mine ? 'msg-mine' : 'msg-theirs'; ?>" data-msg-id="<?= $msg->id; ?>">
                            <?php if (!$is_mine): ?>
                                <img src="<?= base_url('assets/uploads/avatars/' . $msg->avatar); ?>" alt="<?= $msg->username; ?>" class="msg-avatar" onerror="this.src='<?= base_url('assets/img/default_avatar.svg'); ?>'">
                            <?php endif; ?>
                            <div class="msg-bubble-wrap">
                                <?php if (!$is_mine && $active_conv->type === 'group'): ?>
                                    <span class="msg-sender"><?= htmlspecialchars($msg->username); ?></span>
                                <?php endif; ?>
                                <div class="msg-bubble">
                                    <?php if ($msg->msg_type === 'image'): ?>
                                        <a href="<?= base_url('assets/uploads/files/' . $msg->file_path); ?>" target="_blank" class="msg-image-link">
                                            <img src="<?= base_url('assets/uploads/files/' . $msg->file_path); ?>" alt="<?= htmlspecialchars($msg->message); ?>" class="msg-image">
                                        </a>
                                        <?php if ($msg->message): ?>
                                            <p class="mt-4"><?= htmlspecialchars($msg->message); ?></p>
                                        <?php endif; ?>
                                    <?php elseif ($msg->msg_type === 'file'): ?>
                                        <a href="<?= base_url('assets/uploads/files/' . $msg->file_path); ?>" target="_blank" class="msg-file">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" stroke="currentColor" stroke-width="2"/><polyline points="14 2 14 8 20 8" stroke="currentColor" stroke-width="2"/></svg>
                                            <?= htmlspecialchars($msg->message); ?>
                                        </a>
                                    <?php else: ?>
                                        <?= nl2br(htmlspecialchars($msg->message)); ?>
                                    <?php endif; ?>
                                    <span class="msg-time"><?= date('g:i A', strtotime($msg->created_at)); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Message Input Bar -->
            <div class="msg-input-bar" id="msgInputBar">
                <form class="msg-form" id="msgForm">
                    <input type="hidden" id="convId" value="<?= $active_conv_id; ?>">

                    <!-- Attach file -->
                    <label class="icon-btn attach-btn" for="fileInput" title="Attach file">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 01-2.83-2.83l8.49-8.48" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </label>
                    <input type="file" id="fileInput" style="display:none" accept="image/*,application/pdf,.doc,.docx,.txt,.zip,.xlsx">

                    <!-- Text input -->
                    <div class="msg-input-wrap">
                        <textarea id="msgInput" class="msg-input" placeholder="Type a message…" rows="1" autocomplete="off"></textarea>
                    </div>

                    <!-- Emoji picker trigger -->
                    <button type="button" class="icon-btn emoji-btn" id="emojiBtn" title="Emoji">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M8 14s1.5 2 4 2 4-2 4-2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="9" y1="9" x2="9.01" y2="9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="15" y1="9" x2="15.01" y2="9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                    <div class="emoji-picker" id="emojiPicker">
                        <?php
                        $emojis = ['😀','😂','❤️','👍','🎉','😊','🔥','✨','😎','🥳','😅','🤔','👋','🙌','💪','🎯','🚀','💡','✅','❌','⭐','💬','🎵','🎨','🌟'];
                        foreach ($emojis as $e) echo '<button type="button" class="emoji-opt">' . $e . '</button>';
                        ?>
                    </div>

                    <!-- Send button -->
                    <button type="submit" class="send-btn" id="sendBtn" title="Send message">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><line x1="22" y1="2" x2="11" y2="13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><polygon points="22 2 15 22 11 13 2 9 22 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="currentColor"/></svg>
                    </button>
                </form>

                <!-- Typing indicator -->
                <div class="typing-indicator" id="typingIndicator" style="display:none">
                    <span></span><span></span><span></span>
                </div>
            </div>

        <?php else: ?>
            <!-- No conversation selected -->
            <div class="chat-empty">
                <div class="ce-icon">
                    <svg width="80" height="80" viewBox="0 0 34 34" fill="none">
                        <path d="M17 2C8.716 2 2 8.164 2 15.75c0 3.86 1.7 7.34 4.44 9.81L5 30.5l5.56-1.64A15.58 15.58 0 0017 29.5c8.284 0 15-6.164 15-13.75S25.284 2 17 2z" fill="url(#gempty)"/>
                        <defs><linearGradient id="gempty" x1="2" y1="2" x2="32" y2="32" gradientUnits="userSpaceOnUse"><stop stop-color="#818cf8"/><stop offset="1" stop-color="#06b6d4"/></linearGradient></defs>
                    </svg>
                </div>
                <h2>Your messages</h2>
                <p>Select a conversation from the sidebar, or start a new one.</p>
                <button class="btn-primary-sm" id="startChatBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    New Conversation
                </button>
            </div>
        <?php endif; ?>
    </main>
</div>

<!-- ═══════════════════════════════════════════════════════════ MODALS -->

<!-- New Chat Modal -->
<div class="modal-overlay" id="newChatModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>New Conversation</h3>
            <button class="icon-btn close-modal" data-modal="newChatModal">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><line x1="18" y1="6" x2="6" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="6" y1="6" x2="18" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="modal-search-wrap">
                <input type="text" id="userSearch" placeholder="Search users by username or email…" autocomplete="off">
            </div>
            <div class="user-list" id="userList">
                <?php foreach ($all_users as $u): ?>
                    <div class="user-item" data-user-id="<?= $u->id; ?>">
                        <img src="<?= base_url('assets/uploads/avatars/' . $u->avatar); ?>" alt="<?= $u->username; ?>" onerror="this.src='<?= base_url('assets/img/default_avatar.svg'); ?>'">
                        <div>
                            <strong><?= htmlspecialchars($u->username); ?></strong>
                            <span class="status-<?= $u->status; ?>"><?= ucfirst($u->status); ?></span>
                        </div>
                        <button class="btn-xs start-conv-btn" data-user-id="<?= $u->id; ?>">Chat</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- New Group Modal -->
<div class="modal-overlay" id="newGroupModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Create Group</h3>
            <button class="icon-btn close-modal" data-modal="newGroupModal">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><line x1="18" y1="6" x2="6" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="6" y1="6" x2="18" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label for="groupName">Group Name</label>
                <input type="text" id="groupName" class="modal-input" placeholder="Enter group name" maxlength="50">
            </div>
            <p class="modal-label">Select Members</p>
            <div class="user-list" id="groupUserList">
                <?php foreach ($all_users as $u): ?>
                    <div class="user-item selectable" data-user-id="<?= $u->id; ?>">
                        <label class="user-check">
                            <input type="checkbox" name="group_members[]" value="<?= $u->id; ?>" class="group-member-cb">
                            <img src="<?= base_url('assets/uploads/avatars/' . $u->avatar); ?>" alt="<?= $u->username; ?>" onerror="this.src='<?= base_url('assets/img/default_avatar.svg'); ?>'">
                            <span><?= htmlspecialchars($u->username); ?></span>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="btn-primary w-full mt-12" id="createGroupBtn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Create Group
            </button>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════ TOAST -->
<div class="toast-container" id="toastContainer"></div>

<!-- ═══════════════════════════════════════════════════════ SCRIPTS -->
<script>
    const BASE_URL   = '<?= base_url(); ?>';
    const MY_ID      = <?= (int) $user->id; ?>;
    const CONV_ID    = <?= (int) $active_conv_id; ?>;
</script>
<script src="<?= base_url('assets/js/chat.js'); ?>"></script>
</body>
</html>
