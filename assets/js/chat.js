/**
 * ChatApp — Main JavaScript (chat.js)
 * Handles: AJAX messaging, polling, file upload, emoji, modals, search
 */

'use strict';

/* ─── Config ─────────────────────────────────────────────── */
const POLL_INTERVAL = 2500;   // ms between polls
const MAX_TEXTAREA_H = 120;   // px

/* ─── DOM Refs ───────────────────────────────────────────── */
const $ = id => document.getElementById(id);
const $$ = sel => document.querySelectorAll(sel);

const messagesArea  = $('messagesArea');
const messagesInner = $('messagesInner');
const msgForm       = $('msgForm');
const msgInput      = $('msgInput');
const convId        = $('convId');
const sendBtn       = $('sendBtn');
const fileInput     = $('fileInput');
const emojiBtn      = $('emojiBtn');
const emojiPicker   = $('emojiPicker');
const sidebar       = $('sidebar');
const mobileBack    = $('mobileBack');
const newChatBtn    = $('newChatBtn');
const newGroupBtn   = $('newGroupBtn');
const startChatBtn  = $('startChatBtn');
const searchInput   = $('searchInput');
const searchResults = $('searchResults');
const userSearch    = $('userSearch');
const userList      = $('userList');
const groupUserList = $('groupUserList');
const createGroupBtn= $('createGroupBtn');
const statusBtn     = $('statusBtn');
const statusMenu    = $('statusMenu');
const toastContainer= $('toastContainer');

/* ─── State ──────────────────────────────────────────────── */
let lastMsgId     = 0;
let pollTimer     = null;
let isSending     = false;

/* ─── Initialise ─────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
    initLastMsgId();
    scrollToBottom(true);
    if (CONV_ID) startPolling();
    bindEvents();
    initTextareaAutoResize();
    initFileUpload();
    initEmojiPicker();
    initSearch();
    initModals();
    initMobile();
    initStatusMenu();
    updateUnreadBadges();
    setInterval(updateUnreadBadges, 10000);
});

/* ─── Get last message ID from DOM ───────────────────────── */
function initLastMsgId() {
    const msgs = $$(  '[data-msg-id]');
    if (msgs.length) {
        lastMsgId = parseInt(msgs[msgs.length - 1].dataset.msgId) || 0;
    }
}

/* ─── Scroll ─────────────────────────────────────────────── */
function scrollToBottom(instant = false) {
    if (!messagesArea) return;
    if (instant) {
        messagesArea.scrollTop = messagesArea.scrollHeight;
    } else {
        messagesArea.scrollTo({ top: messagesArea.scrollHeight, behavior: 'smooth' });
    }
}

function isNearBottom() {
    if (!messagesArea) return true;
    return messagesArea.scrollHeight - messagesArea.scrollTop - messagesArea.clientHeight < 120;
}

/* ═══════════════════════════════════════════════════════════
   POLLING
   ═══════════════════════════════════════════════════════════ */
function startPolling() {
    if (pollTimer) clearInterval(pollTimer);
    pollTimer = setInterval(poll, POLL_INTERVAL);
}

function stopPolling() {
    if (pollTimer) clearInterval(pollTimer);
    pollTimer = null;
}

async function poll() {
    if (!CONV_ID) return;
    try {
        const res  = await fetch(`${BASE_URL}api/messages/${CONV_ID}?last_id=${lastMsgId}`, { credentials: 'same-origin' });
        if (!res.ok) return;
        const data = await res.json();
        if (data.messages && data.messages.length > 0) {
            const wasAtBottom = isNearBottom();
            appendMessages(data.messages);
            if (wasAtBottom) scrollToBottom();
        }
    } catch (e) { /* network error — silent */ }
}

/* ─── Render incoming messages ───────────────────────────── */
function appendMessages(msgs) {
    msgs.forEach(msg => {
        if (document.querySelector(`[data-msg-id="${msg.id}"]`)) return; // dedup
        const isMine = (msg.sender_id == MY_ID);
        const el     = buildMsgEl(msg, isMine);
        messagesInner.appendChild(el);
        lastMsgId = Math.max(lastMsgId, parseInt(msg.id));
    });
}

function buildMsgEl(msg, isMine) {
    const div = document.createElement('div');
    div.className = `msg-row ${isMine ? 'msg-mine' : 'msg-theirs'}`;
    div.dataset.msgId = msg.id;

    let avatarHtml = '';
    if (!isMine) {
        avatarHtml = `<img src="${BASE_URL}assets/uploads/avatars/${msg.avatar}" alt="${escHtml(msg.username)}" class="msg-avatar" onerror="this.src='${BASE_URL}assets/img/default_avatar.svg'">`;
    }

    let contentHtml = '';
    if (msg.msg_type === 'image') {
        contentHtml = `<a href="${BASE_URL}assets/uploads/files/${msg.file_path}" target="_blank" class="msg-image-link"><img src="${BASE_URL}assets/uploads/files/${msg.file_path}" alt="Image" class="msg-image"></a>`;
    } else if (msg.msg_type === 'file') {
        contentHtml = `<a href="${BASE_URL}assets/uploads/files/${msg.file_path}" target="_blank" class="msg-file"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" stroke="currentColor" stroke-width="2"/><polyline points="14 2 14 8 20 8" stroke="currentColor" stroke-width="2"/></svg>${escHtml(msg.message)}</a>`;
    } else {
        contentHtml = escHtml(msg.message).replace(/\n/g, '<br>');
    }

    const time = formatTime(msg.created_at);

    div.innerHTML = `
        ${avatarHtml}
        <div class="msg-bubble-wrap">
            <div class="msg-bubble">
                ${contentHtml}
                <span class="msg-time">${time}</span>
            </div>
        </div>`;

    return div;
}

/* ═══════════════════════════════════════════════════════════
   SEND MESSAGE
   ═══════════════════════════════════════════════════════════ */
function bindEvents() {
    if (msgForm) {
        msgForm.addEventListener('submit', async e => {
            e.preventDefault();
            await sendMessage();
        });
    }

    if (msgInput) {
        msgInput.addEventListener('keydown', e => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
    }
}

async function sendMessage() {
    if (isSending || !msgInput || !CONV_ID) return;
    const text = msgInput.value.trim();
    if (!text) return;

    isSending = true;
    sendBtn && (sendBtn.style.opacity = '0.5');

    try {
        const fd = new FormData();
        fd.append('conversation_id', CONV_ID);
        fd.append('message', text);

        const res  = await fetch(`${BASE_URL}api/send`, { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();

        if (data.success) {
            msgInput.value = '';
            msgInput.style.height = 'auto';
            appendMessages([data.message]);
            lastMsgId = Math.max(lastMsgId, data.message.id);
            scrollToBottom();
        } else {
            showToast('Failed to send message.', 'error');
        }
    } catch (e) {
        showToast('Network error. Please try again.', 'error');
    } finally {
        isSending = false;
        sendBtn && (sendBtn.style.opacity = '1');
        msgInput && msgInput.focus();
    }
}

/* ═══════════════════════════════════════════════════════════
   FILE UPLOAD
   ═══════════════════════════════════════════════════════════ */
function initFileUpload() {
    if (!fileInput) return;
    fileInput.addEventListener('change', async () => {
        const file = fileInput.files[0];
        if (!file || !CONV_ID) return;
        if (file.size > 10 * 1024 * 1024) {
            showToast('File too large (max 10 MB).', 'error');
            fileInput.value = '';
            return;
        }
        const fd = new FormData();
        fd.append('conversation_id', CONV_ID);
        fd.append('file', file);

        showToast('Uploading file…', 'success');
        try {
            const res  = await fetch(`${BASE_URL}api/upload`, { method: 'POST', body: fd, credentials: 'same-origin' });
            const data = await res.json();
            if (data.success) {
                appendMessages([data.message]);
                lastMsgId = Math.max(lastMsgId, data.message.id);
                scrollToBottom();
            } else {
                showToast(data.error || 'Upload failed.', 'error');
            }
        } catch (e) {
            showToast('Upload failed.', 'error');
        } finally {
            fileInput.value = '';
        }
    });
}

/* ═══════════════════════════════════════════════════════════
   TEXTAREA AUTO-RESIZE
   ═══════════════════════════════════════════════════════════ */
function initTextareaAutoResize() {
    if (!msgInput) return;
    msgInput.addEventListener('input', () => {
        msgInput.style.height = 'auto';
        msgInput.style.height = Math.min(msgInput.scrollHeight, MAX_TEXTAREA_H) + 'px';
    });
}

/* ═══════════════════════════════════════════════════════════
   EMOJI PICKER
   ═══════════════════════════════════════════════════════════ */
function initEmojiPicker() {
    if (!emojiBtn || !emojiPicker) return;

    emojiBtn.addEventListener('click', e => {
        e.stopPropagation();
        emojiPicker.classList.toggle('show');
    });

    emojiPicker.querySelectorAll('.emoji-opt').forEach(btn => {
        btn.addEventListener('click', () => {
            if (msgInput) {
                const pos = msgInput.selectionStart;
                const val = msgInput.value;
                msgInput.value = val.slice(0, pos) + btn.textContent + val.slice(pos);
                msgInput.focus();
                msgInput.setSelectionRange(pos + btn.textContent.length, pos + btn.textContent.length);
            }
            emojiPicker.classList.remove('show');
        });
    });

    document.addEventListener('click', e => {
        if (!emojiBtn.contains(e.target)) {
            emojiPicker.classList.remove('show');
        }
    });
}

/* ═══════════════════════════════════════════════════════════
   SEARCH (sidebar)
   ═══════════════════════════════════════════════════════════ */
function initSearch() {
    if (!searchInput || !searchResults) return;
    let searchTimer = null;

    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        const q = searchInput.value.trim();
        if (!q) { searchResults.classList.remove('show'); searchResults.innerHTML = ''; return; }
        searchTimer = setTimeout(() => liveSearch(q), 300);
    });

    searchInput.addEventListener('focus', () => {
        if (searchInput.value.trim()) searchResults.classList.add('show');
    });

    document.addEventListener('click', e => {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.remove('show');
        }
    });
}

async function liveSearch(q) {
    try {
        const res  = await fetch(`${BASE_URL}api/search?q=${encodeURIComponent(q)}`, { credentials: 'same-origin' });
        const data = await res.json();
        renderSearchResults(data.users || []);
    } catch (e) {}
}

function renderSearchResults(users) {
    if (!searchResults) return;
    if (!users.length) {
        searchResults.innerHTML = '<div class="sr-item"><span style="color:var(--text-3);font-size:13px">No users found</span></div>';
    } else {
        searchResults.innerHTML = users.map(u => `
            <div class="sr-item" data-user-id="${u.id}">
                <img src="${BASE_URL}assets/uploads/avatars/${u.avatar}" alt="${escHtml(u.username)}" onerror="this.src='${BASE_URL}assets/img/default_avatar.svg'">
                <div class="sr-item-info">
                    <strong>${escHtml(u.username)}</strong>
                    <span>${escHtml(u.email)}</span>
                </div>
            </div>`).join('');

        searchResults.querySelectorAll('.sr-item').forEach(item => {
            item.addEventListener('click', () => startConversation(item.dataset.userId));
        });
    }
    searchResults.classList.add('show');
}

/* ═══════════════════════════════════════════════════════════
   MODALS
   ═══════════════════════════════════════════════════════════ */
function initModals() {
    // Open buttons
    [newChatBtn, startChatBtn].forEach(btn => btn && btn.addEventListener('click', () => openModal('newChatModal')));
    newGroupBtn && newGroupBtn.addEventListener('click', () => openModal('newGroupModal'));

    // Close on backdrop
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', e => {
            if (e.target === overlay) closeModal(overlay.id);
        });
    });
    document.querySelectorAll('.close-modal').forEach(btn => {
        btn.addEventListener('click', () => closeModal(btn.dataset.modal));
    });

    // Live search inside new-chat modal
    if (userSearch && userList) {
        userSearch.addEventListener('input', () => {
            const q = userSearch.value.toLowerCase();
            userList.querySelectorAll('.user-item').forEach(item => {
                const name = item.querySelector('strong').textContent.toLowerCase();
                item.style.display = name.includes(q) ? '' : 'none';
            });
        });
    }

    // Start private conversation buttons
    document.querySelectorAll('.start-conv-btn').forEach(btn => {
        btn.addEventListener('click', () => startConversation(btn.dataset.userId));
    });

    // Create group
    if (createGroupBtn) {
        createGroupBtn.addEventListener('click', createGroup);
    }
}

function openModal(id) {
    const el = $(id);
    if (!el) return;
    el.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    const el = $(id);
    if (!el) return;
    el.classList.remove('active');
    document.body.style.overflow = '';
}

async function startConversation(userId) {
    closeModal('newChatModal');
    if (searchResults) searchResults.classList.remove('show');
    try {
        const fd = new FormData();
        fd.append('user_id', userId);
        const res  = await fetch(`${BASE_URL}api/start_conversation`, { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        if (data.success) {
            window.location.href = `${BASE_URL}chat/${data.conversation_id}`;
        } else {
            showToast(data.error || 'Could not start conversation.', 'error');
        }
    } catch (e) {
        showToast('Network error.', 'error');
    }
}

async function createGroup() {
    const name = $('groupName') ? $('groupName').value.trim() : '';
    if (!name) { showToast('Please enter a group name.', 'error'); return; }

    const members = [...$$('.group-member-cb:checked')].map(cb => cb.value);
    if (!members.length) { showToast('Select at least one member.', 'error'); return; }

    const fd = new FormData();
    fd.append('name', name);
    members.forEach(id => fd.append('members[]', id));

    try {
        const res  = await fetch(`${BASE_URL}api/create_group`, { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        if (data.success) {
            window.location.href = `${BASE_URL}chat/${data.conversation_id}`;
        } else {
            showToast(data.error || 'Could not create group.', 'error');
        }
    } catch (e) {
        showToast('Network error.', 'error');
    }
}

/* ═══════════════════════════════════════════════════════════
   MOBILE SIDEBAR
   ═══════════════════════════════════════════════════════════ */
function initMobile() {
    if ((CONV_ID > 0) && window.innerWidth <= 768) {
        sidebar && sidebar.classList.add('hidden');
    }
    mobileBack && mobileBack.addEventListener('click', () => {
        sidebar && sidebar.classList.remove('hidden');
    });
}

/* ═══════════════════════════════════════════════════════════
   STATUS DROPDOWN
   ═══════════════════════════════════════════════════════════ */
function initStatusMenu() {
    if (!statusBtn || !statusMenu) return;

    statusBtn.addEventListener('click', e => {
        e.stopPropagation();
        statusMenu.classList.toggle('show');
    });

    document.querySelectorAll('.status-opt').forEach(btn => {
        btn.addEventListener('click', async () => {
            const status = btn.dataset.status;
            statusMenu.classList.remove('show');
            try {
                const fd = new FormData();
                fd.append('status', status);
                await fetch(`${BASE_URL}api/status`, { method: 'POST', body: fd, credentials: 'same-origin' });
                showToast(`Status set to ${status}`, 'success');
            } catch (e) {}
        });
    });

    document.addEventListener('click', () => statusMenu.classList.remove('show'));
}

/* ═══════════════════════════════════════════════════════════
   UNREAD BADGES
   ═══════════════════════════════════════════════════════════ */
async function updateUnreadBadges() {
    try {
        const res  = await fetch(`${BASE_URL}api/unread`, { credentials: 'same-origin' });
        const data = await res.json();
        if (!data.unread) return;

        // Update each badge in the conv list
        document.querySelectorAll('.conv-item').forEach(item => {
            const id  = item.dataset.convId;
            const cnt = data.unread[id] || 0;
            let badge = item.querySelector('.unread-badge');

            if (cnt > 0 && id != CONV_ID) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'unread-badge';
                    const bottom = item.querySelector('.conv-bottom');
                    if (bottom) bottom.appendChild(badge);
                }
                badge.textContent = cnt;
            } else if (badge) {
                badge.remove();
            }
        });

        // Update page title
        const total = Object.values(data.unread).reduce((a, b) => a + parseInt(b), 0);
        if (total > 0) {
            document.title = `(${total}) ChatApp — Messages`;
        } else {
            document.title = 'ChatApp — Messages';
        }
    } catch (e) {}
}

/* ═══════════════════════════════════════════════════════════
   TOAST NOTIFICATIONS
   ═══════════════════════════════════════════════════════════ */
function showToast(msg, type = 'success') {
    if (!toastContainer) return;
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = msg;
    toastContainer.appendChild(toast);
    setTimeout(() => {
        toast.classList.add('hiding');
        toast.addEventListener('animationend', () => toast.remove());
    }, 3000);
}

/* ═══════════════════════════════════════════════════════════
   HELPERS
   ═══════════════════════════════════════════════════════════ */
function escHtml(str) {
    if (!str) return '';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function formatTime(dateStr) {
    if (!dateStr) return '';
    try {
        const d = new Date(dateStr.replace(' ', 'T'));
        return d.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
    } catch(e) { return ''; }
}

/* Intercept logout to send offline status first */
const logoutBtn = $('logoutBtn');
if (logoutBtn) {
    logoutBtn.addEventListener('click', async e => {
        e.preventDefault();
        stopPolling();
        try {
            const fd = new FormData();
            fd.append('status', 'offline');
            await fetch(`${BASE_URL}api/status`, { method: 'POST', body: fd, credentials: 'same-origin' });
        } catch(e) {}
        window.location.href = logoutBtn.href;
    });
}
