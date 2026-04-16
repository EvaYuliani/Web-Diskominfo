<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm font-medium text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Dashboard</a>
            <svg class="w-4 h-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-800 font-bold">Pengaturan Akun</span>
        </div>
    </x-slot>

    <div class="py-10 bg-[#F8FAFC] min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                
                <div class="lg:col-span-4 space-y-6">
                    
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group">
                        <div class="h-32 bg-gradient-to-r from-slate-800 to-slate-900 relative">
                            <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
                        </div>
                        
                        <div class="px-6 pb-6 relative text-center">
                            <div class="relative -mt-12 mb-4 inline-block">
                                <div class="h-24 w-24 rounded-2xl bg-white p-1 shadow-lg mx-auto">
                                    <div class="h-full w-full bg-indigo-600 rounded-xl flex items-center justify-center text-3xl font-extrabold text-white uppercase">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                </div>
                            </div>
                            
                            <h2 class="text-xl font-bold text-slate-800 mb-1">{{ $user->name }}</h2>
                            <p class="text-sm text-slate-500 font-medium mb-4">{{ $user->email }}</p>

                            <div class="flex items-center justify-center gap-2 mb-6">
                                <span class="px-3 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold uppercase tracking-wider rounded-full border border-slate-200">
                                    {{ $user->role }}
                                </span>
                                @if($user->is_active)
                                    <span class="px-3 py-1 bg-green-50 text-green-700 text-[10px] font-bold uppercase tracking-wider rounded-full border border-green-200 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Aktif
                                    </span>
                                @endif
                            </div>

                            <div class="border-t border-slate-100 pt-4 space-y-3 text-left">
                                <div class="flex justify-between text-xs">
                                    <span class="text-slate-400 font-semibold uppercase tracking-wide">Terdaftar</span>
                                    <span class="text-slate-700 font-bold font-mono">{{ $user->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between text-xs">
                                    <span class="text-slate-400 font-semibold uppercase tracking-wide">Update Terakhir</span>
                                    <span class="text-slate-700 font-bold">{{ $user->updated_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 rounded-2xl p-5 border border-blue-100 flex gap-4 items-start">
                        <div class="text-blue-500 mt-0.5">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-blue-900 text-sm mb-1">Keamanan Akun</h4>
                            <p class="text-xs text-blue-700 leading-relaxed">
                                Pastikan password Anda kuat dan unik. Jangan bagikan kredensial login kepada siapapun.
                            </p>
                        </div>
                    </div>

                </div>

               
                <div class="lg:col-span-8 space-y-6">

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                            <h3 class="font-bold text-slate-800 text-sm uppercase tracking-wide">Edit Data Diri</h3>
                            <div class="p-1.5 bg-indigo-50 text-indigo-600 rounded-lg">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <form id="form-update-profile" method="post" action="{{ route('profile.update') }}" class="space-y-5">
                                @csrf @method('patch')

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="space-y-1">
                                        <label for="name" class="text-xs font-bold text-slate-500 uppercase ml-1">Nama Lengkap</label>
                                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" 
                                            class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-slate-800 text-sm font-semibold focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:border-transparent transition-all placeholder-slate-400" 
                                            placeholder="Nama Lengkap Anda">
                                        <x-input-error :messages="$errors->get('name')" />
                                    </div>

                                    <div class="space-y-1">
                                        <label for="email" class="text-xs font-bold text-slate-500 uppercase ml-1">Email (Terkunci)</label>
                                        <div class="relative">
                                            {{-- PERBAIKAN: Menambahkan name="email" agar lolos validasi --}}
                                            <input type="email" name="email" value="{{ $user->email }}" readonly 
                                                class="w-full rounded-xl border-slate-200 bg-slate-100 px-4 py-2.5 text-slate-500 text-sm font-medium cursor-not-allowed">
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button type="button" onclick="manualSubmitProfile()" class="px-5 py-2.5 bg-slate-900 text-white font-bold rounded-xl text-xs hover:bg-slate-800 transition shadow-lg shadow-slate-200 flex items-center gap-2">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                            <h3 class="font-bold text-slate-800 text-sm uppercase tracking-wide">Ganti Password</h3>
                            <div class="p-1.5 bg-purple-50 text-purple-600 rounded-lg">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            </div>
                        </div>

                        <div class="p-6">
                            <form id="form-update-password" method="post" action="{{ route('password.update') }}" class="space-y-5">
                                @csrf @method('put')

                                <div class="space-y-1">
                                    <label class="text-xs font-bold text-slate-500 uppercase ml-1">Password Saat Ini</label>
                                    <input type="password" id="current_password" name="current_password" 
                                        class="w-full md:w-1/2 rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-slate-800 text-sm focus:ring-2 focus:ring-purple-500 focus:bg-white focus:border-transparent transition-all" 
                                        placeholder="••••••••">
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="space-y-1">
                                        <label class="text-xs font-bold text-slate-500 uppercase ml-1">Password Baru</label>
                                        <input type="password" id="update_password_password" name="password" 
                                            class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-slate-800 text-sm focus:ring-2 focus:ring-purple-500 focus:bg-white focus:border-transparent transition-all" 
                                            placeholder="Min. 8 karakter">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-xs font-bold text-slate-500 uppercase ml-1">Konfirmasi Password</label>
                                        <input type="password" id="update_password_password_confirmation" name="password_confirmation" 
                                            class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-slate-800 text-sm focus:ring-2 focus:ring-purple-500 focus:bg-white focus:border-transparent transition-all" 
                                            placeholder="Ulangi password baru">
                                    </div>
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button type="button" onclick="manualSubmitPassword()" class="px-5 py-2.5 bg-purple-600 text-white font-bold rounded-xl text-xs hover:bg-purple-700 transition shadow-lg shadow-purple-200 flex items-center gap-2">
                                        Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if($user->role !== 'admin')
                    <div class="bg-red-50/50 rounded-2xl border border-red-100 p-6 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-red-400 rounded-l-2xl"></div>
                        
                        <div class="flex items-start gap-4 z-10">
                            <div class="p-3 bg-white text-red-500 rounded-xl shadow-sm border border-red-100 hidden sm:block">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </div>
                            <div>
                                <h4 class="text-base font-bold text-red-900">Hapus Akun Permanen</h4>
                                <p class="text-xs text-red-600/80 mt-1 max-w-md leading-relaxed">
                                    Tindakan ini tidak dapat dibatalkan. Seluruh data yang terkait dengan akun ini akan dihapus dari sistem database.
                                </p>
                            </div>
                        </div>
                        
                        <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')" class="z-10 px-5 py-2.5 bg-white border border-red-200 text-red-600 font-bold rounded-xl text-xs hover:bg-red-600 hover:text-white transition shadow-sm whitespace-nowrap active:scale-95">
                            Hapus Akun
                        </button>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- MODAL DELETE (CLEAN LIGHT THEME) --}}
        @if($user->role !== 'admin')
        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
            <div class="p-8 bg-white rounded-2xl text-center">
                <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-5">
                    <svg class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                
                <h2 class="text-xl font-bold text-gray-900 mb-2">
                    {{ __('Konfirmasi Penghapusan') }}
                </h2>

                <p class="text-sm text-gray-500 mb-8 max-w-sm mx-auto leading-relaxed">
                    Untuk keamanan, silakan masukkan password Anda untuk mengonfirmasi bahwa Anda benar-benar ingin menghapus akun ini.
                </p>

                <form id="form-delete-account" method="post" action="{{ route('profile.destroy') }}" novalidate onsubmit="return validateDeleteAccount(event)">
                    @csrf @method('delete')

                    <div class="relative max-w-xs mx-auto mb-6">
                        <input
                            id="password_delete"
                            name="password"
                            type="password"
                            class="w-full rounded-xl border-slate-300 bg-slate-50 px-4 py-3 text-center font-bold text-slate-800 focus:ring-2 focus:ring-red-500 focus:bg-white transition-all placeholder-slate-400"
                            placeholder="Ketik Password Anda"
                        />
                    </div>

                    <div class="flex justify-center gap-3">
                        <button type="button" x-on:click="$dispatch('close')" class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 text-sm font-bold rounded-xl hover:bg-gray-50 transition">
                            {{ __('Batal') }}
                        </button>

                        <button type="submit" class="px-5 py-2.5 bg-red-600 text-white text-sm font-bold rounded-xl hover:bg-red-700 transition shadow-lg shadow-red-100">
                            {{ __('Ya, Hapus Permanen') }}
                        </button>
                    </div>
                </form>
            </div>
        </x-modal>
        @endif
    </div>

    {{-- SCRIPT VALIDASI --}}
    <script>
        function manualSubmitProfile() {
            let nameField = document.getElementById('name').value;
            if(!nameField) {
                 Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Nama lengkap wajib diisi.', confirmButtonColor: '#0f172a' });
                 return;
            }
            Swal.fire({
                title: 'Simpan Perubahan?',
                text: "Pastikan data profil sudah benar.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#0f172a',
                cancelButtonColor: '#94a3b8'
            }).then((result) => {
                if (result.isConfirmed) document.getElementById('form-update-profile').submit();
            });
        }

        function manualSubmitPassword() {
            let current = document.getElementById('current_password').value;
            let pass = document.getElementById('update_password_password').value;
            let confirm = document.getElementById('update_password_password_confirmation').value;

            if (!current) {
                Swal.fire({ icon: 'warning', title: 'Input Diperlukan', text: 'Masukkan password saat ini dulu.', confirmButtonColor: '#9333ea' });
                return;
            }
            if (!pass || pass.length < 8) {
                Swal.fire({ icon: 'warning', title: 'Password Lemah', text: 'Password baru minimal 8 karakter.', confirmButtonColor: '#9333ea' });
                return;
            }
            if (pass !== confirm) {
                Swal.fire({ icon: 'error', title: 'Tidak Cocok', text: 'Konfirmasi password tidak sama.', confirmButtonColor: '#ef4444' });
                return;
            }

            Swal.fire({
                title: 'Update Password?',
                text: "Anda harus login ulang setelah ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Ganti',
                confirmButtonColor: '#9333ea',
                cancelButtonColor: '#94a3b8'
            }).then((result) => {
                if (result.isConfirmed) document.getElementById('form-update-password').submit();
            });
        }

        function validateDeleteAccount(e) {
            e.preventDefault(); 
            let passDelete = document.getElementById('password_delete').value;

            if (!passDelete) {
                Swal.fire({ icon: 'warning', title: 'Password?', text: 'Wajib isi password untuk konfirmasi.', confirmButtonColor: '#ef4444' });
                return false;
            }
            document.getElementById('form-delete-account').submit();
        }

        document.addEventListener('DOMContentLoaded', function() {
            @if($errors->updatePassword->has('current_password'))
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Password Lama salah!', confirmButtonColor: '#ef4444' });
            @elseif($errors->updatePassword->any())
                Swal.fire({ icon: 'error', title: 'Gagal', text: "{{ $errors->updatePassword->first() }}", confirmButtonColor: '#ef4444' });
            @elseif($errors->userDeletion->any())
                Swal.fire({ icon: 'error', title: 'Gagal Hapus', text: 'Password konfirmasi salah!', confirmButtonColor: '#ef4444' });
            @elseif (session('status') === 'password-updated')
                Swal.fire({ icon: 'success', title: 'Sukses', text: 'Password berhasil diubah.', timer: 2000, showConfirmButton: false });
            @elseif (session('status') === 'profile-updated')
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Profil diperbarui.', timer: 2000, showConfirmButton: false });
            @endif
        });
    </script>
</x-app-layout>