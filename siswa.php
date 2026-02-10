<?php
include 'koneksi.php';

/** * Logika Query:
 * 1. FIELD(jabatan, ...) mengatur hierarki jabatan.
 * 2. nis ASC memastikan anggota biasa diurutkan sesuai nomor urut di absen.
 */
$query = mysqli_query($conn, "SELECT * FROM siswa ORDER BY 
    FIELD(jabatan, 'Wali Kelas', 'Ketua Kelas', 'Wakil Ketua', 'Sekretaris', 'Bendahara', 'Anggota'), 
    nis ASC");
?>

<div class="glass-card p-8 shadow-xl">
    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
        <div>
            <h3 class="text-3xl font-black text-gray-800 tracking-tight">Daftar Anggota Kelas</h3>
            <p class="text-indigo-500 font-bold uppercase tracking-[0.3em] text-[10px]">X PPLG 2 • SMKN 1 Cirebon</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-2xl text-xs font-bold border border-indigo-100">
                <?= mysqli_num_rows($query); ?> Personil
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php while($data = mysqli_fetch_assoc($query)) : ?>
        <div class="bg-white border border-gray-50 p-6 rounded-[3rem] shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 text-center group relative overflow-hidden">
            
            <?php if($data['jabatan'] == 'Anggota'): ?>
                <div class="absolute top-6 left-6 text-gray-100 font-black text-4xl group-hover:text-indigo-50 transition-colors">
                    #<?= substr($data['nis'], -2); // Mengambil 2 angka terakhir NIS sebagai nomor urut ?>
                </div>
            <?php endif; ?>

            <div class="relative inline-block mb-4 z-10">
                <div class="w-32 h-32 rounded-[2.5rem] overflow-hidden border-4 border-white shadow-md group-hover:border-indigo-400 transition-all duration-300">
                    <?php 
                    $foto = !empty($data['foto']) ? $data['foto'] : 'default-avatar.png'; 
                    ?>
                    <img src="img/<?= $foto; ?>" alt="<?= $data['nama_siswa']; ?>" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-1 -right-1 <?= $data['jenis_kelamin'] == 'L' ? 'bg-blue-500' : 'bg-pink-500' ?> w-6 h-6 rounded-full border-4 border-white shadow-sm"></div>
            </div>

            <h4 class="text-lg font-extrabold text-gray-800 mb-1 leading-tight px-2 h-12 flex items-center justify-center z-10 relative">
                <?= $data['nama_siswa']; ?>
            </h4>
            <p class="text-[10px] font-bold text-gray-400 mb-4 tracking-widest uppercase">NIS: <?= $data['nis']; ?></p>
            
            <?php 
                $jabatan = $data['jabatan'];
                $colorClass = "bg-gray-100 text-gray-400"; 
                
                // Styling Warna Berdasarkan Jabatan
                switch($jabatan) {
                    case 'Wali Kelas': $colorClass = "bg-indigo-600 text-white ring-4 ring-indigo-50"; break;
                    case 'Ketua Kelas': $colorClass = "bg-rose-500 text-white shadow-lg shadow-rose-100"; break;
                    case 'Wakil Ketua': $colorClass = "bg-orange-400 text-white shadow-lg shadow-orange-100"; break;
                    case 'Sekretaris': $colorClass = "bg-emerald-500 text-white shadow-lg shadow-emerald-100"; break;
                    case 'Bendahara': $colorClass = "bg-amber-400 text-white shadow-lg shadow-amber-100"; break;
                }
            ?>
            <span class="<?= $colorClass; ?> px-5 py-2 rounded-2xl text-[9px] font-black tracking-[0.15em] uppercase transition-all duration-300">
                <?= $jabatan; ?>
            </span>

            <div class="mt-6 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                <button class="w-full bg-gray-900 text-white py-3 rounded-2xl font-bold text-[10px] uppercase tracking-widest hover:bg-indigo-600 transition-colors shadow-xl">
                    Detail Siswa
                </button>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>