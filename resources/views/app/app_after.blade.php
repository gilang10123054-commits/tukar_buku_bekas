<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nama Website')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <header class="flex flex-col shadow-md bg-white tracking-wide relative z-50">
      <!-- 🧭 NAVBAR UTAMA -->
      <div class="flex flex-wrap items-center justify-between py-3 px-4 sm:px-10 min-h-[70px] w-full">
        <!-- LOGO -->
        <a href="{{ route('user.home') }}">
          <img src="https://readymadeui.com/readymadeui.svg" alt="logo" class="w-36" />
        </a>

        <!-- MENU -->
        <div id="collapseMenu"
          class="max-lg:hidden lg:!block max-lg:before:fixed max-lg:before:bg-black max-lg:before:opacity-40 max-lg:before:inset-0 max-lg:before:z-50">
          <button id="toggleClose"
            class="lg:hidden fixed top-2 right-4 z-[100] rounded-full bg-white w-9 h-9 flex items-center justify-center border border-gray-200 cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-black" viewBox="0 0 320.591 320.591">
              <path
                d="M30.391 318.583a30.37 30.37 0 0 1-21.56-7.288c-11.774-11.844-11.774-30.973 0-42.817L266.643 10.665c12.246-11.459 31.462-10.822 42.921 1.424 10.362 11.074 10.966 28.095 1.414 39.875L51.647 311.295a30.366 30.366 0 0 1-21.256 7.288z"></path>
              <path
                d="M287.9 318.583a30.37 30.37 0 0 1-21.257-8.806L8.83 51.963C-2.078 39.225-.595 20.055 12.143 9.146c11.369-9.736 28.136-9.736 39.504 0l259.331 257.813c12.243 11.462 12.876 30.679 1.414 42.922-.456.487-.927.958-1.414 1.414a30.368 30.368 0 0 1-23.078 7.288z"></path>
            </svg>
          </button>

          <ul
            class="lg:flex lg:gap-x-10 max-lg:space-y-3 max-lg:fixed max-lg:bg-white max-lg:w-2/3 max-lg:min-w-[300px] max-lg:top-0 max-lg:left-0 max-lg:p-4 max-lg:h-full max-lg:shadow-md max-lg:overflow-auto z-50">
            <li class="mb-6 hidden max-lg:block">
              <a href="javascript:void(0)">
                <img src="https://readymadeui.com/readymadeui.svg" alt="logo" class="w-36" />
              </a>
            </li>
            <li class="max-lg:border-b max-lg:py-3"><a href="{{ route('user.home') }}" class="text-slate-900 block text-[15px] font-medium relative px-1 after:absolute after:bg-gray-500 after:w-0 hover:after:w-full hover:after:h-[3px] after:block after:-bottom-2 after:left-0 after:transition-all after:duration-300">
                Beranda</a></li>
            <li class="max-lg:border-b max-lg:py-3"><a href="{{ route('explore') }}" class="text-slate-900 block text-[15px] font-medium relative px-1 after:absolute after:bg-gray-500 after:w-0 hover:after:w-full hover:after:h-[3px] after:block after:-bottom-2 after:left-0 after:transition-all after:duration-300">
                Jelajahi Buku</a></li>
            <li class="max-lg:border-b max-lg:py-3"><a href="{{ route('swap') }}" class="text-slate-900 block text-[15px] font-medium relative px-1 after:absolute after:bg-gray-500 after:w-0 hover:after:w-full hover:after:h-[3px] after:block after:-bottom-2 after:left-0 after:transition-all after:duration-300">
                Tukar Buku</a></li>
            <li class="max-lg:border-b max-lg:py-3"><a href="{{ route('trade.history') }}" class="text-slate-900 block text-[15px] font-medium relative px-1 after:absolute after:bg-gray-500 after:w-0 hover:after:w-full hover:after:h-[3px] after:block after:-bottom-2 after:left-0 after:transition-all after:duration-300">
                Riwayat Tukar</a></li>
            <li class="max-lg:border-b max-lg:py-3"><a href="{{ route('tentang_kami2') }}" class="text-slate-900 block text-[15px] font-medium relative px-1 after:absolute after:bg-gray-500 after:w-0 hover:after:w-full hover:after:h-[3px] after:block after:-bottom-2 after:left-0 after:transition-all after:duration-300">
                Tentang Kami</a></li>
            <li class="max-lg:border-b max-lg:py-3"><a href="{{ route('help') }}" class="text-slate-900 block text-[15px] font-medium relative px-1 after:absolute after:bg-gray-500 after:w-0 hover:after:w-full hover:after:h-[3px] after:block after:-bottom-2 after:left-0 after:transition-all after:duration-300">
                Bantuan</a></li>
          </ul>
        </div>

        <!-- IKON PROFIL + LOGIN -->
        <div class="flex items-center max-sm:ml-auto space-x-4">
          <!-- 🔘 Profil Dropdown -->
          <ul class="flex space-x-4">
            <li id="profile-dropdown-toggle"
              class="relative px-1 after:absolute after:bg-gray-500 after:w-0 hover:after:w-full hover:after:h-[3px] after:block after:-bottom-2 after:left-0 after:transition-all after:duration-300">
          
              <!-- ICON -->
              <div class="flex flex-col justify-center items-center cursor-pointer select-none">
                  <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 512 512">
                      <path
                          d="M337.711 241.3a16 16 0 0 0-11.461 3.988c-18.739 16.561-43.688 25.682-70.25 25.682s-51.511-9.121-70.25-25.683a16.007 16.007 0 0 0-11.461-3.988c-78.926 4.274-140.752 63.672-140.752 135.224v107.152C33.537 499.293 46.9 512 63.332 512h385.336c16.429 0 29.8-12.707 29.8-28.325V376.523c-.005-71.552-61.831-130.95-140.757-135.223zM446.463 480H65.537V376.523c0-52.739 45.359-96.888 104.351-102.8C193.75 292.63 224.055 302.97 256 302.97s62.25-10.34 86.112-29.245c58.992 5.91 104.351 50.059 104.351 102.8zM256 234.375a117.188 117.188 0 1 0-117.188-117.187A117.32 117.32 0 0 0 256 234.375zM256 32a85.188 85.188 0 1 1-85.188 85.188A85.284 85.284 0 0 1 256 32z" />
                  </svg>
                  <span class="text-xs font-medium mt-1">Profile</span>
              </div>
          
              <!-- DROPDOWN -->
              <div id="profile-dropdown-menu"
                  class="hidden bg-white z-20 shadow-xl py-6 px-6 rounded-lg w-[320px] max-sm:w-[250px] absolute right-0 top-14 transition-all duration-200">
          
                  <!-- USER INFO -->
                  <div class="flex items-center gap-3">
                      <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
                          @if(Auth::user()->profile_photo_url)
                              <img src="{{ Auth::user()->profile_photo_url }}" 
                                   alt="Profile Photo"
                                   class="w-full h-full object-cover">
                          @else
                              <span class="text-lg font-semibold text-gray-600">
                                  {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                              </span>
                          @endif
                      </div>

          
                      <div>
                          <h6 class="font-semibold text-sm">{{ Auth::user()->name }}</h6>
                          <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                      </div>
                  </div>
          
                  <!-- LOGOUT BUTTON -->
                  <form action="{{ route('logout') }}" id="logoutForm" method="POST">
                      @csrf
                      <button type="button" id="logoutButton"
                          class="w-full bg-transparent border border-gray-300 hover:border-red-500 px-4 py-2 mt-4 text-sm text-red-600 font-semibold rounded-md transition cursor-pointer">
                          LOG OUT
                      </button>
                      <script>
                          document.getElementById('logoutButton').addEventListener('click', function () {
                              if (confirm("Anda yakin ingin keluar?")) {
                                  document.getElementById('logoutForm').submit();
                              }
                          });
                      </script>
                  </form>
                        
                  <hr class="border-b-0 my-4 border-gray-300" />
                        
                  <!-- MENU 1 -->
                  <ul class="space-y-1.5">
                      <li><a href="{{ route('order') }}" class="text-sm text-slate-600 hover:text-gray-900">Pertukaran Buku Saya</a></li>
                      <li><a href="{{ route('info_user') }}" class="text-sm text-slate-600 hover:text-gray-900">Informasi Akun</a></li>
                      <li><a href="{{ route('tentang_kami2') }}" class="text-sm text-slate-600 hover:text-gray-900">Tentang Kami</a></li>
                      <li><a href="{{ route('help') }}" class="text-sm text-slate-600 hover:text-gray-900">Bantuan</a></li>
                  </ul>
                        
                  <hr class="border-b-0 my-4 border-gray-300" />
                        
                  <!-- MENU 2 -->
                  <ul class="space-y-1.5">
                      <li><a href="{{ route('library') }}" class="text-sm text-slate-600 hover:text-gray-900">Informasi Buku Saya</a></li>
                      <li><a href="{{ route('explore') }}" class="text-sm text-slate-600 hover:text-gray-900">Jelajahi Buku</a></li>
                      <li><a href="{{ route('swap') }}" class="text-sm text-slate-600 hover:text-gray-900">Tukar Buku</a></li>
                      <li><a href="{{ route('trade.history') }}" class="text-sm text-slate-600 hover:text-gray-900">Riwayat Tukar</a></li>
                  </ul>
              </div>
          </li>
            <li onclick="openSidebar('sidebarWishlist')"
              class="relative px-1 after:absolute after:bg-gray-500 after:w-0 hover:after:w-full hover:after:h-[3px] after:block after:-bottom-2 after:left-0 after:transition-all after:duration-300">
              <div class="flex flex-col justify-center items-center cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="25px" height="25px" viewBox="0 0 64 64">
                  <path
                    d="M45.5 4A18.53 18.53 0 0 0 32 9.86 18.5 18.5 0 0 0 0 22.5C0 40.92 29.71 59 31 59.71a2 2 0 0 0 2.06 0C34.29 59 64 40.92 64 22.5A18.52 18.52 0 0 0 45.5 4ZM32 55.64C26.83 52.34 4 36.92 4 22.5a14.5 14.5 0 0 1 26.36-8.33 2 2 0 0 0 3.27 0A14.5 14.5 0 0 1 60 22.5c0 14.41-22.83 29.83-28 33.14Z"
                    data-original="#000000"></path>
                </svg>
                <span class="text-xs font-medium mt-1">Wishlist</span>
              </div>
            </li>
            <li onclick="openSidebar('sidebarChat')"
              class="relative px-1 after:absolute after:bg-gray-500 after:w-0 hover:after:w-full hover:after:h-[3px] after:block after:-bottom-2 after:left-0 after:transition-all after:duration-300">
              <div class="flex flex-col justify-center items-center cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="25px" height="25px" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M2 3a1 1 0 0 0-1 1v13a1 1 0 0 0 1 1h3v3.586a1 1 0 0 0 1.707.707L11 18h11a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H2zm1 2h18v11H10.586L7 19.586V16H3V5z"/>
                </svg>

                <span class="text-xs font-medium mt-1">Chat</span>
              </div>
            </li>
          </ul>

          <!-- Menu Mobile -->
          <button id="toggleOpen" class="lg:hidden ml-3 cursor-pointer">
            <svg class="w-7 h-7" fill="#000" viewBox="0 0 20 20"
              xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd"
                d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                clip-rule="evenodd"></path>
            </svg>
          </button>
        </div>
      </div>

      <!-- 🔍 SEARCH BAR -->
      <form method="GET" action="{{ route('explore') }}"> 
        <div class="border-t border-gray-200 py-3 px-4 sm:px-10 bg-gray-50">
          <div class="max-w-2xl mx-auto flex items-center space-x-2">
            <input type="text" placeholder="Cari Judul Buku, Kategori Atau Penulis..." name="search"
              value="{{ request('search') }}"
              class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:border-black text-sm" />
            <button
              class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 transition text-sm">Cari</button>
          </div>
        </div>
      </form> 
    </header>
    
    <!-- OVERLAY -->
    <div id="sidebarOverlay"
         class="hidden fixed inset-0 bg-black/20 backdrop-blur-sm z-40"
         onclick="closeSidebar()"></div>

    <!-- ============================ -->
    <!-- SIDEBAR WISHLIST -->
    <!-- ============================ -->
    <div id="sidebarWishlist"
         class="sidebar fixed top-0 right-0 h-full w-80 bg-white shadow-xl z-50 translate-x-full transition-transform duration-300">

        <div class="flex items-center justify-between p-4 border-b">
            <h2 class="text-xl font-semibold">Wishlist</h2>
            <button onclick="closeSidebar()" class="text-gray-600 hover:text-gray-900 text-xl cursor-pointer">&times;</button>
        </div>

        <div class="p-4 space-y-4">

        @forelse($wishlistItems as $item)
        <a href="{{ route('detail_book', $item->book->id) }}">
            <div class="flex items-start gap-3 p-3 mb-4 bg-slate-100 rounded-xl shadow-sm 
                        transition-all duration-200 hover:bg-white hover:shadow-md hover:scale-[1.02] cursor-pointer">

                <img src="{{ asset('storage/' . $item->book->gambar) }}" 
                     class="w-16 h-20 rounded-lg object-cover">

                <div class="flex-1">
                    <h3 class="font-semibold text-slate-800">{{ $item->book->judul }}</h3>
                    <p class="text-sm text-slate-500">{{ $item->book->kategori }}</p>

                    <span class="inline-block mt-1 px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-600">
                        {{ ucfirst($item->book->status) }}
                    </span>

                    <form action="{{ route('wishlist.remove', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="mt-2 text-red-500 text-sm hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        </a>
        @empty
            <p class="text-sm text-slate-500">Wishlist masih kosong.</p>
        @endforelse

    </div>

</div>

<!-- ============================ -->
<!-- SIDEBAR CHAT -->
<!-- ============================ -->
<div id="sidebarChat" 
     class="sidebar fixed top-0 right-0 h-full w-80 max-w-full bg-white shadow-xl z-50 translate-x-full transition-transform duration-300 flex flex-col">

    <!-- HEADER SIDEBAR -->
    <div class="flex items-center justify-between p-4 border-b">
        <h2 class="text-xl font-semibold">Chat</h2>
        <button onclick="closeSidebar()" class="text-gray-600 hover:text-gray-900 text-xl cursor-pointer">&times;</button>
    </div>

    <!-- LIST CHAT -->
    <div id="chatList" class="p-4 space-y-4"></div>

<div id="chatRoom" class="hidden h-full flex flex-col bg-white">

    <!-- HEADER -->
    <div class="flex items-center gap-4 p-4 border-b bg-white sticky top-0 z-20 shadow-sm">
        <button onclick="backToChatList()" class="text-xl text-slate-600 hover:text-slate-800">&larr;</button>

        <img id="chatAvatar" src="" class="w-10 h-10 rounded-full object-cover border shadow-sm">

        <div class="flex flex-col">
            <h3 id="chatName" class="font-semibold text-slate-900 text-sm"></h3>
            <span id="chatStatus" class="text-xs text-green-600">Online</span>
        </div>
    </div>

    <!-- CHAT AREA (ini yang scroll, bukan sidebar) -->
    <div id="chatBody"
         class="flex-1 overflow-y-auto p-3 space-y-3 bg-slate-50">
    </div>

    <!-- FORM (selalu fix di bawah sidebar) -->
    <form id="chatForm" method="POST" onsubmit="return false;"
          class="shrink-0 border-t bg-white">

        <div class="p-3 flex items-center gap-2">
            
            <input id="messageInput"
                class="flex-1 border rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-300"
                placeholder="Tulis pesan...">

            <button id="sendBtn" 
                class="bg-blue-600 text-white px-4 py-2 text-sm rounded-xl hover:bg-blue-700 shadow-sm">
                Kirim
            </button>

        </div>
    </form>
</div>


</div>

    <main>
        @yield('content')
    </main>

    <!-- FOOTER START -->
    <footer class="bg-gray-900 pt-12 pb-8 px-10 tracking-wide">
      <div class="max-w-screen-xl mx-auto">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
          <div class="lg:flex lg:items-center">
            <a href="#">
              <img src="https://readymadeui.com/readymadeui-light.svg" alt="logo" class="w-48" />
            </a>
          </div>

          <div class="lg:flex lg:items-center">
            <ul class="flex space-x-6">
            <li>
              <a href='javascript:void(0)'>
                <svg xmlns="http://www.w3.org/2000/svg" class="fill-blue-600 w-8 h-8" viewBox="0 0 49.652 49.652">
                  <path d="M24.826 0C11.137 0 0 11.137 0 24.826c0 13.688 11.137 24.826 24.826 24.826 13.688 0 24.826-11.138 24.826-24.826C49.652 11.137 38.516 0 24.826 0zM31 25.7h-4.039v14.396h-5.985V25.7h-2.845v-5.088h2.845v-3.291c0-2.357 1.12-6.04 6.04-6.04l4.435.017v4.939h-3.219c-.524 0-1.269.262-1.269 1.386v2.99h4.56z" data-original="#000000" />
                </svg>
              </a>
            </li>
            <li>
              <a href='javascript:void(0)'>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 112.196 112.196">
                  <circle cx="56.098" cy="56.097" r="56.098" fill="#007ab9" data-original="#007ab9" />
                  <path fill="#fff" d="M89.616 60.611v23.128H76.207V62.161c0-5.418-1.936-9.118-6.791-9.118-3.705 0-5.906 2.491-6.878 4.903-.353.862-.444 2.059-.444 3.268v22.524h-13.41s.18-36.546 0-40.329h13.411v5.715c-.027.045-.065.089-.089.132h.089v-.132c1.782-2.742 4.96-6.662 12.085-6.662 8.822 0 15.436 5.764 15.436 18.149zm-54.96-36.642c-4.587 0-7.588 3.011-7.588 6.967 0 3.872 2.914 6.97 7.412 6.97h.087c4.677 0 7.585-3.098 7.585-6.97-.089-3.956-2.908-6.967-7.496-6.967zm-6.791 59.77H41.27v-40.33H27.865v40.33z" data-original="#f1f2f2" />
                </svg>
              </a>
            </li>
            <li>
              <a href="{{ route('user.home') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 152 152">
                  <linearGradient id="a" x1="22.26" x2="129.74" y1="22.26" y2="129.74" gradientUnits="userSpaceOnUse">
                    <stop offset="0" stop-color="#fae100" />
                    <stop offset=".15" stop-color="#fcb720" />
                    <stop offset=".3" stop-color="#ff7950" />
                    <stop offset=".5" stop-color="#ff1c74" />
                    <stop offset="1" stop-color="#6c1cd1" />
                  </linearGradient>
                  <g data-name="Layer 2">
                    <g data-name="03.Instagram">
                      <rect width="152" height="152" fill="url(#a)" data-original="url(#a)" rx="76" />
                      <g fill="#fff">
                        <path fill="#ffffff10" d="M133.2 26c-11.08 20.34-26.75 41.32-46.33 60.9S46.31 122.12 26 133.2q-1.91-1.66-3.71-3.46A76 76 0 1 1 129.74 22.26q1.8 1.8 3.46 3.74z" data-original="#ffffff10" />
                        <path d="M94 36H58a22 22 0 0 0-22 22v36a22 22 0 0 0 22 22h36a22 22 0 0 0 22-22V58a22 22 0 0 0-22-22zm15 54.84A18.16 18.16 0 0 1 90.84 109H61.16A18.16 18.16 0 0 1 43 90.84V61.16A18.16 18.16 0 0 1 61.16 43h29.68A18.16 18.16 0 0 1 109 61.16z" data-original="#ffffff" />
                        <path d="m90.59 61.56-.19-.19-.16-.16A20.16 20.16 0 0 0 76 55.33 20.52 20.52 0 0 0 55.62 76a20.75 20.75 0 0 0 6 14.61 20.19 20.19 0 0 0 14.42 6 20.73 20.73 0 0 0 14.55-35.05zM76 89.56A13.56 13.56 0 1 1 89.37 76 13.46 13.46 0 0 1 76 89.56zm26.43-35.18a4.88 4.88 0 0 1-4.85 4.92 4.81 4.81 0 0 1-3.42-1.43 4.93 4.93 0 0 1 3.43-8.39 4.82 4.82 0 0 1 3.09 1.12l.1.1a3.05 3.05 0 0 1 .44.44l.11.12a4.92 4.92 0 0 1 1.1 3.12z" data-original="#ffffff" />
                      </g>
                    </g>
                  </g>
                </svg>
              </a>
            </li>
          </ul>
          </div>

          <div>
            <h4 class="text-base mb-4 text-white">Useful links</h4>
            <ul class="space-y-4">
              <li>
                <a href="javascript:void(0)" class="text-slate-400 hover:text-white text-sm">Jelajahi Buku</a>
              </li>
              <li>
                <a href="javascript:void(0)" class="text-slate-400 hover:text-white text-sm">Tukar Buku</a>
              </li>
              <li>
                <a href="javascript:void(0)" class="text-slate-400 hover:text-white text-sm">Riwayat Buku</a>
              </li>
              <li>
                <a href="javascript:void(0)" class="text-slate-400 hover:text-white text-sm">Tentang Kami</a>
              </li>
              <li>
                <a href="javascript:void(0)" class="text-slate-400 hover:text-white text-sm">Bantuan</a>
              </li>
            </ul>
          </div>

          <div>
            <h4 class="text-base mb-4 text-white">Information</h4>
            <ul class="space-y-4">
              <li>
                <a href="{{ route('term_condition2') }}" class="text-slate-400 hover:text-white text-sm">Terms &amp; Conditions</a>
              </li>
              <li>
                <a href="{{ route('privacy_policy2') }}" class="text-slate-400 hover:text-white text-sm">Privacy Policy</a>
              </li>
            </ul>
          </div>
        </div>

        <p class="text-slate-400 text-sm mt-10">© Unikom. All rights reserved.
        </p>
      </div>
    </footer>
    <!-- FOOTER END -->

    @if (session('success') || session('info'))
        <div id="popupAlert" 
             class="fixed top-6 right-6 z-50 px-5 py-4 rounded-xl shadow-lg transition-opacity duration-500 opacity-100
             {{ session('success') ? 'bg-green-100 border border-green-300 text-green-700' : 'bg-yellow-100 border border-yellow-300 text-yellow-700' }}">
                    
            {{ session('success') ?? session('info') }}
        </div>
                    
        <script>
            setTimeout(() => {
                const el = document.getElementById("popupAlert");
                if (el) {
                    el.classList.add("opacity-0");
                    setTimeout(() => el.remove(), 500);
                }
            }, 3000);
        </script>
    @endif
</body>
</html>