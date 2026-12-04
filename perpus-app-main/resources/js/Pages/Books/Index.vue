<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import axios from 'axios';

const props = defineProps({ books: Object, search: String });
const page = usePage();
const keyword = ref(props.search ?? '');
const hasilCari = ref(null);
const sedangMencari = ref(false);
const pesanError = ref('');
let timer = null;
let permintaan = null;
const daftarBuku = computed(() => hasilCari.value ?? props.books.data);

async function ambilHasil() {
    if (permintaan) permintaan.abort();
    const controller = new AbortController();
    permintaan = controller;
    sedangMencari.value = true;
    pesanError.value = '';
    try {
        const respons = await axios.get(route('books.search'), {
            params: { q: keyword.value.trim() },
            signal: controller.signal,
        });
        if (!controller.signal.aborted) hasilCari.value = respons.data;
    } catch (error) {
        if (axios.isCancel(error) || error.code === 'ERR_CANCELED') return;
        pesanError.value = 'Pencarian gagal. Muat ulang halaman, lalu coba lagi.';
    } finally {
        if (!controller.signal.aborted) sedangMencari.value = false;
    }
}

watch(keyword, (nilai) => {
    clearTimeout(timer);
    if (permintaan) permintaan.abort();
    if (!nilai.trim()) {
        hasilCari.value = null;
        sedangMencari.value = false;
        pesanError.value = '';
        return;
    }
    timer = setTimeout(ambilHasil, 300);
});

function hapus(book) {
    if (confirm(`Yakin ingin menghapus buku "${book.judul}"?`)) {
        router.delete(route('books.destroy', book.id), {
            onSuccess: () => { if (keyword.value.trim()) ambilHasil(); },
        });
    }
}

onBeforeUnmount(() => {
    clearTimeout(timer);
    if (permintaan) permintaan.abort();
});
</script>

<template>
    <Head title="Data Buku" />
    <AuthenticatedLayout>
        <h1 class="mb-6 text-2xl font-bold text-gray-800">Data Buku</h1>
        <div v-if="page.props.flash?.success" class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800">{{ page.props.flash.success }}</div>
        <div v-if="page.props.flash?.error" class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-800">{{ page.props.flash.error }}</div>

        <div class="mb-4 flex flex-wrap items-center gap-3">
            <Link href="/books/create" class="rounded-md bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">+ Tambah Buku</Link>
            <input v-model="keyword" type="text" placeholder="Cari kode, judul, pengarang, atau penerbit..." class="w-72 rounded-md border border-gray-300 px-3 py-2" />
            <span v-if="sedangMencari" class="text-sm text-gray-500">Mencari...</span>
        </div>
        <p v-if="pesanError" class="mb-3 text-sm text-red-600">{{ pesanError }}</p>

        <div class="overflow-hidden rounded-lg bg-white shadow-sm">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="bg-gray-50 text-gray-700"><tr><th class="border px-4 py-3">Kode</th><th class="border px-4 py-3">Judul</th><th class="border px-4 py-3">Pengarang</th><th class="border px-4 py-3">Penerbit</th><th class="border px-4 py-3">Tahun</th><th class="border px-4 py-3">Stok</th><th class="border px-4 py-3">Aksi</th></tr></thead>
                <tbody>
                    <tr v-for="book in daftarBuku" :key="book.id" class="border-t hover:bg-gray-50">
                        <td class="border px-4 py-3">{{ book.kode_buku }}</td><td class="border px-4 py-3">{{ book.judul }}</td><td class="border px-4 py-3">{{ book.penulis }}</td><td class="border px-4 py-3">{{ book.penerbit ?? '-' }}</td><td class="border px-4 py-3">{{ book.tahun_terbit ?? '-' }}</td><td class="border px-4 py-3">{{ book.stok }}</td>
                        <td class="border px-4 py-3"><div class="flex gap-3"><Link :href="route('books.edit', book.id)" class="font-medium text-blue-600 hover:underline">Edit</Link><button type="button" class="font-medium text-red-600 hover:underline" @click="hapus(book)">Hapus</button></div></td>
                    </tr>
                    <tr v-if="daftarBuku.length === 0"><td colspan="7" class="border px-4 py-6 text-center text-gray-500">Tidak ada buku yang ditemukan.</td></tr>
                </tbody>
            </table>
        </div>
        <div v-if="!keyword.trim() && books.links.length > 3" class="mt-4 flex flex-wrap gap-1">
            <template v-for="link in books.links" :key="link.label">
                <Link v-if="link.url" :href="link.url" class="rounded border px-3 py-1 text-sm" :class="link.active ? 'bg-blue-600 text-white' : 'bg-white hover:bg-gray-100'" v-html="link.label" />
                <span v-else class="rounded border px-3 py-1 text-sm text-gray-400" v-html="link.label" />
            </template>
        </div>
    </AuthenticatedLayout>
</template>
