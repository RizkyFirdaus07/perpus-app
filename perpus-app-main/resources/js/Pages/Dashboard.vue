<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BarChart from '@/Components/BarChart.vue';
import { Head } from '@inertiajs/vue3';

defineProps({ statistik: Object, grafik: Object });

function formatRupiah(angka) {
    return 'Rp' + Number(angka ?? 0).toLocaleString('id-ID');
}
</script>

<template>
    <Head title="Dashboard" />
    <AuthenticatedLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="mt-1 text-gray-600">Ringkasan Sistem Informasi Peminjaman Buku Perpustakaan Mini.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-lg border-l-4 border-blue-500 bg-white p-5 shadow-sm">
                <div class="text-sm text-gray-500">Judul Buku</div>
                <div class="text-3xl font-bold text-gray-800">{{ statistik.total_buku }}</div>
                <div class="text-xs text-gray-500">Total stok: {{ statistik.total_stok }} eksemplar</div>
            </div>
            <div class="rounded-lg border-l-4 border-green-500 bg-white p-5 shadow-sm">
                <div class="text-sm text-gray-500">Anggota</div>
                <div class="text-3xl font-bold text-gray-800">{{ statistik.total_anggota }}</div>
                <div class="text-xs text-gray-500">Terdaftar di perpustakaan</div>
            </div>
            <div class="rounded-lg border-l-4 border-yellow-500 bg-white p-5 shadow-sm">
                <div class="text-sm text-gray-500">Sedang Dipinjam</div>
                <div class="text-3xl font-bold text-gray-800">{{ statistik.sedang_dipinjam }}</div>
                <div class="text-xs" :class="statistik.terlambat > 0 ? 'text-red-600' : 'text-gray-500'">
                    {{ statistik.terlambat }} terlambat
                </div>
            </div>
            <div class="rounded-lg border-l-4 border-red-500 bg-white p-5 shadow-sm">
                <div class="text-sm text-gray-500">Total Denda</div>
                <div class="text-3xl font-bold text-gray-800">{{ formatRupiah(statistik.total_denda) }}</div>
                <div class="text-xs text-gray-500">Dari transaksi yang sudah dikembalikan</div>
            </div>
        </div>

        <div class="mt-4 rounded-lg bg-white p-5 shadow-sm">
            <h2 class="mb-3 font-semibold text-gray-800">Peminjaman 6 Bulan Terakhir</h2>
            <BarChart :label="grafik.label" :jumlah="grafik.jumlah" judul="Jumlah peminjaman" />
        </div>
    </AuthenticatedLayout>
</template>
