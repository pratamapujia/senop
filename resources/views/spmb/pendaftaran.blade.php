@extends('layouts.main')

@section('title', 'Formulir Pendaftaran SPMB - SMK Senopati')

@section('main')
  {{-- HERO SECTION --}}
  <section class="relative -mt-32 pt-48 pb-20 lg:pt-56 lg:pb-24 bg-[#0f172a] overflow-hidden">

    {{-- 1. BACKGROUND GRADIENT --}}
    <div class="absolute inset-0 bg-linear-to-br from-blue-900 via-slate-900 to-indigo-900"></div>

    {{-- 2. ANIMATED BLOBS --}}
    <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-cyan-500 rounded-full mix-blend-screen filter blur-[100px] opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 right-0 translate-x-1/3 translate-y-1/3 w-120 h-120 bg-pink-600 rounded-full mix-blend-screen filter blur-[120px] opacity-20"></div>

    {{-- 3. GRID PATTERN --}}
    <div class="absolute inset-0 opacity-[0.15]" style="background-image: linear-gradient(#ffffff 1px, transparent 1px), linear-gradient(90deg, #ffffff 1px, transparent 1px); background-size: 40px 40px;">
    </div>

    {{-- Gradient Fade Bottom --}}
    <div class="absolute bottom-0 left-0 w-full h-24 bg-linear-to-t from-gray-50 to-transparent"></div>

    {{-- 4. KONTEN UTAMA --}}
    <div class="container mx-auto px-4 relative z-10 text-center" data-aos="fade-up">

      {{-- Breadcrumb --}}
      <div class="inline-flex items-center justify-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 mb-6">
        <a href="/" class="text-xs font-bold text-gray-300 hover:text-white uppercase tracking-wider transition-colors">Beranda</a>
        <span class="text-gray-500 text-xs">/</span>
        <a href="{{ route('spmb') }}" class="text-xs font-bold text-gray-300 hover:text-white uppercase tracking-wider transition-colors">SPMB</a>
        <span class="text-gray-500 text-xs">/</span>
        <span class="text-xs font-bold text-cyan-300 uppercase tracking-wider">Formulir</span>
      </div>

      {{-- Judul --}}
      <h1 class="text-3xl md:text-5xl font-black text-white mb-4 tracking-tight leading-tight">
        Formulir Pendaftaran Online
      </h1>
      {{-- Deskripsi --}}
      <p class="text-blue-100/80 text-base md:text-lg max-w-2xl mx-auto font-light leading-relaxed">
        Lengkapi data calon peserta didik baru SMK Senopati Tahun Ajaran {{ $spmb->tahun_ajaran ?? '2026/2027' }} dengan benar dan unggah berkas yang dipersyaratkan.
      </p>

    </div>
  </section>

  {{-- FORM SECTION --}}
  <section class="py-16 bg-gray-50 overflow-hidden">
    <div class="container mx-auto px-4 max-w-4xl">

      {{-- Tombol Kembali --}}
      <div class="mb-6" data-aos="fade-up">
        <a href="{{ route('spmb') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-600 hover:text-primary transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Kembali ke Info SPMB
        </a>
      </div>

      @if ($status === 'aktif')
        {{-- Banner Status Aktif --}}
        <div class="mb-6 bg-emerald-50 border border-emerald-200 rounded-2xl p-4 flex flex-col sm:flex-row items-center justify-between gap-3" data-aos="fade-up">
          <div class="flex items-center gap-3">
            <span class="relative flex h-3 w-3 shrink-0">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
            </span>
            <p class="text-sm font-bold text-emerald-800">
              Pendaftaran SPMB {{ $spmb->tahun_ajaran ?? '' }} Sedang Berlangsung
            </p>
          </div>
          @if ($spmb && $spmb->tanggal_tutup)
            <span class="text-xs font-bold text-emerald-700 bg-white px-3.5 py-1.5 rounded-xl border border-emerald-200">
              Ditutup: {{ $spmb->tanggal_tutup->translatedFormat('d F Y, H:i') }} WIB
            </span>
          @endif
        </div>

        {{-- Card Form Multi-Step --}}
        <div class="bg-white rounded-3xl p-6 md:p-10 border border-gray-200/80 shadow-xl shadow-slate-200/50" data-aos="fade-up">

          {{-- STEPPER / INDIKATOR LANGKAH --}}
          <div class="mb-10">
            <div class="relative flex items-center justify-between max-w-2xl mx-auto">
              {{-- Garis Background --}}
              <div class="absolute left-0 top-5 w-full h-1 bg-gray-200 rounded-full -z-0"></div>
              {{-- Garis Progress Aktif --}}
              <div id="step-progress-bar" class="absolute left-0 top-5 h-1 bg-primary rounded-full -z-0 transition-all duration-500" style="width: 0%;"></div>

              @php
                $steps = [
                    1 => 'Data Siswa',
                    2 => 'Orang Tua',
                    3 => 'Berkas',
                    4 => 'Review',
                ];
              @endphp

              @foreach ($steps as $num => $label)
                <div class="relative z-10 flex flex-col items-center">
                  <div id="step-circle-{{ $num }}"
                    class="w-10 h-10 rounded-full flex items-center justify-center font-black text-sm border-2 transition-all duration-300 {{ $num === 1 ? 'bg-primary border-primary text-white shadow-lg shadow-blue-900/20' : 'bg-white border-gray-300 text-gray-400' }}">
                    {{ $num }}
                  </div>
                  <span id="step-label-{{ $num }}" class="mt-2 text-[11px] md:text-xs font-bold transition-colors duration-300 {{ $num === 1 ? 'text-primary' : 'text-gray-400' }}">
                    {{ $label }}
                  </span>
                </div>
              @endforeach
            </div>
          </div>

          <form id="formPpdb" class="space-y-6">

            {{-- =============================================================
           STEP 1: DATA DIRI SISWA
           ============================================================= --}}
            <div id="step-1" class="step-panel space-y-6">
              <div class="border-b border-gray-100 pb-4">
                <h2 class="text-xl md:text-2xl font-black text-slate-900">Step 1: Data Diri Calon Siswa</h2>
                <p class="text-sm text-gray-500 mt-1">Pastikan semua kolom bertanda bintang (<span class="text-red-500">*</span>) diisi sesuai dokumen resmi.</p>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label for="nama_lengkap" class="block text-sm font-bold text-slate-800 mb-2">
                    Nama Lengkap Calon Siswa <span class="text-red-500">*</span>
                  </label>
                  <input type="text" id="nama_lengkap" required placeholder="Sesuai Ijazah / Akta Kelahiran"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-slate-900 focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                </div>

                <div>
                  <label for="asal_sekolah" class="block text-sm font-bold text-slate-800 mb-2">
                    Asal Sekolah (SMP / MTs) <span class="text-red-500">*</span>
                  </label>
                  <input type="text" id="asal_sekolah" required placeholder="Contoh: SMP Negeri 1 Sedati"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-slate-900 focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                </div>
              </div>

              <div>
                <label for="jurusan" class="block text-sm font-bold text-slate-800 mb-2">
                  Pilihan Jurusan <span class="text-red-500">*</span>
                </label>
                <select id="jurusan" required
                  class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-slate-900 focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                  <option value="">-- Pilih Kompetensi Keahlian --</option>
                  <option value="Desain Komunikasi Visual (DKV)">Desain Komunikasi Visual (DKV)</option>
                  <option value="Manajemen Perkantoran (MP)">Manajemen Perkantoran (MP)</option>
                  <option value="Rekayasa Perangkat Lunak (RPL)">Rekayasa Perangkat Lunak (RPL)</option>
                  <option value="Teknik Komputer dan Jaringan (TKJ)">Teknik Komputer dan Jaringan (TKJ)</option>
                  <option value="Teknik Kendaraan Ringan (TKR)">Teknik Kendaraan Ringan (TKR)</option>
                  <option value="Teknik Sepeda Motor (TSM)">Teknik Sepeda Motor (TSM)</option>
                </select>
              </div>

              <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="nextStep(1)"
                  class="px-7 py-3 rounded-full bg-primary hover:bg-accent text-white font-bold text-sm shadow-lg shadow-blue-900/20 transition-all inline-flex items-center gap-2 cursor-pointer">
                  <span>Lanjut ke Data Orang Tua</span>
                  <i class="bi bi-arrow-right"></i>
                </button>
              </div>
            </div>

            {{-- =============================================================
           STEP 2: DATA ORANG TUA / WALI
           ============================================================= --}}
            <div id="step-2" class="step-panel hidden space-y-6">
              <div class="border-b border-gray-100 pb-4">
                <h2 class="text-xl md:text-2xl font-black text-slate-900">Step 2: Data Orang Tua / Wali</h2>
                <p class="text-sm text-gray-500 mt-1">Masukkan informasi orang tua/wali serta nomor WhatsApp yang aktif untuk dihubungi panitia.</p>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label for="nama_ortu" class="block text-sm font-bold text-slate-800 mb-2">
                    Nama Orang Tua / Wali <span class="text-red-500">*</span>
                  </label>
                  <input type="text" id="nama_ortu" required placeholder="Nama Ayah / Ibu / Wali"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-slate-900 focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                </div>

                <div>
                  <label for="no_wa" class="block text-sm font-bold text-slate-800 mb-2">
                    Nomor Telepon / WhatsApp Aktif <span class="text-red-500">*</span>
                  </label>
                  <input type="tel" id="no_wa" required placeholder="Contoh: 081234567890 (Nomor siswa atau orang tua yang dapat dihubungi)"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-slate-900 focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                  <p class="text-xs text-gray-400 mt-1.5">Panitia PPDB akan menghubungi nomor ini untuk konfirmasi berkas dan informasi daftar ulang.</p>
                </div>
              </div>

              <div>
                <label for="alamat" class="block text-sm font-bold text-slate-800 mb-2">
                  Alamat Lengkap <span class="text-red-500">*</span>
                </label>
                <textarea id="alamat" rows="3" required placeholder="Tuliskan nama jalan, RT/RW, Dusun/Desa, Kecamatan, dan Kabupaten"
                  class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-slate-900 focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"></textarea>
              </div>

              <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                <button type="button" onclick="goToStep(1)"
                  class="px-6 py-3 rounded-full bg-gray-100 hover:bg-gray-200 text-slate-700 font-bold text-sm transition-colors inline-flex items-center gap-2 cursor-pointer">
                  <i class="bi bi-arrow-left"></i>
                  <span>Kembali</span>
                </button>
                <button type="button" onclick="nextStep(2)"
                  class="px-7 py-3 rounded-full bg-primary hover:bg-accent text-white font-bold text-sm shadow-lg shadow-blue-900/20 transition-all inline-flex items-center gap-2 cursor-pointer">
                  <span>Lanjut ke Berkas</span>
                  <i class="bi bi-arrow-right"></i>
                </button>
              </div>
            </div>

            {{-- =============================================================
           STEP 3: KELENGKAPAN BERKAS
           ============================================================= --}}
            <div id="step-3" class="step-panel hidden space-y-6">
              <div class="border-b border-gray-100 pb-4">
                <h2 class="text-xl md:text-2xl font-black text-slate-900">Step 3: Kelengkapan Berkas</h2>
                <p class="text-sm text-gray-500 mt-1">Unggah Kartu Keluarga (KK) dan Pas Foto pendaftar dalam kondisi jelas dan terbaca (maksimal 2MB per file).</p>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- File KK --}}
                <div class="bg-gray-50 p-5 rounded-2xl border border-gray-200 flex flex-col justify-between">
                  <div>
                    <label for="file_kk" class="block text-sm font-bold text-slate-800 mb-1">
                      Kartu Keluarga (KK) <span class="text-red-500">*</span>
                    </label>
                    <p class="text-xs text-gray-500 mb-3">Format: JPG, PNG, atau PDF (Maks. 2MB)</p>
                    <input type="file" id="file_kk" accept=".jpg,.jpeg,.png,.pdf" required
                      onchange="previewBerkas(this, 'preview_kk_box', 'preview_kk_img', 'preview_kk_pdf', 'preview_kk_name')"
                      class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-100 file:text-primary hover:file:text-accent cursor-pointer">
                  </div>

                  <div id="preview_kk_box" class="hidden mt-4 pt-4 border-t border-gray-200/80">
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-xs font-bold text-slate-600">Pratinjau KK:</span>
                      <button type="button" onclick="resetBerkas('file_kk', 'preview_kk_box')" class="text-xs font-bold text-red-500 hover:text-red-700 cursor-pointer">
                        Hapus
                      </button>
                    </div>
                    <img id="preview_kk_img" src="" alt="Preview KK" class="hidden w-full h-44 object-contain bg-white rounded-xl border border-gray-200 p-1">
                    <div id="preview_kk_pdf" class="hidden items-center gap-3 p-3 bg-white rounded-xl border border-gray-200">
                      <div class="w-10 h-10 rounded-lg bg-red-50 text-red-600 flex items-center justify-center shrink-0 font-black text-xs">PDF</div>
                      <p id="preview_kk_name" class="text-xs font-semibold text-slate-700 truncate"></p>
                    </div>
                  </div>
                </div>

                {{-- File Pas Foto --}}
                <div class="bg-gray-50 p-5 rounded-2xl border border-gray-200 flex flex-col justify-between">
                  <div>
                    <label for="file_foto" class="block text-sm font-bold text-slate-800 mb-1">
                      Pas Foto Pendaftar <span class="text-red-500">*</span>
                    </label>
                    <p class="text-xs text-gray-500 mb-3">Format: JPG atau PNG (Maks. 2MB)</p>
                    <input type="file" id="file_foto" accept=".jpg,.jpeg,.png" required onchange="previewBerkas(this, 'preview_foto_box', 'preview_foto_img', null, null)"
                      class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-100 file:text-primary hover:file:text-accent cursor-pointer">
                  </div>

                  <div id="preview_foto_box" class="hidden mt-4 pt-4 border-t border-gray-200/80">
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-xs font-bold text-slate-600">Pratinjau Pas Foto:</span>
                      <button type="button" onclick="resetBerkas('file_foto', 'preview_foto_box')" class="text-xs font-bold text-red-500 hover:text-red-700 cursor-pointer">
                        Hapus
                      </button>
                    </div>
                    <div class="flex justify-center bg-white rounded-xl border border-gray-200 p-2">
                      <img id="preview_foto_img" src="" alt="Preview Pas Foto" class="w-32 h-44 object-cover rounded-lg shadow-xs">
                    </div>
                  </div>
                </div>
              </div>

              <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                <button type="button" onclick="goToStep(2)"
                  class="px-6 py-3 rounded-full bg-gray-100 hover:bg-gray-200 text-slate-700 font-bold text-sm transition-colors inline-flex items-center gap-2 cursor-pointer">
                  <i class="bi bi-arrow-left"></i>
                  <span>Kembali</span>
                </button>
                <button type="button" onclick="nextStep(3)"
                  class="px-7 py-3 rounded-full bg-primary hover:bg-accent text-white font-bold text-sm shadow-lg shadow-blue-900/20 transition-all inline-flex items-center gap-2 cursor-pointer">
                  <span>Review Data</span>
                  <i class="bi bi-arrow-right"></i>
                </button>
              </div>
            </div>

            {{-- =============================================================
           STEP 4: REVIEW DATA & KIRIM
           ============================================================= --}}
            <div id="step-4" class="step-panel hidden space-y-6">
              <div class="border-b border-gray-100 pb-4">
                <h2 class="text-xl md:text-2xl font-black text-slate-900">Step 4: Review Data Pendaftaran</h2>
                <p class="text-sm text-gray-500 mt-1">Periksa kembali seluruh data di bawah ini sebelum mengirim formulir pendaftaran.</p>
              </div>

              <div class="space-y-4">
                {{-- Ringkasan Data Siswa --}}
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200">
                  <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">Data Diri Siswa</h3>
                    <button type="button" onclick="goToStep(1)" class="text-xs font-bold text-primary hover:underline cursor-pointer">Edit</button>
                  </div>
                  <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div>
                      <dt class="text-xs text-gray-500 font-semibold">Nama Lengkap</dt>
                      <dd id="rev_nama_lengkap" class="font-bold text-slate-900">-</dd>
                    </div>
                    <div>
                      <dt class="text-xs text-gray-500 font-semibold">Asal Sekolah</dt>
                      <dd id="rev_asal_sekolah" class="font-bold text-slate-900">-</dd>
                    </div>
                    <div>
                      <dt class="text-xs text-gray-500 font-semibold">Pilihan Jurusan</dt>
                      <dd id="rev_jurusan" class="font-bold text-slate-900">-</dd>
                    </div>
                    <div class="sm:col-span-2">
                      <dt class="text-xs text-gray-500 font-semibold">Alamat Lengkap</dt>
                      <dd id="rev_alamat" class="font-bold text-slate-900">-</dd>
                    </div>
                  </dl>
                </div>

                {{-- Ringkasan Data Orang Tua --}}
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200">
                  <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">Data Orang Tua / Wali</h3>
                    <button type="button" onclick="goToStep(2)" class="text-xs font-bold text-primary hover:underline cursor-pointer">Edit</button>
                  </div>
                  <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div>
                      <dt class="text-xs text-gray-500 font-semibold">Nama Orang Tua / Wali</dt>
                      <dd id="rev_nama_ortu" class="font-bold text-slate-900">-</dd>
                    </div>
                    <div>
                      <dt class="text-xs text-gray-500 font-semibold">Nomor Telepon / WhatsApp</dt>
                      <dd id="rev_no_wa" class="font-bold text-slate-900">-</dd>
                    </div>
                  </dl>
                </div>

                {{-- Ringkasan Berkas --}}
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200">
                  <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">Berkas Persyaratan</h3>
                    <button type="button" onclick="goToStep(3)" class="text-xs font-bold text-primary hover:underline cursor-pointer">Edit</button>
                  </div>
                  <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div>
                      <dt class="text-xs text-gray-500 font-semibold">Kartu Keluarga (KK)</dt>
                      <dd id="rev_file_kk" class="font-bold text-emerald-700 truncate">-</dd>
                    </div>
                    <div>
                      <dt class="text-xs text-gray-500 font-semibold">Pas Foto Pendaftar</dt>
                      <dd id="rev_file_foto" class="font-bold text-emerald-700 truncate">-</dd>
                    </div>
                  </dl>
                </div>
              </div>

              <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 leading-relaxed">
                Dengan menekan tombol <strong>Kirim Formulir Pendaftaran</strong>, saya menyatakan bahwa seluruh data dan berkas yang diunggah adalah benar dan dapat dipertanggungjawabkan.
              </div>

              <div class="pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                <button type="button" onclick="goToStep(3)"
                  class="w-full sm:w-auto px-6 py-3.5 rounded-full bg-gray-100 hover:bg-gray-200 text-slate-700 font-bold text-sm transition-colors inline-flex items-center justify-center gap-2 cursor-pointer">
                  <i class="bi bi-arrow-left"></i>
                  <span>Kembali</span>
                </button>
                <button type="submit"
                  class="w-full sm:w-auto py-3.5 px-8 rounded-full bg-primary hover:bg-accent text-white font-black text-sm md:text-base shadow-xl shadow-blue-900/20 transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                  </svg>
                  <span>Kirim Formulir Pendaftaran</span>
                </button>
              </div>
            </div>

          </form>
        </div>
      @endif

    </div>
  </section>

  @if ($status === 'aktif')
    {{-- Muat Library SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- SCRIPT PENGIRIMAN KE GOOGLE APPS SCRIPT --}}
    <script>
      const SCRIPT_URL = 'https://script.google.com/macros/s/AKfycbx2RPjyr3LPq9bAhg6CXFESO2mDvmRc97dUAXR7m7O7GJlQD0lt10CVwuUQ4g8d-hjM/exec';

      function previewBerkas(input, boxId, imgId, pdfId, nameId) {
        const box = document.getElementById(boxId);
        const img = document.getElementById(imgId);
        const pdfBox = pdfId ? document.getElementById(pdfId) : null;
        const pdfName = nameId ? document.getElementById(nameId) : null;

        if (!input.files || !input.files[0]) {
          box.classList.add('hidden');
          return;
        }

        const file = input.files[0];
        const maxSize = 2 * 1024 * 1024; // 2MB

        if (file.size > maxSize) {
          Swal.fire({
            icon: 'warning',
            title: 'Ukuran File Terlalu Besar',
            text: 'Ukuran file maksimal adalah 2MB. Silakan pilih file yang lebih kecil atau kompres terlebih dahulu.',
            confirmButtonColor: '#1e3a8a'
          });
          input.value = '';
          box.classList.add('hidden');
          return;
        }

        box.classList.remove('hidden');

        if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
          if (img) img.classList.add('hidden');
          if (pdfBox && pdfName) {
            pdfBox.classList.remove('hidden');
            pdfBox.classList.add('flex');
            pdfName.textContent = file.name;
          }
        } else {
          if (pdfBox) {
            pdfBox.classList.add('hidden');
            pdfBox.classList.remove('flex');
          }
          const reader = new FileReader();
          reader.onload = function(e) {
            img.src = e.target.result;
            img.classList.remove('hidden');
          };
          reader.readAsDataURL(file);
        }
      }

      function resetBerkas(inputId, boxId) {
        document.getElementById(inputId).value = '';
        document.getElementById(boxId).classList.add('hidden');
      }

      function fileToBase64(file) {
        return new Promise((resolve, reject) => {
          if (!file) {
            resolve(null);
            return;
          }
          const reader = new FileReader();
          reader.readAsDataURL(file);
          reader.onload = () => {
            const base64String = reader.result.split(',')[1];

            let mimeType = file.type;
            if (!mimeType) {
              mimeType = file.name.toLowerCase().endsWith('.pdf') ? 'application/pdf' : 'image/jpeg';
            }

            resolve({
              base64: base64String,
              type: mimeType,
              name: file.name
            });
          };
          reader.onerror = error => reject(error);
        });
      }

      document.getElementById('formPpdb').addEventListener('submit', async function(e) {
        e.preventDefault();

        const fileKK = document.getElementById('file_kk').files[0];
        const fileFoto = document.getElementById('file_foto').files[0];

        const maxSize = 2 * 1024 * 1024;
        if ((fileKK && fileKK.size > maxSize) || (fileFoto && fileFoto.size > maxSize)) {
          Swal.fire({
            icon: 'warning',
            title: 'Ukuran File Terlalu Besar',
            text: 'Pastikan ukuran masing-masing file (KK dan Pas Foto) maksimal 2MB.',
            confirmButtonColor: '#1e3a8a'
          });
          return;
        }

        Swal.fire({
          title: 'Mengirim Data...',
          text: 'Mohon tunggu sebentar, sedang mengunggah berkas pendaftaran Anda.',
          allowOutsideClick: false,
          allowEscapeKey: false,
          showConfirmButton: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        try {
          const [encodedKK, encodedFoto] = await Promise.all([
            fileToBase64(fileKK),
            fileToBase64(fileFoto)
          ]);

          const payload = {
            nama_lengkap: document.getElementById('nama_lengkap').value.trim(),
            asal_sekolah: document.getElementById('asal_sekolah').value.trim(),
            jurusan: document.getElementById('jurusan').value,
            nama_ortu: document.getElementById('nama_ortu').value.trim(),
            alamat: document.getElementById('alamat').value.trim(),
            no_wa: document.getElementById('no_wa').value.trim(),
            file_kk: encodedKK,
            file_foto: encodedFoto
          };

          const response = await fetch(SCRIPT_URL, {
            method: 'POST',
            headers: {
              'Content-Type': 'text/plain;charset=utf-8',
            },
            body: JSON.stringify(payload)
          });

          const result = await response.json();

          if (result.status === 'success') {
            const noUrut = result.nomor_pendaftaran ? `#${result.nomor_pendaftaran}` : '';
            const kontakAdmin = @json($spmb->kontak ?? '');

            const tampilanNomor = kontakAdmin ?
              kontakAdmin.replace(/^62/, '0') :
              'Nomor Resmi Panitia SPMB SMK Senopati';

            Swal.fire({
              icon: 'success',
              title: 'Pendaftaran Berhasil Diterima!',
              html: `
                <div class="text-left text-sm text-slate-600 space-y-3 mt-2">
                  <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900">
                    <p class="font-bold text-emerald-800">
                      Status: Data & Berkas Terkirim ${noUrut ? `(No. Urut: <span class="underline">${noUrut}</span>)` : ''}
                    </p>
                    <p class="text-xs text-emerald-700 mt-1 leading-relaxed">
                      Formulir pendaftaran beserta berkas KK dan Pas Foto Anda telah resmi masuk ke sistem dan diterima oleh Admin SPMB SMK Senopati.
                    </p>
                  </div>

                  <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                    <p class="font-bold text-amber-800 flex items-center gap-1.5">
                      <span>⚠️ Informasi Tindak Lanjut & Keamanan</span>
                    </p>
                    <p class="text-xs text-amber-800 mt-1.5 leading-relaxed">
                      Untuk proses verifikasi dan informasi daftar ulang selanjutnya, Anda akan dihubungi melalui <strong>WhatsApp</strong> oleh panitia.
                    </p>
                    <div class="mt-2.5 p-2.5 bg-white rounded-lg border border-amber-200/80 text-center">
                      <span class="block text-[11px] uppercase tracking-wider text-gray-400 font-bold">Nomor WhatsApp Resmi Admin SPMB</span>
                      <span class="text-base font-black text-slate-900 tracking-wide">${tampilanNomor}</span>
                    </div>
                    <p class="text-[11px] text-amber-700 mt-2 leading-relaxed">
                      *Harap berhati-hati terhadap penipuan. Abaikan apabila ada pihak lain yang menghubungi mengatasnamakan sekolah di luar nomor resmi di atas.
                    </p>
                  </div>
                </div>
              `,
              width: '34rem',
              allowOutsideClick: false,
              allowEscapeKey: false,
              confirmButtonText: 'Mengerti & Kembali ke Halaman SPMB',
              confirmButtonColor: '#1e3a8a'
            }).then(() => {
              window.location.href = "{{ route('spmb') }}";
            });
          } else {
            throw new Error(result.message);
          }

        } catch (error) {
          console.error('Error:', error);
          Swal.fire({
            icon: 'error',
            title: 'Gagal Mengirim Data',
            text: 'Terjadi gangguan koneksi saat mengirim data. Silakan coba beberapa saat lagi atau hubungi admin melalui WhatsApp.',
            confirmButtonColor: '#1e3a8a'
          });
        }
      });

      let currentStep = 1;
      const totalSteps = 4;

      function updateStepperUI(step) {
        const progressBar = document.getElementById('step-progress-bar');
        progressBar.style.width = `${((step - 1) / (totalSteps - 1)) * 100}%`;

        for (let i = 1; i <= totalSteps; i++) {
          const circle = document.getElementById(`step-circle-${i}`);
          const label = document.getElementById(`step-label-${i}`);

          if (i < step) {
            // Step selesai
            circle.className = 'w-10 h-10 rounded-full flex items-center justify-center font-black text-sm border-2 bg-emerald-500 border-emerald-500 text-white transition-all duration-300';
            circle.innerHTML = '<i class="bi bi-check-lg"></i>';
            label.className = 'mt-2 text-[11px] md:text-xs font-bold text-emerald-600 transition-colors duration-300';
          } else if (i === step) {
            // Step aktif
            circle.className =
              'w-10 h-10 rounded-full flex items-center justify-center font-black text-sm border-2 bg-primary border-primary text-white shadow-lg shadow-blue-900/20 transition-all duration-300';
            circle.textContent = i;
            label.className = 'mt-2 text-[11px] md:text-xs font-bold text-primary transition-colors duration-300';
          } else {
            // Step belum tercapai
            circle.className = 'w-10 h-10 rounded-full flex items-center justify-center font-black text-sm border-2 bg-white border-gray-300 text-gray-400 transition-all duration-300';
            circle.textContent = i;
            label.className = 'mt-2 text-[11px] md:text-xs font-bold text-gray-400 transition-colors duration-300';
          }
        }
      }

      function goToStep(step) {
        document.querySelectorAll('.step-panel').forEach(panel => panel.classList.add('hidden'));
        document.getElementById(`step-${step}`).classList.remove('hidden');
        currentStep = step;
        updateStepperUI(step);

        if (step === 4) {
          populateReview();
        }

        // Scroll halus ke atas card formulir
        document.getElementById('formPpdb').scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }

      function validateStep(step) {
        const panel = document.getElementById(`step-${step}`);
        const inputs = panel.querySelectorAll('input[required], select[required], textarea[required]');

        for (const input of inputs) {
          if (!input.checkValidity()) {
            input.reportValidity();
            return false;
          }
        }
        return true;
      }

      function nextStep(step) {
        if (validateStep(step)) {
          goToStep(step + 1);
        }
      }

      function populateReview() {
        document.getElementById('rev_nama_lengkap').textContent = document.getElementById('nama_lengkap').value.trim() || '-';
        document.getElementById('rev_asal_sekolah').textContent = document.getElementById('asal_sekolah').value.trim() || '-';
        document.getElementById('rev_jurusan').textContent = document.getElementById('jurusan').value || '-';
        document.getElementById('rev_alamat').textContent = document.getElementById('alamat').value.trim() || '-';
        document.getElementById('rev_nama_ortu').textContent = document.getElementById('nama_ortu').value.trim() || '-';
        document.getElementById('rev_no_wa').textContent = document.getElementById('no_wa').value.trim() || '-';

        const fileKK = document.getElementById('file_kk').files[0];
        const fileFoto = document.getElementById('file_foto').files[0];

        document.getElementById('rev_file_kk').textContent = fileKK ? `✓ ${fileKK.name}` : 'Belum dipilih';
        document.getElementById('rev_file_foto').textContent = fileFoto ? `✓ ${fileFoto.name}` : 'Belum dipilih';
      }
    </script>
  @endif
@endsection
