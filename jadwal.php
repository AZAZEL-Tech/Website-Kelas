<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM jadwal_pelajaran ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'), jam_mulai ASC");
$jadwal = [];
while ($row = mysqli_fetch_assoc($query)) {
    $jadwal[$row['hari']][] = $row;
}
?>

<div class="glass-card p-8 shadow-xl">
    <div class="mb-8 border-b border-gray-100 pb-4">
        <h3 class="text-3xl font-black text-gray-800">Timeline Pelajaran</h3>
        <p class="text-indigo-500 font-bold uppercase tracking-widest text-sm">Kelas X PPLG-2 • SMKN 1 Cirebon</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $hari) : ?>
        <div class="bg-white rounded-[2.5rem] p-2 shadow-sm border border-gray-50 overflow-hidden">
            <div class="bg-indigo-600 p-5 rounded-[2rem] text-center mb-4 shadow-lg shadow-indigo-200">
                <h4 class="text-xl font-bold text-white"><?= $hari; ?></h4>
            </div>

            <div class="px-4 pb-6 space-y-4">
                <?php if (isset($jadwal[$hari])) : ?>
                    <?php foreach ($jadwal[$hari] as $index => $item) : ?>
                    <div class="relative pl-8 border-l-2 border-dashed border-indigo-100 pb-2">
                        <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-indigo-500 border-4 border-white"></div>
                        
                        <div class="bg-gray-50 p-4 rounded-2xl hover:bg-indigo-50 transition-all border border-transparent hover:border-indigo-100 group">
                            <div class="flex justify-between items-start">
                                <span class="text-[10px] font-black text-indigo-400 uppercase">Jam Ke-<?= $index + 1; ?></span>
                                <span class="text-[11px] font-bold text-gray-400 bg-white px-2 py-1 rounded-lg">
                                    <?= date("H:i", strtotime($item['jam_mulai'])); ?>
                                </span>
                            </div>
                            <h5 class="font-bold text-gray-800 mt-1 group-hover:text-indigo-700 transition-colors"><?= $item['mata_pelajaran']; ?></h5>
                            <p class="text-[11px] text-gray-400 italic"><?= $item['guru_pengampu']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="text-center text-gray-300 py-10 italic">Data kosong</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>