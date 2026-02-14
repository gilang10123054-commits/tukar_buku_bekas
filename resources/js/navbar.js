// === Navbar on small screen size ===
var toggleOpen = document.getElementById('toggleOpen');
var toggleClose = document.getElementById('toggleClose');
var collapseMenu = document.getElementById('collapseMenu');

function handleClick() {
  if (collapseMenu.style.display === 'block') {
    collapseMenu.style.display = 'none';
  } else {
    collapseMenu.style.display = 'block';
  }
}

toggleOpen.addEventListener('click', handleClick);
toggleClose.addEventListener('click', handleClick);

// === Profile dropdown ===
var toggleDropdown = document.getElementById('profile-dropdown-toggle');
var dropdownMenu = document.getElementById('profile-dropdown-menu');

// Pastikan dropdown tertutup saat halaman direfresh
window.addEventListener('DOMContentLoaded', function () {
  dropdownMenu.classList.add('hidden');
});

function handleToggle(event) {
  dropdownMenu.classList.toggle('hidden');
}

// Saat tombol toggle diklik
toggleDropdown.addEventListener('click', function (event) {
  event.stopPropagation();
  handleToggle(event);
});

// Tutup dropdown ketika klik di luar elemen dropdown
document.addEventListener('click', function (event) {
  if (
    !dropdownMenu.classList.contains('hidden') &&
    !dropdownMenu.contains(event.target) &&
    event.target !== toggleDropdown
  ) {
    dropdownMenu.classList.add('hidden');
  }
});

function openSidebar(id) {
    let sidebar = document.getElementById(id);
    if (!sidebar) return;

    sidebar.classList.remove("translate-x-full");
    document.getElementById("sidebarOverlay").classList.remove("hidden");
}

function closeSidebar() {
    let sidebars = document.querySelectorAll(".sidebar");
    sidebars.forEach(sb => sb.classList.add("translate-x-full"));
    document.getElementById("sidebarOverlay").classList.add("hidden");
}

function openChatRoom(id, name, avatar) {
    document.getElementById("chatList").classList.add("hidden");
    document.getElementById("chatRoom").classList.remove("hidden");

    document.getElementById("chatName").innerText = name;
    document.getElementById("chatAvatar").src = avatar;

    document.getElementById("chatBody").innerHTML = "";
}

function backToChatList() {
    document.getElementById("chatRoom").classList.add("hidden");
    document.getElementById("chatList").classList.remove("hidden");
}

function sendChat() {
    let input = document.getElementById("chatInput");
    let message = input.value.trim();
    if (!message) return;

    let chatBody = document.getElementById("chatBody");

    let bubble = document.createElement("div");
    bubble.className = "bg-blue-600 text-white max-w-[80%] ml-auto rounded-xl px-4 py-2";
    bubble.innerText = message;

    chatBody.appendChild(bubble);

    input.value = "";
    chatBody.scrollTop = chatBody.scrollHeight;
}

// 🔥 WAJIB untuk membuat fungsi dapat dipanggil dari HTML
window.openSidebar = openSidebar;
window.closeSidebar = closeSidebar;
window.openChatRoom = openChatRoom;
window.backToChatList = backToChatList;
window.sendChat = sendChat;
