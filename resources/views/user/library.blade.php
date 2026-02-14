@extends('app.app_after')

@section('title', 'Buku Saya')

@section('content')

<div class="flex-1 p-6">
    <section class="bg-slate-100 py-14 border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold text-slate-900">Buku Saya</h1>
            <p class="text-slate-600 mt-2">Lihat semua buku yang sudah saya posting 📚✨</p>
        </div>
    </section>

    <div class="max-w-6xl mx-auto mt-10 grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($books as $book)
        <div class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden hover:shadow-lg transition duration-200">
            <img src="{{ $book->gambar ? asset('storage/' . $book->gambar) : 'https://via.placeholder.com/300x400' }}" 
                 class="w-full h-56 object-cover">
            <div class="p-4 flex flex-col gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">{{ $book->judul }}</h2>
                    <p class="text-sm text-slate-500">Penulis: {{ $book->penulis }}</p>
                </div>
                <span class="text-xs w-fit px-3 py-1 bg-green-100 text-green-700 rounded-full">Kondisi: {{ $book->kondisi }}</span>
                <span class="text-xs w-fit px-3 py-1 bg-blue-100 text-blue-700 rounded-full">Status: {{ $book->status }}</span>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mt-2">
                    <a href="{{ route('detail_book_me', $book->id) }}" class="w-full px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 text-center">Detail</a>
                    <a href="{{ route('edit_book_me', $book->id) }}" class="w-full px-3 py-2 bg-yellow-500 text-white rounded-lg text-sm hover:bg-yellow-600 text-center">Edit</a>
                    <form action="{{ route('delete_book_me', $book->id) }}" method="POST" class="inline-block w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">Hapus</button>
                    </form>
                    <button 
                        class="w-full px-3 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 chat-btn"
                        data-book-id="{{ $book->id }}"
                        data-book-title="{{ $book->judul }}"
                    >Chat</button>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center col-span-3 text-slate-500">Belum ada buku yang diupload.</p>
        @endforelse
    </div>
</div>

<!-- CHAT SIDEBAR -->
<div id="chatSidebar" class="fixed top-0 right-0 h-full w-96 bg-white shadow-xl transform translate-x-full transition-transform duration-300 flex flex-col z-50">

    <!-- HEADER -->
    <div class="p-4 border-b border-slate-200 flex justify-between items-center">
        <h2 id="chatSidebarHeader" class="text-lg font-semibold text-slate-800">Daftar Chat</h2>
        <button onclick="toggleChatSidebar()" class="text-xl text-slate-600 hover:text-red-500">&times;</button>
    </div>

    <!-- LIST CHAT -->
    <div class="flex-1 overflow-y-auto bg-slate-50 p-2 space-y-2" id="chatList">
        <!-- Chat items akan di-load sesuai buku -->
    </div>

    <!-- CHAT ROOM -->
    <div id="chatRoom" class="hidden flex-1 flex flex-col border-t border-slate-200">
        <div class="p-3 border-b border-slate-200 flex justify-between items-center">
            <h3 id="chatRoomHeader" class="text-slate-800 font-semibold">Chat Room</h3>
            <button onclick="closeChatRoom()" class="text-slate-600 hover:text-red-500">&times;</button>
        </div>
        <div id="chatMessages" class="flex-1 p-4 overflow-y-auto bg-slate-50 space-y-3"></div>
        <div class="p-3 border-t border-slate-200 flex gap-2">
            <input id="chatInput" type="text" placeholder="Tulis pesan..." class="flex-1 px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            <button id="sendButton" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Kirim</button>
        </div>
    </div>

</div>

<script>
function toggleChatSidebar() {
    const sidebar = document.getElementById("chatSidebar");
    sidebar.classList.toggle("translate-x-full");
}

function openChatRoom(name, preview = "") {
    document.getElementById("chatList").classList.add("hidden");
    document.getElementById("chatRoom").classList.remove("hidden");
    document.getElementById("chatRoomHeader").innerText = name;

    const chatMessages = document.getElementById("chatMessages");
    chatMessages.innerHTML = preview ? `
        <div class="flex justify-start mb-2">
            <div class="bg-white max-w-[80%] p-3 rounded-xl shadow text-sm">
                ${preview}
            </div>
        </div>
    ` : '';
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function closeChatRoom() {
    document.getElementById("chatRoom").classList.add("hidden");
    document.getElementById("chatList").classList.remove("hidden");
}

function sendChat() {
    const input = document.getElementById("chatInput");
    const message = input.value.trim();
    if (!message) return;

    const chatMessages = document.getElementById("chatMessages");
    const bubble = document.createElement("div");
    bubble.className = "bg-blue-600 text-white max-w-[80%] ml-auto rounded-xl px-4 py-2 mb-2 text-sm";
    bubble.innerText = message;
    chatMessages.appendChild(bubble);
    chatMessages.scrollTop = chatMessages.scrollHeight;
    input.value = "";
}

window.toggleChatSidebar = toggleChatSidebar;
window.openChatRoom = openChatRoom;
window.closeChatRoom = closeChatRoom;
window.sendChat = sendChat;

document.addEventListener("DOMContentLoaded", () => {
    const chatBtns = document.querySelectorAll(".chat-btn");

    // klik tombol Chat pada buku
    chatBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            const bookId = btn.dataset.bookId;
            const bookTitle = btn.dataset.bookTitle;

            toggleChatSidebar();
            document.getElementById("chatSidebarHeader").innerText = `Chat - ${bookTitle}`;

            // Load chat list untuk buku (simulasi)
            const chatList = document.getElementById("chatList");
            chatList.innerHTML = `
                <div class="cursor-pointer p-3 rounded-lg hover:bg-white flex items-center gap-3 shadow-sm chat-item">
                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">U</div>
                    <div class="flex-1">
                        <p class="font-semibold text-slate-800">User 1 <span class="text-xs text-green-500 ml-1">●</span></p>
                        <p class="text-sm text-slate-500 truncate">Halo, buku ini masih ada?</p>
                    </div>
                    <span class="text-xs text-slate-400">09:30</span>
                </div>
            `;
        });
    });

    // Event delegation untuk chat-item
    document.getElementById("chatList").addEventListener("click", function(e) {
        const chatItem = e.target.closest(".chat-item");
        if (!chatItem) return;

        const userName = chatItem.querySelector(".font-semibold").innerText.trim();
        const preview = chatItem.querySelector(".text-sm").innerText.trim();
        openChatRoom(userName, preview);
    });

    // Enter key untuk kirim
    document.getElementById("chatInput").addEventListener("keypress", e => {
        if (e.key === "Enter") {
            sendChat();
            e.preventDefault();
        }
    });

    // Tombol kirim
    document.getElementById("sendButton").addEventListener("click", sendChat);
});
</script>

@endsection
