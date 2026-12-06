@extends('layouts.main')

@section('title', 'SPMB SMK Senopati')

@section('main')
  {{-- HERO SECTION --}}
  <section class="relative -mt-32 pt-48 pb-20 lg:pt-60 lg:pb-28 bg-[#0f172a] overflow-hidden">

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
        <span class="text-xs font-bold text-cyan-300 uppercase tracking-wider">SPMB {{ $spmb->tahun_ajaran ?? '' }}</span>
      </div>

      {{-- Judul --}}
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-6 tracking-tight leading-tight">
        {{ $spmb->nama ?? 'SPMB SMK Senopati' }}
      </h1>
      {{-- Deskripsi --}}
      <p class="text-blue-100/80 text-lg max-w-2xl mx-auto font-light leading-relaxed">
        Seleksi Penerimaan Murid Baru SMK Senopati Tahun Ajaran {{ $spmb->tahun_ajaran ?? '2026/2027' }}, gerbang awalmu menuju masa depan yang lebih cerah
      </p>

    </div>
  </section>

  {{-- SPMB SECTION --}}
  <section class="py-20 bg-gray-50 overflow-hidden">
    <div class="container mx-auto px-4 max-w-6xl">

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

        {{-- KOLOM KIRI: POSTER --}}
        <div data-aos="fade-up">
          <div class="lg:sticky lg:top-24">
            @if ($spmb && $spmb->gambar)
              <img src="{{ asset('storage/spmb/' . $spmb->gambar) }}" alt="Poster {{ $spmb->nama }}" class="w-full h-auto rounded-2xl shadow-xl shadow-slate-200 border border-gray-100">
            @else
              <div class="w-full aspect-3/4 rounded-2xl bg-gray-100 border border-dashed border-gray-300 flex items-center justify-center text-gray-400">
                <div class="text-center">
                  <i class="fa-solid fa-image text-4xl mb-3"></i>
                  <p class="text-sm font-medium">Poster belum tersedia</p>
                </div>
              </div>
            @endif
          </div>
        </div>

        {{-- KOLOM KANAN: ALUR & STATUS PENDAFTARAN --}}
        <div>

          {{-- BANNER INFORMASI JADWAL & STATUS SPMB --}}
          <div class="mb-8" data-aos="fade-up">
            @if ($status === 'aktif')
              <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 shadow-xs">
                <div class="flex items-center gap-3 mb-2">
                  <span class="relative flex h-3 w-3 shrink-0">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                  </span>
                  <span class="text-sm font-black text-emerald-800 uppercase tracking-wide">
                    Pendaftaran Online Sedang Dibuka
                  </span>
                </div>
                @if ($spmb && $spmb->tanggal_tutup)
                  <p class="text-xs md:text-sm text-emerald-700 leading-relaxed">
                    Periode pendaftaran berlangsung hingga <strong>{{ $spmb->tanggal_tutup->translatedFormat('l, d F Y - H:i') }} WIB</strong>. Segera lengkapi formulir sebelum kuota terpenuhi.
                  </p>
                @endif
              </div>
            @elseif ($status === 'belum_buka')
              <div class="p-5 rounded-2xl bg-blue-50 border border-blue-200 shadow-xs">
                <div class="flex items-center gap-2.5 mb-2 text-primary">
                  <i class="bi bi-hourglass-split text-lg"></i>
                  <span class="text-sm font-black uppercase tracking-wide">
                    Pendaftaran Segera Dibuka
                  </span>
                </div>
                @if ($spmb && $spmb->tanggal_buka)
                  <p class="text-xs md:text-sm text-slate-700 leading-relaxed">
                    Formulir pendaftaran online akan dibuka pada <strong>{{ $spmb->tanggal_buka->translatedFormat('l, d F Y - H:i') }} WIB</strong>
                    @if ($spmb->tanggal_tutup)
                      s/d <strong>{{ $spmb->tanggal_tutup->translatedFormat('d F Y - H:i') }} WIB</strong>
                    @endif.
                  </p>
                @endif
              </div>
            @else
              <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200 shadow-xs">
                <div class="flex items-center gap-2.5 mb-2 text-rose-600">
                  <i class="bi bi-lock-fill text-lg"></i>
                  <span class="text-sm font-black uppercase tracking-wide">
                    Pendaftaran Online Ditutup
                  </span>
                </div>
                <p class="text-xs md:text-sm text-rose-800 leading-relaxed">
                  {{ $spmb->pesan_tutup ?? 'Periode pendaftaran online SPMB saat ini sedang tidak dibuka. Silakan hubungi panitia melalui WhatsApp untuk informasi lebih lanjut.' }}
                </p>
              </div>
            @endif
          </div>

          <h2 class="text-2xl md:text-3xl font-black text-slate-900 mb-2">Alur Pendaftaran</h2>
          <p class="text-gray-500 mb-10 leading-relaxed">
            Ikuti langkah-langkah berikut untuk mendaftar sebagai peserta didik baru di SMK Senopati.
          </p>

          <div class="relative">
            {{-- Garis Vertikal --}}
            <div class="absolute left-4 top-2 bottom-2 w-0.5 bg-gray-200"></div>

            <div class="space-y-10">

              {{-- Langkah 1 --}}
              <div class="relative flex items-start gap-6 group" data-aos="fade-up">
                <div
                  class="relative z-10 shrink-0 w-8 h-8 rounded-full bg-primary border-2 border-gray-50 shadow-[0_0_10px_2px_rgba(54,116,181,0.7),0_0_20px_6px_rgba(54,116,181,0.35)] flex items-center justify-center text-white text-xs font-black group-hover:scale-110 transition-all duration-300">
                  1</div>
                <div class="pt-0.5">
                  <h3 class="text-lg font-black text-slate-900 mb-1">Datang Langsung / Isi Formulir Online</h3>
                  <p class="text-gray-500 leading-relaxed">Calon peserta didik atau orang tua/wali dapat datang langsung ke sekretariat pendaftaran SMK Senopati, menghubungi panitia melalui WhatsApp,
                    atau mengisi formulir pendaftaran secara online.</p>
                </div>
              </div>

              {{-- Langkah 2 --}}
              <div class="relative flex items-start gap-6 group" data-aos="fade-up">
                <div
                  class="relative z-10 shrink-0 w-8 h-8 rounded-full bg-primary border-2 border-gray-50 shadow-[0_0_10px_2px_rgba(54,116,181,0.7),0_0_20px_6px_rgba(54,116,181,0.35)] flex items-center justify-center text-white text-xs font-black group-hover:scale-110 transition-all duration-300">
                  2</div>
                <div class="pt-0.5">
                  <h3 class="text-lg font-black text-slate-900 mb-1">Pengisian Formulir & Penyerahan Berkas</h3>
                  <p class="text-gray-500 leading-relaxed">Mengisi data diri dengan lengkap serta menyerahkan atau mengunggah kelengkapan dokumen persyaratan berupa Kartu Keluarga (KK) dan Pas Foto.</p>
                </div>
              </div>

              {{-- Langkah 3 --}}
              <div class="relative flex items-start gap-6 group" data-aos="fade-up">
                <div
                  class="relative z-10 shrink-0 w-8 h-8 rounded-full bg-primary border-2 border-gray-50 shadow-[0_0_10px_2px_rgba(54,116,181,0.7),0_0_20px_6px_rgba(54,116,181,0.35)] flex items-center justify-center text-white text-xs font-black group-hover:scale-110 transition-all duration-300">
                  3</div>
                <div class="pt-0.5">
                  <h3 class="text-lg font-black text-slate-900 mb-1">Verifikasi Tanpa Tes</h3>
                  <p class="text-gray-500 leading-relaxed">Panitia akan melakukan pengecekan keabsahan dan kelengkapan dokumen. Tidak ada tes seleksi akademik, penerimaan dilakukan selama kuota masih
                    tersedia.</p>
                </div>
              </div>

              {{-- Langkah 4 --}}
              <div class="relative flex items-start gap-6 group" data-aos="fade-up">
                <div
                  class="relative z-10 shrink-0 w-8 h-8 rounded-full bg-primary border-2 border-gray-50 shadow-[0_0_10px_2px_rgba(54,116,181,0.7),0_0_20px_6px_rgba(54,116,181,0.35)] flex items-center justify-center text-white text-xs font-black group-hover:scale-110 transition-all duration-300">
                  4</div>
                <div class="pt-0.5">
                  <h3 class="text-lg font-black text-slate-900 mb-1">Penyelesaian Administrasi</h3>
                  <p class="text-gray-500 leading-relaxed">Setelah berkas dinyatakan lengkap, calon siswa menyelesaikan administrasi daftar ulang di sekolah dan resmi terdaftar sebagai peserta didik
                    baru di SMK Senopati.</p>
                </div>
              </div>

            </div>
          </div>

          {{-- TOMBOL AKSI KONDISIONAL --}}
          <div class="flex flex-wrap items-center gap-4 mt-10">
            @if ($status === 'aktif')
              {{-- Tombol Aktif ke Halaman Form Pendaftaran --}}
              <a href="{{ route('spmb.pendaftaran') }}"
                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-primary hover:bg-accent text-white font-black shadow-lg shadow-blue-200 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Daftar Online
              </a>
            @else
              {{-- Tombol Nonaktif saat Belum Buka / Selesai / Nonaktif --}}
              <span class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gray-200 text-gray-500 font-bold cursor-not-allowed select-none">
                <i class="bi bi-lock-fill"></i>
                {{ $status === 'belum_buka' ? 'Pendaftaran Belum Dibuka' : 'Pendaftaran Ditutup' }}
              </span>
            @endif

            {{-- Tombol WhatsApp --}}
            @if ($spmb && $spmb->kontak)
              <a href="https://wa.me/{{ $spmb->kontak }}?text={{ urlencode('Halo Admin SPMB SMK Senopati, saya ingin bertanya tentang pendaftaran peserta didik baru.') }}" target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-lg shadow-emerald-200 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                  <path
                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.472-.148-.67.15-.198.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.372-.025-.521-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.372-.01-.571-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                  <path
                    d="M12.001 2C6.478 2 2 6.478 2 12c0 1.821.487 3.53 1.338 5.003L2 22l5.13-1.32A9.947 9.947 0 0 0 12.001 22C17.523 22 22 17.523 22 12S17.523 2 12.001 2zm0 18.05a8.02 8.02 0 0 1-4.09-1.117l-.293-.174-3.043.783.812-2.967-.19-.304A8.02 8.02 0 1 1 20.02 12a8.03 8.03 0 0 1-8.019 8.05z" />
                </svg>
                Hubungi Admin
              </a>
            @endif
          </div>

        </div>

      </div>

    </div>
  </section>
@endsection
