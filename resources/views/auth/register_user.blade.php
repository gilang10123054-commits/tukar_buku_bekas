  <!DOCTYPE html>
  <html lang="en">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Register</title>
      @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body>
      <div class="bg-slate-900 md:h-screen">
        <div class="grid md:grid-cols-2 items-center gap-8 h-full">
          <div class="max-md:order-1 p-4">
            <img src="{{ asset('img/buku.jpg') }}" class="lg:max-w-[80%] w-full h-full object-contain block mx-auto" alt="register-image" />
          </div>
          <div class="flex items-center md:p-8 p-6 bg-white md:rounded-tl-[55px] md:rounded-bl-[55px] h-full">
            <form class="max-w-lg w-full mx-auto"
                  action="{{ route('register_user_post') }}"
                  method="POST"> <!-- FIXED -->
                @csrf <!-- FIXED -->

                <div class="mb-12">
                    <h3 class="text-slate-900 text-4xl font-bold">Register</h3>
                    <p class="text-slate-600 text-sm mt-6">
                        Already have an account?
                        <a href="{{ route('login_user') }}" 
                           class="text-blue-600 font-medium hover:underline ml-1 whitespace-nowrap">
                           Sign in here
                        </a>
                    </p>
                </div>

                <div class="space-y-8">

                    <!-- FULL NAME -->
                    <div>
                        <label class="text-slate-900 text-xs font-medium block mb-2">Full Name</label>
                        <div class="relative flex items-center">
                            <input name="name" type="text" required
                                value="{{ old('name') }}"
                                class="w-full text-sm border-b border-slate-300 
                                       focus:border-slate-800 pl-2 pr-8 py-3 outline-none"
                                placeholder="Enter full name" />
                        </div>
                        @error('name')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="text-slate-900 text-xs font-medium block mb-2">Email</label>
                        <div class="relative flex items-center">
                            <input name="email" type="email" required
                                value="{{ old('email') }}"
                                class="w-full text-sm border-b border-slate-300 
                                       focus:border-slate-800 pl-2 pr-8 py-3 outline-none"
                                placeholder="Enter email" />
                        </div>
                        @error('email')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- REGION / CITY -->
                    <div>
                        <label class="text-slate-900 text-xs font-medium block mb-2">Wilayah / Kota</label>
                        <div class="relative">
                            <select name="region" 
                                class="w-full text-sm border-b border-slate-300 
                                       focus:border-slate-800 py-3 outline-none bg-transparent">
                                <option value="" disabled selected>Pilih kota</option>
                                <option value="Jakarta" {{ old('region') == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                                <option value="Bekasi" {{ old('region') == 'Bekasi' ? 'selected' : '' }}>Bekasi</option>
                                <option value="Depok" {{ old('region') == 'Depok' ? 'selected' : '' }}>Depok</option>
                                <option value="Tangerang" {{ old('region') == 'Tangerang' ? 'selected' : '' }}>Tangerang</option>
                                <option value="Bandung" {{ old('region') == 'Bandung' ? 'selected' : '' }}>Bandung</option>
                                <option value="Semarang" {{ old('region') == 'Semarang' ? 'selected' : '' }}>Semarang</option>
                                <option value="Surabaya" {{ old('region') == 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                                <option value="Malang" {{ old('region') == 'Malang' ? 'selected' : '' }}>Malang</option>
                                <option value="Medan" {{ old('region') == 'Medan' ? 'selected' : '' }}>Medan</option>
                                <option value="Palembang" {{ old('region') == 'Palembang' ? 'selected' : '' }}>Palembang</option>
                                <option value="Pekanbaru" {{ old('region') == 'Pekanbaru' ? 'selected' : '' }}>Pekanbaru</option>
                                <option value="Makassar" {{ old('region') == 'Makassar' ? 'selected' : '' }}>Makassar</option>
                                <option value="Denpasar" {{ old('region') == 'Denpasar' ? 'selected' : '' }}>Denpasar</option>
                                <option value="Lombok" {{ old('region') == 'Lombok' ? 'selected' : '' }}>Lombok</option>
                                <option value="Balikpapan" {{ old('region') == 'Balikpapan' ? 'selected' : '' }}>Balikpapan</option>
                                <option value="Samarinda" {{ old('region') == 'Samarinda' ? 'selected' : '' }}>Samarinda</option>
                            </select>
                        </div>
                        @error('region')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label class="text-slate-900 text-xs font-medium block mb-2">Password</label>
                        <div class="relative flex items-center">
                            <input name="password" type="password" required
                                class="w-full text-sm border-b border-slate-300 
                                       focus:border-slate-800 pl-2 pr-8 py-3 outline-none"
                                placeholder="Enter password" />
                        </div>
                        @error('password')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div>
                        <label class="text-slate-900 text-xs font-medium block mb-2">Confirm Password</label>
                        <div class="relative flex items-center">
                            <input name="password_confirmation" type="password" required
                                class="w-full text-sm border-b border-slate-300 
                                       focus:border-slate-800 pl-2 pr-8 py-3 outline-none"
                                placeholder="Confirm password" />
                        </div>
                    </div>
                </div>
                <!-- SUBMIT BUTTON -->
                <div class="mt-12">
                    <button type="submit"
                        class="w-full py-3 px-6 text-sm font-medium cursor-pointer tracking-wider 
                               rounded-full text-white bg-slate-800 hover:bg-slate-900 focus:outline-none">
                        Register
                    </button>

                    
                </div>
                <button type="button" class=" mt-6 w-full flex items-center justify-center gap-4 py-3 px-6 text-sm font-medium cursor-pointer tracking-wider text-slate-900 border border-slate-300 rounded-full bg-slate-50 hover:bg-slate-100 focus:outline-none">
              <svg xmlns="http://www.w3.org/2000/svg" width="20px" class="inline" viewBox="0 0 512 512">
                <path fill="#fbbd00"
                  d="M120 256c0-25.367 6.989-49.13 19.131-69.477v-86.308H52.823C18.568 144.703 0 198.922 0 256s18.568 111.297 52.823 155.785h86.308v-86.308C126.989 305.13 120 281.367 120 256z"
                  data-original="#fbbd00" />
                <path fill="#0f9d58"
                  d="m256 392-60 60 60 60c57.079 0 111.297-18.568 155.785-52.823v-86.216h-86.216C305.044 385.147 281.181 392 256 392z"
                  data-original="#0f9d58" />
                <path fill="#31aa52"
                  d="m139.131 325.477-86.308 86.308a260.085 260.085 0 0 0 22.158 25.235C123.333 485.371 187.62 512 256 512V392c-49.624 0-93.117-26.72-116.869-66.523z"
                  data-original="#31aa52" />
                <path fill="#3c79e6"
                  d="M512 256a258.24 258.24 0 0 0-4.192-46.377l-2.251-12.299H256v120h121.452a135.385 135.385 0 0 1-51.884 55.638l86.216 86.216a260.085 260.085 0 0 0 25.235-22.158C485.371 388.667 512 324.38 512 256z"
                  data-original="#3c79e6" />
                <path fill="#cf2d48"
                  d="m352.167 159.833 10.606 10.606 84.853-84.852-10.606-10.606C388.668 26.629 324.381 0 256 0l-60 60 60 60c36.326 0 70.479 14.146 96.167 39.833z"
                  data-original="#cf2d48" />
                <path fill="#eb4132"
                  d="M256 120V0C187.62 0 123.333 26.629 74.98 74.98a259.849 259.849 0 0 0-22.158 25.235l86.308 86.308C162.883 146.72 206.376 120 256 120z"
                  data-original="#eb4132" />
              </svg>
              Continue with google
            </button>
            <a href="{{ route('index') }}" 
               class="mt-6 inline-block w-full text-center py-3 px-6 text-sm font-medium tracking-wider rounded-full text-slate-800 border border-slate-300 bg-white hover:bg-slate-100 focus:outline-none transition">
              Kembali
            </a>
            </form>
          </div>
        </div>
      </div>
  </body>
  </html>
