<?php
include 'koneksi.php';

// Query menggunakan nama kolom asli sesuai gambar structure database kamu
$queryUmum = mysqli_query($conn, "SELECT * FROM pengumuman WHERE kategori = 'umum' ORDER BY tanggal_post DESC");
$queryTugas = mysqli_query($conn, "SELECT * FROM pengumuman WHERE kategori = 'tugas' ORDER BY tanggal_post DESC");
?>

<div class="glass-card p-8 shadow-xl min-h-[500px] rounded-[3rem]">
    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
        <div>
            <h3 class="text-3xl font-black text-gray-800">Pusat Informasi</h3>
            <p class="text-indigo-500 font-bold uppercase tracking-widest text-[10px]">Update Terkini Kelas X PPLG 2</p>
        </div>

        <div class="flex bg-gray-100 p-1.5 rounded-2xl w-full md:w-auto shadow-inner">
            <button onclick="switchTab('umum')" id="btn-umum" class="tab-btn active-tab px-8 py-3 rounded-xl font-bold text-xs transition-all duration-300">
                📢 UMUM
            </button>
            <button onclick="switchTab('tugas')" id="btn-tugas" class="tab-btn px-8 py-3 rounded-xl font-bold text-xs transition-all duration-300">
                📝 TUGAS
            </button>
        </div>
    </div>

    <div id="content-umum" class="tab-content grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php if(mysqli_num_rows($queryUmum) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($queryUmum)): ?>
                <div class="bg-white border-l-[12px] border-indigo-500 p-6 rounded-[2rem] shadow-sm hover:shadow-xl transition-all group">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[10px] font-black text-indigo-400 uppercase tracking-tighter">
                            📅 <?= date('d M Y', strtotime($row['tanggal_post'])); ?>
                        </span>
                        <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-[9px] font-bold uppercase">Info</span>
                    </div>
                    <h4 class="text-xl font-extrabold text-gray-800 mb-2 group-hover:text-indigo-600 transition-colors">
                        <?= $row['judul_pengumuman']; ?>
                    </h4>
                    <p class="text-sm text-gray-500 leading-relaxed italic">"<?= $row['isi_pengumuman']; ?>"</p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-gray-400 py-10 col-span-2">Belum ada pengumuman umum ✨</p>
        <?php endif; ?>
    </div>

    <div id="content-tugas" class="tab-content hidden grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php if(mysqli_num_rows($queryTugas) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($queryTugas)): ?>
                <div class="bg-white border-l-[12px] border-rose-500 p-6 rounded-[2rem] shadow-sm hover:shadow-xl transition-all group relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-rose-500 text-white px-5 py-1.5 rounded-bl-2xl text-[10px] font-black uppercase tracking-widest shadow-md">
                        PENTING
                    </div>
                    
                    <span class="text-[10px] font-black text-rose-400 uppercase tracking-tighter">
                        🚀 Dikirim: <?= date('d M Y', strtotime($row['tanggal_post'])); ?>
                    </span>
                    <h4 class="text-xl font-extrabold text-gray-800 mt-2 mb-2 group-hover:text-rose-600 transition-colors uppercase">
                        <?= $row['judul_pengumuman']; ?>
                    </h4>
                    <p class="text-sm text-gray-600 leading-relaxed bg-rose-50/50 p-3 rounded-xl border border-rose-100">
                        <?= $row['isi_pengumuman']; ?>
                    </p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-gray-400 py-10 col-span-2">Tidak ada tugas saat ini. Santai dulu! 😎</p>
        <?php endif; ?>
    </div>
</div>

<style>
    .tab-btn { color: #94a3b8; cursor: pointer; }
    .active-tab { background: white; color: #4f46e5; box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1); transform: scale(1.05); }
    .tab-content.hidden { display: none; }
</style>

<script>
function switchTab(type) {
    // Sembunyikan semua konten
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    // Matikan semua tombol
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active-tab'));
    
    // Tampilkan konten yang dipilih
    document.getElementById('content-' + type).classList.remove('hidden');
    // Aktifkan tombol yang dipilih
    document.getElementById('btn-' + type).classList.add('active-tab');
}
</script>