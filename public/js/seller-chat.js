(() => {
    const token = localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');
    const conversationsKey = 'seller_chat_contacts';

    const conversationListEl = document.getElementById('conversationList');
    const receiverIdInputEl = document.getElementById('receiverIdInput');
    const openConversationBtn = document.getElementById('openConversationBtn');
    const messagesBoxEl = document.getElementById('messagesBox');
    const sendMessageFormEl = document.getElementById('sendMessageForm');
    const messageInputEl = document.getElementById('messageInput');
    const sendBtnEl = document.getElementById('sendBtn');
    const chatTitleEl = document.getElementById('chatTitle');
    const chatSubtitleEl = document.getElementById('chatSubtitle');
    const reloadChatBtnEl = document.getElementById('reloadChatBtn');
    const chatErrorEl = document.getElementById('chatError');

    let authUserId = null;
    let selectedUserId = null;
    let conversations = loadConversations();

    function showError(message) {
        chatErrorEl.classList.remove('d-none');
        chatErrorEl.textContent = message;
    }

    function hideError() {
        chatErrorEl.classList.add('d-none');
        chatErrorEl.textContent = '';
    }

    async function apiRequest(path, method = 'GET', body = null) {
        if (!token) {
            throw new Error('Token tidak ditemukan. Simpan token login ke localStorage.auth_token terlebih dahulu.');
        }

        const options = {
            method,
            headers: {
                Accept: 'application/json',
                Authorization: `Bearer ${token}`,
            },
        };

        if (body !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        const response = await fetch(`/api${path}`, options);
        const json = await response.json().catch(() => ({}));

        if (!response.ok || json.success === false) {
            throw new Error(json.message || 'Request gagal.');
        }

        return json;
    }

    function loadConversations() {
        try {
            const raw = localStorage.getItem(conversationsKey);
            if (!raw) return [];
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    }

    function saveConversations() {
        localStorage.setItem(conversationsKey, JSON.stringify(conversations));
    }

    function ensureConversation(userId, displayName = null) {
        const normalizedId = Number(userId);
        if (!normalizedId) return;

        const existing = conversations.find((item) => Number(item.user_id) === normalizedId);
        if (existing) {
            if (displayName) existing.name = displayName;
            return;
        }

        conversations.unshift({
            user_id: normalizedId,
            name: displayName || `User #${normalizedId}`,
            last_message: '',
            last_time: null,
        });
        saveConversations();
    }

    function updateConversationPreview(userId, message, time, name = null) {
        const normalizedId = Number(userId);
        let conversation = conversations.find((item) => Number(item.user_id) === normalizedId);

        if (!conversation) {
            conversation = {
                user_id: normalizedId,
                name: name || `User #${normalizedId}`,
                last_message: '',
                last_time: null,
            };
            conversations.unshift(conversation);
        }

        conversation.last_message = message || '';
        conversation.last_time = time || null;
        if (name) conversation.name = name;

        conversations = [conversation, ...conversations.filter((item) => Number(item.user_id) !== normalizedId)];
        saveConversations();
    }

    function renderConversations() {
        if (!conversations.length) {
            conversationListEl.innerHTML = '<div class="p-3 text-secondary small">Belum ada conversation.</div>';
            return;
        }

        conversationListEl.innerHTML = conversations
            .map((item) => {
                const isActive = Number(item.user_id) === Number(selectedUserId);
                return `
                    <button class="list-group-item list-group-item-action conversation-item ${isActive ? 'active' : ''}" data-user-id="${item.user_id}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold">${escapeHtml(item.name || `User #${item.user_id}`)}</div>
                                <small class="text-secondary">${escapeHtml(item.last_message || 'Belum ada pesan')}</small>
                            </div>
                            <small class="text-secondary">${formatTime(item.last_time)}</small>
                        </div>
                    </button>
                `;
            })
            .join('');
    }

    function formatTime(isoDate) {
        if (!isoDate) return '-';
        const date = new Date(isoDate);
        if (Number.isNaN(date.getTime())) return '-';
        return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    }

    function formatDateTime(isoDate) {
        const date = new Date(isoDate);
        if (Number.isNaN(date.getTime())) return '-';
        return date.toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            hour: '2-digit',
            minute: '2-digit',
        });
    }

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function setMessagesLoading() {
        messagesBoxEl.innerHTML = '<div class="text-secondary text-center mt-5">Loading messages...</div>';
    }

    function renderMessages(messages) {
        if (!messages.length) {
            messagesBoxEl.innerHTML = '<div class="text-secondary text-center mt-5">Belum ada pesan. Mulai percakapan sekarang.</div>';
            return;
        }

        messagesBoxEl.innerHTML = messages
            .map((message) => {
                const isMe = Number(message.sender_id) === Number(authUserId);
                return `
                    <div class="chat-bubble ${isMe ? 'me' : 'other'}">
                        <div class="mb-1">${escapeHtml(message.message || '')}</div>
                        <div class="chat-time text-end">${formatDateTime(message.created_at)}</div>
                    </div>
                `;
            })
            .join('');

        autoScrollToBottom();
    }

    function autoScrollToBottom() {
        messagesBoxEl.scrollTop = messagesBoxEl.scrollHeight;
    }

    async function loadAuthUser() {
        const response = await apiRequest('/user');
        authUserId = response?.data?.id || null;
    }

    async function openConversation(userId) {
        selectedUserId = Number(userId);
        if (!selectedUserId) return;

        hideError();
        ensureConversation(selectedUserId);
        renderConversations();

        chatTitleEl.textContent = `Chat dengan User #${selectedUserId}`;
        chatSubtitleEl.textContent = 'Memuat riwayat pesan...';
        setMessagesLoading();

        try {
            const response = await apiRequest(`/chats/${selectedUserId}`);
            const messages = Array.isArray(response?.data?.data) ? response.data.data : [];

            const partnerName = messages.length
                ? (messages[0].sender_id === selectedUserId ? messages[0]?.sender?.name : messages[0]?.receiver?.name)
                : null;

            if (partnerName) {
                chatTitleEl.textContent = `Chat dengan ${partnerName}`;
            }

            chatSubtitleEl.textContent = `User ID: ${selectedUserId}`;
            renderMessages(messages);

            if (messages.length) {
                const last = messages[messages.length - 1];
                const contactName = Number(last.sender_id) === selectedUserId ? last.sender?.name : last.receiver?.name;
                updateConversationPreview(selectedUserId, last.message, last.created_at, contactName || partnerName || null);
                renderConversations();
            }
        } catch (error) {
            showError(error.message);
            messagesBoxEl.innerHTML = '<div class="text-danger text-center mt-5">Gagal memuat pesan.</div>';
        }
    }

    async function sendMessage(text) {
        if (!selectedUserId) {
            showError('Pilih conversation terlebih dahulu.');
            return;
        }

        sendBtnEl.disabled = true;
        sendBtnEl.textContent = 'Mengirim...';
        hideError();

        try {
            await apiRequest('/chats', 'POST', {
                receiver_id: selectedUserId,
                message: text,
            });

            messageInputEl.value = '';
            await openConversation(selectedUserId);
        } catch (error) {
            showError(error.message);
        } finally {
            sendBtnEl.disabled = false;
            sendBtnEl.textContent = 'Kirim';
        }
    }

    openConversationBtn.addEventListener('click', () => {
        const userId = Number(receiverIdInputEl.value);
        if (!userId || userId < 1) {
            showError('Masukkan user_id yang valid.');
            return;
        }
        openConversation(userId);
    });

    conversationListEl.addEventListener('click', (event) => {
        const item = event.target.closest('[data-user-id]');
        if (!item) return;
        const userId = Number(item.getAttribute('data-user-id'));
        openConversation(userId);
    });

    sendMessageFormEl.addEventListener('submit', (event) => {
        event.preventDefault();
        const message = messageInputEl.value.trim();
        if (!message) {
            showError('Pesan tidak boleh kosong.');
            return;
        }
        sendMessage(message);
    });

    reloadChatBtnEl.addEventListener('click', () => {
        if (!selectedUserId) {
            showError('Pilih conversation terlebih dahulu.');
            return;
        }
        openConversation(selectedUserId);
    });

    async function init() {
        renderConversations();
        try {
            await loadAuthUser();
        } catch (error) {
            showError(error.message);
        }
    }

    init();
})();
