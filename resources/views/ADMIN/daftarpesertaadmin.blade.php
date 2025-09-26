<!DOCTYPE html>
<html lang="id" xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Menu Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-900">

  <div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-[#2994A4] text-white flex flex-col" 
           x-data="{ kepesertaan:false, mitra:false, kepensiunan:false, master:false }">

      <!-- Header -->
      <div class="p-4 text-lg font-bold border-b border-white/20">
        DANA PENSIUN <br> SEKOLAH KRISTEN
      </div>

      <!-- Menu -->
      <nav class="flex-1 px-4 space-y-2">
        <!-- Home -->
        <a href="/menuadmin" class="flex items-center space-x-2 px-3 py-2 hover:bg-cyan-800 rounded">
          <span>🏠</span> <span>Home</span>
        </a>

        <!-- Peserta -->
            <a href="/daftarpesertaadmin" class="block px-3 py-1 bg-gray-200 text-black rounded">
                <span>👤</span> <span>Peserta</span>
            </a>

        <!-- Kepesertaan Dropdown -->
            <div>
                <button @click="kepesertaan = !kepesertaan" class="w-full flex justify-between items-center px-3 py-2 hover:bg-cyan-800 rounded">
                    <span class="flex items-center space-x-2">
                        <span>🧾</span> <span>Kepesertaan</span>
                    </span>
                    <span x-text="mitra ? '▾' : '▸'"></span>
                </button>
                <div x-show="kepesertaan" class="pl-10 mt-1 space-y-1" x-cloak>
                    <a href="/iuranpesertaadmin" class="block px-3 py-1 hover:bg-cyan-800 rounded">Iuran Peserta</a>
                    <a href="#" class="block px-3 py-1 hover:bg-cyan-800 rounded">Simulasi Kepersetaan & Manfaat Pensiun</a>
                </div>
            </div>


          <!-- Mitra Dropdown -->
            <div>
                <button @click="mitra = !mitra" class="w-full flex justify-between items-center px-3 py-2 hover:bg-cyan-800 rounded">
                    <span class="flex items-center space-x-2">
                        <span>🤝</span> <span>Mitra</span>
                    </span>
                <span x-text="mitra ? '▾' : '▸'"></span>
                </button>
                <div x-show="mitra" class="pl-10 mt-1 space-y-1" x-cloak>
                    <a href="/mitra&sekolahadmin"  class="block px-3 py-1 hover:bg-cyan-800 rounded">Mitra & Sekolah</a>
                    <a href="/nilaiaktuariaadmin" class="block px-3 py-1 hover:bg-cyan-800 rounded">Nilai Aktuaria</a>
                </div>
            </div>

         <!-- Kepensiunan Dropdown -->
            <div>
                <button @click="kepensiunan = !kepensiunan" class="w-full flex justify-between items-center px-3 py-2 hover:bg-cyan-800 rounded">
                    <span class="flex items-center space-x-2">
                        <span>📑</span> <span>Kepensiunan</span>
                    </span>
                    <span x-text="mitra ? '▾' : '▸'"></span>
                </button>
                <div x-show="kepensiunan" class="pl-10 mt-1 space-y-1" x-cloak>
                    <a href="/pengajuanpensiunadmin" class="block px-3 py-1 hover:bg-cyan-800 rounded">Pengajuan Pensiun</a>
                    <a href="#" class="block px-3 py-1 hover:bg-cyan-800 rounded">Perubahan Pensiun</a>
                    <a href="/daftarpensiunadmin" class="block px-3 py-1 hover:bg-cyan-800 rounded">Lihat Pensiun</a>
                    <a href="/pemberianmanfaatadmin" class="block px-3 py-1 hover:bg-cyan-800 rounded">Manfaat</a>
                    <a href="/riwayatmanfaatadmin" class="block px-3 py-1 hover:bg-cyan-800 rounded">Riwayat</a>
                    <a href="/daftarterminasiadmin" class="block px-3 py-1 hover:bg-cyan-800 rounded">Daftar Terminasi</a>
                </div>
        </div>

        <!-- Master -->
        <div>
          <button @click="master = !master" 
                  class="w-full flex justify-between items-center px-3 py-2 hover:bg-cyan-800 rounded">
            <span class="flex items-center space-x-2">
              <span>⚙️</span> <span>Master</span>
            </span>
            <span x-text="master ? '▾' : '▸'"></span>
          </button>
          <div x-show="master" class="pl-10 mt-1 space-y-1" x-cloak>
            <a href="/users" class="block px-3 py-1 hover:bg-cyan-800 rounded">Users</a>
            <a href="/roles" class="block px-3 py-1 hover:bg-cyan-800 rounded">Roles</a>
          </div>
        </div>

        <!-- Logout -->
        <a href="/login" class="flex items-center space-x-2 px-3 py-2 hover:bg-cyan-800 rounded">
          <span>🚪</span> <span>Logout</span>
        </a>
      </nav>

      <!-- Footer -->
      <div class="p-4 text-xs border-t border-white/20">
        Gedung Fakultas Teknologi Informasi <br />
        Universitas Kristen Satya Wacana <br />
        Jl. Dr. O. Notohamidjojo, Salatiga <br />
        <a href="mailto:ftik@uksw.edu" class="underline">ftik@uksw.edu</a>
      </div>
    </aside>

    <!--konten-->
      <main class="flex-1 p-6 bg-gray-100 overflow-y-auto">
    <div class="bg-white rounded-lg shadow p-6">
      <h1 class="text-2xl font-bold text-center mb-6">Daftar Peserta</h1>

      <div class="mb-4">
        <a href="/pendaftaranpesertaadmin" class="px-4 py-2 bg-teal-600 text-white rounded hover:bg-teal-700 flex items-center space-x-2">
          <span>➕</span>
          <span>Add Peserta</span>
        </a>
      </div>

      <div class="flex flex-wrap items-center gap-2 mb-4">
        <select class="border rounded px-3 py-2">
          <option>Nomor</option>
          <option>Nama</option>
          <option>Mitra</option>
        </select>
        <input type="text" placeholder="Masukkan data peserta yang ingin dicari" class="flex-1 border rounded px-3 py-2">
        <button class="bg-cyan-600 text-white px-4 py-2 rounded hover:bg-cyan-700">Cari Peserta</button>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow rounded">
          <thead class="bg-teal-600 text-white">
            <tr>
              <th class="px-4 py-2">No</th>
              <th class="px-4 py-2">No Peserta</th>
              <th class="px-4 py-2">Nama Peserta</th>
              <th class="px-4 py-2">Mitra</th>
              <th class="px-4 py-2">Unit</th>
              <th class="px-4 py-2">Status Kartu Peserta</th>
              <th class="px-4 py-2">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-t">
              <td class="px-4 py-2">1</td>
              <td class="px-4 py-2">123</td>
              <td class="px-4 py-2">Threcia</td>
              <td class="px-4 py-2">Wanita</td>
              <td class="px-4 py-2">Sengata</td>
              <td class="px-4 py-2">Belum Tercetak</td>
              <td class="px-4 py-2 space-x-2">
                <a href="/ubahpesertaadmin" class="px-3 py-1 bg-teal-600 text-white text-sm rounded hover:bg-teal-700">Ubah</a>
                <a href="#" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">Hapus</a>
                <a href="/detailpesertaadmin" class="px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">Detail</a>
              </td>
            </tr>
            <tr class="border-t">
              <td class="px-4 py-2">2</td>
              <td class="px-4 py-2">124</td>
              <td class="px-4 py-2">Ivan</td>
              <td class="px-4 py-2">Pria</td>
              <td class="px-4 py-2">Jogja</td>
              <td class="px-4 py-2">Belum Tercetak</td>
              <td class="px-4 py-2 space-x-2">
                <a href="/ubahpesertaadmin" class="px-3 py-1 bg-teal-600 text-white text-sm rounded hover:bg-teal-700">Ubah</a>
                <a href="#" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">Hapus</a>
                <a href="/detailpesertaadmin" class="px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">Detail</a>
              </td>
            </tr>
            <tr class="border-t">
              <td class="px-4 py-2">3</td>
              <td class="px-4 py-2">125</td>
              <td class="px-4 py-2">Filbert</td>
              <td class="px-4 py-2">Pria</td>
              <td class="px-4 py-2">Jakarta</td>
              <td class="px-4 py-2">Belum Tercetak</td>
             <td class="px-4 py-2 space-x-2">
  <a href="/ubahpesertaadmin" 
     class="px-3 py-1 bg-teal-600 text-white text-sm rounded hover:bg-teal-700">
     Ubah
  </a>
  <a href="#" 
     class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
     Hapus
  </a>
  <a href="/detailpesertaadmin" 
     class="px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
     Detail
  </a>
</td>

            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</body>
</html>