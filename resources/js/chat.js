document.addEventListener("DOMContentLoaded", function () {

    const sendBtn = document.getElementById("sendBtn");
    const input = document.getElementById("messageInput");
    const chatBox = document.getElementById("chatBody"); // sesuaikan dengan id di HTML
    const form = document.getElementById("chatForm");
    const chatList = document.getElementById("chatList"); 
    const chatRoom = document.getElementById("chatRoom"); 
    const chatName = document.getElementById("chatName"); // pastikan ada di HTML
    const chatAvatar = document.getElementById("chatAvatar"); // pastikan ada di HTML

    if (!sendBtn || !input || !chatBox || !form) return;

    console.log("chat.js loaded");

    // format chat time
    document.querySelectorAll(".chat-time").forEach(el => {
        const iso = el.dataset.time;
        el.textContent = iso ? formatLocalTime(iso) : "-";
    });

    // ================================
    // Fungsi send chat
    // ================================
    async function sendChat(e) {
    // pastikan tidak redirect
    if (e && typeof e.preventDefault === "function") {
        e.preventDefault();
    }

    // hentikan pengiriman default sebagai jaga-jaga
    // terutama saat event tidak dikirim dari form
    if (window.event) window.event.preventDefault?.();

    let message = input.value.trim();
    if (!message) return;

    try {
        const response = await fetch(form.action, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector("meta[name=csrf-token]").content
            },
            body: JSON.stringify({ message })
        });

        const data = await response.json();

        // jika ini first time chat -> update endpoint POST
        if (data.chat_id && form.action.includes("/start/")) {
            form.action = `/user/chat/${data.chat_id}/send`;
        }

        // tampilkan pesan di UI
        appendMessage(
            data.message.message,
            true,
            data.message.time
        );

        input.value = "";
        scrollToBottom();

    } catch (err) {
        console.error("Failed to send chat:", err);
    }
}


    // ======================================
    // ❌ DUPLIKAT & ERROR DIHAPUS
    // ======================================

    // submit form NO REDIRECT
    form.addEventListener("submit", function (e) {
        sendChat(e);
    });

    // Enter langsung kirim NO REDIRECT
    input.addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
            sendChat(e);
        }
    });


    // ================================
    // Fungsi format waktu
    // ================================
    function formatLocalTime(isoStr) {
        let date = new Date(isoStr);
        if (isNaN(date)) return "-";
        return date.toLocaleString("id-ID", {
            hour: "2-digit",
            minute: "2-digit",
            day: "2-digit",
            month: "short",
            year: "numeric"
        });
    }

    // ================================
    // Load chat list
    // ================================
    async function loadChatList() {
    if (!chatList) return;

    try {
        const res = await fetch('/user/chat/history-list');
        const chats = await res.json();
        chatList.innerHTML = '';

        chats.forEach(chat => {
            const chatItem = document.createElement('div');
            chatItem.className = "flex items-center gap-4 p-4 rounded-2xl bg-white shadow-sm border hover:bg-slate-50 cursor-pointer transition";
            chatItem.innerHTML = `
                <img src="${chat.avatar}" class="w-12 h-12 rounded-full shadow object-cover">
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-slate-800 text-sm sm:text-base">${chat.name}</h3>
                    <p class="text-sm text-slate-500 truncate">${chat.last_message}</p>
                </div>
                <span class="text-xs text-slate-400 whitespace-nowrap">${chat.time}</span>
            `;

            // PERBAIKAN: pakai chat.avatar
            chatItem.onclick = () => {
                if (!chat.chat_id) return;
                openChatRoom(chat.other_user, chat.name, chat.avatar, chat.chat_id);
            };

            chatList.appendChild(chatItem);
        });
    } catch (err) {
        console.error("Failed to load chat list:", err);
    }
}


    // ================================
    // Buka chat room
    // ================================
    async function openChatRoom(userId, name, avatar, chatId) {
        const chatRoomEl = document.getElementById("chatRoom");
        const chatBoxEl = document.getElementById("chatBody");
        const chatNameEl = document.getElementById("chatName");
        const chatAvatarEl = document.getElementById("chatAvatar");
        const chatFormEl = document.getElementById("chatForm");
        const chatListEl = document.getElementById("chatList");

        if (!chatRoomEl || !chatBoxEl || !chatNameEl || !chatAvatarEl || !chatFormEl || !chatListEl) return;

        chatListEl.classList.add('hidden');
        chatRoomEl.classList.remove('hidden');

        chatNameEl.textContent = name;
        chatAvatarEl.src = avatar;
        chatBoxEl.innerHTML = '';
        chatFormEl.action = `/user/chat/${chatId}/send`;

        // load riwayat chat
        try {
            // FIX: harus pakai chatId
            const res = await fetch(`/user/chat/history/${chatId}`);
            const data = await res.json();
                    
            console.log("RESULT FROM API:", data);
                    
            const messages = Array.isArray(data) ? data : (data.messages ?? []);
                    
            // jika masih bukan array, hentikan
            if (!Array.isArray(messages)) {
                console.error("CHAT HISTORY IS NOT ARRAY:", messages);
                return;
            }
            
            messages.forEach(msg => {
                appendMessage(
                    msg.message,
                    msg.is_sender,     // INI FIX BUBBLE
                    msg.time
                );

            });
            
            scrollToBottom();

            chatBoxEl.scrollTop = chatBoxEl.scrollHeight;

        } catch (err) {
            console.error("Failed to load chat room:", err);
        }
    }


    // ================================
    // Append message ke chat body
    // ================================
    function appendMessage(message, isMe, time) {
        const wrap = document.createElement("div");

        wrap.classList.add("flex", isMe ? "justify-end" : "justify-start", "mb-2");

        wrap.innerHTML = `
            <div class="max-w-[75%] 
                ${isMe ? 'bg-blue-600 text-white rounded-br-none' : 'bg-gray-200 text-slate-800 rounded-bl-none'} 
                text-sm p-3 rounded-2xl shadow">

                ${message ?? '(pesan kosong)'}

                <div class="text-[10px] opacity-80 mt-1 text-right">
                    ${time ?? ''}
                </div>
            </div>
        `;

        document.getElementById("chatBody").appendChild(wrap);
        document.getElementById("chatBody").scrollTop =
        document.getElementById("chatBody").scrollHeight;

        scrollToBottom();

    }

    function scrollToBottom() {
        const chatBody = document.getElementById("chatBody");
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    


    // ================================ 
    // Kembali ke chat list
    // ================================
    window.backToChatList = function() {
        chatRoom.classList.add('hidden');
        chatList.classList.remove('hidden');
    }

    window.openChatRoom = openChatRoom;
    window.sendChat = sendChat;

    // ================================
    // Load chat list saat DOM siap
    // ================================
    loadChatList();
});
