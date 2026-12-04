<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { onBeforeUnmount, ref, watch } from 'vue';
import axios from 'axios';

const form = useForm({
    kode_buku: '',
    judul: '',
    pengarang: '',
    penerbit: '',
    tahun: '',
    stok: 0,
});

const statusKode = ref('');
let timerKode = null;
let permintaanKode = null;

async function periksaKode() {
    if (permintaanKode) permintaanKode.abort();
    const controller = new AbortController();
    permintaanKode = controller;
    statusKode.value = 'memeriksa';
    try {
        const respons = await axios.get(route('books.cek-kode'), {
            params: { kode_buku: form.kode_buku.trim() },
            signal: controller.signal,
        });
        if (!controller.signal.aborted) statusKode.value = respons.data.tersedia ? 'tersedia' : 'terpakai';
    } catch (error) {
        if (axios.isCancel(error) || error.code === 'ERR_CANCELED') return;
        statusKode.value = 'gagal';
    }
}

watch(() => form.kode_buku, (nilai) => {
    clearTimeout(timerKode);
    if (permintaanKode) permintaanKode.abort();
    form.clearErrors('kode_buku');
    if (!nilai || !nilai.trim()) { statusKode.value = ''; return; }
    statusKode.value = 'memeriksa';
    timerKode = setTimeout(periksaKode, 300);
});

onBeforeUnmount(() => {
    clearTimeout(timerKode);
    if (permintaanKode) permintaanKode.abort();
});

function submit() {
    form.post(route('books.store'));
}
</script>

<template>
    <Head title="Tambah Buku" />

    <AuthenticatedLayout>
        <div class="mx-auto max-w-3xl">

            <!-- Judul halaman -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Tambah Buku
                </h1>

                <p class="mt-1 text-gray-600">
                    Masukkan informasi buku baru.
                </p>
            </div>

            <!-- Form tambah buku -->
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <form @submit.prevent="submit" class="space-y-5">

                    <!-- Kode Buku -->
                    <div>
                        <label class="mb-1 block font-medium text-gray-700">
                            Kode Buku
                        </label>

                        <input
                            v-model="form.kode_buku"
                            type="text"
                            placeholder="Contoh: BK002"
                            class="w-full rounded-md border border-gray-300 p-3"
                            required
                        />

                        <p v-if="statusKode === 'memeriksa'" class="mt-1 text-sm text-gray-500">Memeriksa kode buku...</p>
                        <p v-else-if="statusKode === 'tersedia'" class="mt-1 text-sm text-green-600">Kode buku tersedia.</p>
                        <p v-else-if="statusKode === 'terpakai'" class="mt-1 text-sm text-red-600">Kode buku sudah digunakan.</p>
                        <p v-else-if="statusKode === 'gagal'" class="mt-1 text-sm text-yellow-700">Pemeriksaan otomatis gagal. Server tetap memvalidasi saat disimpan.</p>
                        <p v-if="form.errors.kode_buku" class="mt-1 text-sm text-red-600">{{ form.errors.kode_buku }}</p>
                    </div>

                    <!-- Judul Buku -->
                    <div>
                        <label class="mb-1 block font-medium text-gray-700">
                            Judul Buku
                        </label>

                        <input
                            v-model="form.judul"
                            type="text"
                            placeholder="Masukkan judul buku"
                            class="w-full rounded-md border border-gray-300 p-3"
                            required
                        />

                        <p
                            v-if="form.errors.judul"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.judul }}
                        </p>
                    </div>

                    <!-- Pengarang -->
                    <div>
                        <label class="mb-1 block font-medium text-gray-700">
                            Pengarang
                        </label>

                        <input
                            v-model="form.pengarang"
                            type="text"
                            placeholder="Masukkan nama pengarang"
                            class="w-full rounded-md border border-gray-300 p-3"
                            required
                        />

                        <p
                            v-if="form.errors.pengarang"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.pengarang }}
                        </p>
                    </div>

                    <!-- Penerbit -->
                    <div>
                        <label class="mb-1 block font-medium text-gray-700">
                            Penerbit
                        </label>

                        <input
                            v-model="form.penerbit"
                            type="text"
                            placeholder="Masukkan nama penerbit"
                            class="w-full rounded-md border border-gray-300 p-3"
                        />

                        <p
                            v-if="form.errors.penerbit"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.penerbit }}
                        </p>
                    </div>

                    <!-- Tahun Terbit -->
                    <div>
                        <label class="mb-1 block font-medium text-gray-700">
                            Tahun Terbit
                        </label>

                        <input
                            v-model="form.tahun"
                            type="number"
                            min="1000"
                            max="9999"
                            placeholder="Contoh: 2025"
                            class="w-full rounded-md border border-gray-300 p-3"
                        />

                        <p
                            v-if="form.errors.tahun"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.tahun }}
                        </p>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="mb-1 block font-medium text-gray-700">
                            Stok
                        </label>

                        <input
                            v-model.number="form.stok"
                            type="number"
                            min="0"
                            class="w-full rounded-md border border-gray-300 p-3"
                            required
                        />

                        <p
                            v-if="form.errors.stok"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.stok }}
                        </p>
                    </div>

                    <!-- Tombol Simpan dan Kembali -->
                    <div class="flex flex-wrap gap-3 border-t pt-5">

                        <button
                            type="submit"
                            :disabled="form.processing || statusKode === 'terpakai'"
                            class="rounded-md bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            {{
                                form.processing
                                    ? 'Menyimpan...'
                                    : 'Simpan Buku'
                            }}
                        </button>

                        <Link
                            href="/books"
                            class="rounded-md bg-gray-200 px-6 py-3 font-semibold text-gray-800 hover:bg-gray-300"
                        >
                            Kembali
                        </Link>

                    </div>

                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
