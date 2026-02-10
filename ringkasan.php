<?php
include 'koneksi.php';

// Fungsi untuk ambil nama berdasarkan jabatan
function getNama($conn, $jabatan) {
    $q = mysqli_query($conn, "SELECT nama_siswa FROM siswa WHERE jabatan = '$jabatan' LIMIT 1");
    $row = mysqli_fetch_assoc($q);
    return $row ? $row['nama_siswa'] : '-';
}
?>

<div class="glass-card p-10 shadow-xl mt-8 bg-white/50 backdrop-blur-md rounded-[3rem]">
    <h3 class="text-3xl font-black text-center text-gray-800 mb-10 uppercase tracking-widest">Struktur Organisasi X PPLG 2</h3>

    <div class="flex flex-col items-center">
        
        <div class="group flex flex-col items-center mb-8">
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-[2px] rounded-[2.2rem] shadow-lg transform group-hover:scale-105 transition-all">
                <div class="bg-white px-8 py-6 rounded-[2.1rem] text-center w-72">
                    <p class="text-[10px] font-black uppercase tracking-widest text-indigo-500 mb-1">Wali Kelas</p>
                    <h4 class="text-md font-bold text-gray-800">Afika Awwaliyah Rozzaq, S.Pd.</h4>
                </div>
            </div>
            <div class="w-1 h-8 bg-indigo-200"></div>
        </div>

        <div class="group flex flex-col items-center mb-8">
            <div class="bg-rose-500 p-[2px] rounded-[2.2rem] shadow-lg transform group-hover:scale-105 transition-all">
                <div class="bg-white px-8 py-6 rounded-[2.1rem] text-center w-64">
                    <p class="text-[10px] font-black uppercase tracking-widest text-rose-500 mb-1">Ketua Kelas</p>
                    <h4 class="text-md font-bold text-gray-800"><?= getNama($conn, 'Ketua Kelas'); ?></h4>
                </div>
            </div>
            <div class="w-1 h-8 bg-rose-200"></div>
        </div>

        <div class="group flex flex-col items-center mb-12">
            <div class="bg-orange-400 p-[2px] rounded-[2.2rem] shadow-lg transform group-hover:scale-105 transition-all">
                <div class="bg-white px-8 py-6 rounded-[2.1rem] text-center w-64">
                    <p class="text-[10px] font-black uppercase tracking-widest text-orange-500 mb-1">Wakil Ketua</p>
                    <h4 class="text-md font-bold text-gray-800"><?= getNama($conn, 'Wakil Ketua'); ?></h4>
                </div>
            </div>
            <div class="w-[80%] h-1 bg-gray-200 relative">
                <div class="absolute left-0 w-1 h-8 bg-gray-200"></div>
                <div class="absolute right-0 w-1 h-8 bg-gray-200"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 w-full max-w-4xl px-4">
            
            <div class="flex flex-col items-center space-y-4">
                <h5 class="text-xs font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 px-4 py-1 rounded-full">Sekretaris</h5>
                <div class="grid grid-cols-2 gap-4 w-full">
                    <div class="bg-white border-2 border-emerald-100 p-4 rounded-[1.8rem] shadow-sm text-center">
                        <p class="text-[9px] font-bold text-emerald-400 uppercase">Sekretaris 1</p>
                        <h6 class="text-xs font-bold text-gray-700"><?= getNama($conn, 'Sekretaris 1'); ?></h6>
                    </div>
                    <div class="bg-white border-2 border-emerald-100 p-4 rounded-[1.8rem] shadow-sm text-center">
                        <p class="text-[9px] font-bold text-emerald-400 uppercase">Sekretaris 2</p>
                        <h6 class="text-xs font-bold text-gray-700"><?= getNama($conn, 'Sekretaris 2'); ?></h6>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center space-y-4">
                <h5 class="text-xs font-black text-amber-600 uppercase tracking-widest bg-amber-50 px-4 py-1 rounded-full">Bendahara</h5>
                <div class="grid grid-cols-2 gap-4 w-full">
                    <div class="bg-white border-2 border-amber-100 p-4 rounded-[1.8rem] shadow-sm text-center">
                        <p class="text-[9px] font-bold text-amber-500 uppercase">Bendahara 1</p>
                        <h6 class="text-xs font-bold text-gray-700"><?= getNama($conn, 'Bendahara 1'); ?></h6>
                    </div>
                    <div class="bg-white border-2 border-amber-100 p-4 rounded-[1.8rem] shadow-sm text-center">
                        <p class="text-[9px] font-bold text-amber-500 uppercase">Bendahara 2</p>
                        <h6 class="text-xs font-bold text-gray-700"><?= getNama($conn, 'Bendahara 2'); ?></h6>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>