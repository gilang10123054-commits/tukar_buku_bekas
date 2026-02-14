@extends('app.app_after')

@section('title', 'Detail Buku')

@section('content')

<!-- HEADER -->
<section class="bg-blue-600 py-16 text-white">
  <div class="max-w-3xl mx-auto px-6 text-center">
    <h1 class="text-4xl font-bold mb-3">Detail Buku</h1>
    <p class="text-blue-100 text-lg">Informasi lengkap buku yang ingin kamu lihat 📚</p>
  </div>
</section>

<!-- DETAIL SECTION -->
<section class="py-16">
  <div class="max-w-6xl mx-auto px-6">

    <div class="bg-white shadow-lg rounded-2xl p-8 border border-slate-200">

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

        <!-- FOTO BUKU -->
        <div class="flex flex-col items-center">

          <!-- GAMBAR ASLI -->
          <img 
            src="{{ asset('storage/' . $book->gambar) }}"
              class="w-full h-48 object-cover" 
              alt="{{ $book->judul }}">

          <!-- USERNAME PENGUNGGAH -->
          <div class="mt-6 text-center space-y-1">

            <p class="text-sm text-slate-500">Diunggah oleh:</p>
            <p class="text-lg font-semibold text-slate-800">
              {{ '@' . $book->user->name }}
            </p>

            <p class="text-sm text-slate-600">
              Wilayah: <span class="font-semibold">{{ $book->kota }}</span>
            </p>

            <p class="text-sm text-slate-600">
              Tanggal Upload: 
              <span class="font-semibold">{{ $book->created_at->format('d M Y') }}</span>
            </p>

            <p class="text-sm font-semibold mt-1
                {{ $book->status == 'tersedia' ? 'text-green-600' : 'text-red-600' }}">
              ● {{ ucfirst($book->status) }}
            </p>

          </div>
        </div>

        <!-- DETAIL BUKU -->
        <div class="md:col-span-2 space-y-4">

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Judul Buku</h2>
            <p class="text-slate-600">{{ $book->judul }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Penulis</h2>
            <p class="text-slate-600">{{ $book->penulis }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Kategori</h2>
            <p class="text-slate-600">{{ $book->kategori }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Kondisi Buku</h2>
            <p class="text-slate-600">{{ $book->kondisi }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Jumlah</h2>
            <p class="text-slate-600">{{ $book->jumlah }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Jenis Transaksi</h2>
            <p class="text-slate-600">{{ $book->tipe }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Deskripsi Buku</h2>
            <p class="text-slate-600 leading-relaxed text-justify">
              {{ $book->deskripsi }}
            </p>
          </div>

          <!-- BUTTON -->
          <div class="pt-4 flex flex-wrap gap-4">

              {{-- ❗ Tampilkan tombol Ajukan Penukaran hanya jika buku ini bukan milik user sendiri --}}
              @if ($book->user_id !== auth()->id())
                  <a href="javascript:void(0)" 
                     onclick="openTradeModal()" 
                     class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full shadow">
                      Ajukan Penukaran
                  </a>
              @endif

              <a href="{{ url()->previous() }}" 
                 class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-full shadow">
                  Kembali
              </a>

              <form action="{{ route('wishlist.add', $book->id) }}" method="POST">
                  @csrf
                  <button class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-full shadow">
                      ★ Favoritkan
                  </button>
              </form>

          </div>


        </div>

      </div>

        <!-- CHAT SECTION -->
        <div class="mt-12 bg-slate-50 p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h2 class="text-2xl font-semibold text-slate-800 mb-4">Chat dengan Pengunggah</h2>
            
            {{-- Tampilkan chat hanya jika buku ini bukan milik pengguna --}}
            @if ($book->user_id !== auth()->id())

                {{-- AREA PESAN --}}

        <div id="chatBox"
            class="h-64 overflow-y-auto p-4 bg-white border rounded-xl space-y-4">

            @forelse($messages as $msg)

                {{-- Pesan user sendiri --}}
                @if($msg->sender_id == Auth::id())
                    <div class="flex justify-end">
                        <div class="bg-blue-600 text-white px-4 py-2 rounded-xl max-w-xs shadow">
                            <p>{{ $msg->message }}</p>

                            <span class="chat-time text-[10px] opacity-80 block mt-1 text-right" data-time="{{ $msg->iso_time }}"></span>

                        </div>
                    </div>

                {{-- Pesan lawan chat --}}
                @else
                    <div class="flex justify-start">
                        <div class="bg-gray-200 text-gray-900 px-4 py-2 rounded-xl max-w-xs shadow">
                            <p>{{ $msg->message }}</p>

                            <span class="chat-time text-[10px] opacity-80 block mt-1 text-right" data-time="{{ $msg->iso_time }}"></span>


                        </div>
                    </div>
                @endif

            @empty
                <p class="text-center text-slate-400">Belum ada pesan.</p>
            @endforelse

        </div>



        {{-- FORM KIRIM PESAN --}}
        @if($chat)
        <form id="detailBookChatForm" 
            action="{{ $chat ? '/user/chat/'.$chat->id.'/send' : '/user/chat/start/'.$book->user_id }}"
            method="POST"
            class="mt-4 flex items-center gap-3">
        
            @csrf
        
            <input 
                id="detailMessageInput"
                type="text"
                name="message"
                placeholder="Tulis pesan..."
                class="w-full border border-slate-300 rounded-full px-4 py-3 focus:ring-2 focus:ring-blue-600 outline-none"
                autocomplete="off"
                required>
        
            <button id="detailSendBtn" type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full shadow">
                Kirim
            </button>
        
        </form>


        @endif

<script>
    window.chatId = {{ $chat->id }};
</script>


    @else
        <p class="text-sm text-slate-500 italic mt-4">
            Kamu tidak bisa mengirim pesan ke buku milikmu sendiri.
        </p>
    @endif
</div>


</div>


    </div>
  </div>
</section>

<!-- MODAL POPUP DENGAN BACKDROP BLUR -->
<div id="tradeModal" class="fixed inset-0 z-50 hidden items-center justify-center 
    bg-white/30 backdrop-blur-sm px-4">
    <div class="bg-white rounded-2xl w-full max-w-lg p-6 relative shadow-lg">
        <!-- Close Button -->
        <button onclick="closeTradeModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
            ✕
        </button>

        <h2 class="text-2xl font-semibold text-slate-800 mb-4">Ajukan Penukaran Buku</h2>
        <p class="text-sm text-slate-600 mb-6">Silakan isi form berikut untuk mengajukan penukaran buku.</p>

        <form action="{{ route('trade.submit', $book->id) }}" method="POST" class="space-y-4">
            @csrf

            <!-- Pilih Buku yang Ditukar -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Buku yang Ditukar</label>
                <select name="buku_pengguna" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Pilih buku kamu...</option>
                    @foreach($userBooks as $userBook)
                        <option value="{{ $userBook->id }}">{{ $userBook->judul }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah</label>
                <input type="number" name="jumlah" min="1" required placeholder="Jumlah yang ingin di tukar"
                    class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <!-- Pesan Tambahan -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pesan untuk Pengunggah</label>
                <textarea name="pesan" rows="4" placeholder="Tulis pesan..." 
                    class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>

            <!-- Lokasi Pertemuan -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi Pertemuan</label>
                <input type="text" name="lokasi" required placeholder="Kota atau lokasi COD"
                    class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <!-- Konfirmasi Persetujuan -->
            <div class="flex items-center gap-2">
                <input type="checkbox" name="konfirmasi" required class="h-4 w-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                <label class="text-sm text-slate-700">Saya setuju untuk menukar buku dengan kondisi sesuai kesepakatan.</label>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeTradeModal()"
                    class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-full shadow">
                    Batal
                </button>

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full shadow">
                    Ajukan Penukaran
                </button>
            </div>
        </form>
    </div>
</div>


<!-- SCRIPT UNTUK MODAL -->
<script>
function openTradeModal() {
    document.getElementById('tradeModal').classList.remove('hidden');
    document.getElementById('tradeModal').classList.add('flex');
}

function closeTradeModal() {
    document.getElementById('tradeModal').classList.remove('flex');
    document.getElementById('tradeModal').classList.add('hidden');
}


// --- CHAT LOGIC ---

document.addEventListener("DOMContentLoaded", function() {
    // FIX: Gunakan ID unik karena chatForm juga ada di sidebar layout
    const chatForm = document.getElementById('detailBookChatForm');
    const chatBox = document.getElementById('chatBox');
    const messageInput = document.getElementById('detailMessageInput');

    if (chatForm) {
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const message = messageInput.value.trim();
            if(!message) return;

            const url = chatForm.getAttribute('action');
            const token = chatForm.querySelector('input[name="_token"]').value;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: message })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    messageInput.value = '';
                    appendMessage(data.message);
                    scrollToBottom();
                }
            })
            .catch(err => console.error(err));
        });
    }

    function appendMessage(msg) {
        const isSender = msg.is_sender || (msg.sender_id == "{{ Auth::id() }}");
        
        const divWrapper = document.createElement('div');
        divWrapper.className = isSender ? 'flex justify-end' : 'flex justify-start';

        const divBubble = document.createElement('div');
        divBubble.className = isSender 
            ? 'bg-blue-600 text-white px-4 py-2 rounded-xl max-w-xs shadow' 
            : 'bg-gray-200 text-gray-900 px-4 py-2 rounded-xl max-w-xs shadow';

        const pText = document.createElement('p');
        pText.textContent = msg.message;

        const spanTime = document.createElement('span');
        spanTime.className = 'chat-time text-[10px] opacity-80 block mt-1 text-right';
        spanTime.textContent = msg.time || 'Baru saja';

        divBubble.appendChild(pText);
        divBubble.appendChild(spanTime);
        divWrapper.appendChild(divBubble);

        chatBox.appendChild(divWrapper);
    }

    function scrollToBottom() {
        if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    }

    scrollToBottom();
});
</script>



@endsection
