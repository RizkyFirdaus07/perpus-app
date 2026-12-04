<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { onBeforeUnmount, ref, watch } from 'vue';
import axios from 'axios';

const form = useForm({
    nama: '',
    nis_nim: '',
    no_hp: '',
    foto: null,
});

const pratinjau = ref(null);
const statusNis = ref('');
let timerNis = null;
let permintaanNis = null;

async function periksaNis() {
    if (permintaanNis) permintaanNis.abort();
    const controller = new AbortController();
    permintaanNis = controller;
    statusNis.value = 'memeriksa';
    try {
        const respons = await axios.get(route('members.cek-nis'), {
            params: { nis_nim: form.nis_nim.trim() },
            signal: controller.signal,
        });
        if (!controller.signal.aborted) statusNis.value = respons.data.tersedia ? 'tersedia' : 'terpakai';
    } catch (error) {
        if (axios.isCancel(error) || error.code === 'ERR_CANCELED') return;
        statusNis.value = 'gagal';
    }
}

watch(() => form.nis_nim, (nilai) => {
    clearTimeout(timerNis);
    if (permintaanNis) permintaanNis.abort();
    form.clearErrors('nis_nim');
    if (!nilai || !nilai.trim()) { statusNis.value = ''; return; }
    statusNis.value = 'memeriksa';
    timerNis = setTimeout(periksaNis, 300);
});

onBeforeUnmount(() => {
    clearTimeout(timerNis);
    if (permintaanNis) permintaanNis.abort();
});

function pilihFoto(event) {
    const berkas = event.target.files[0];
    form.foto = berkas ?? null;
    pratinjau.value = berkas ? URL.createObjectURL(berkas) : null;
}

function submit() {
    form.post(route('members.store'));
}
</script>

<template>
    <Head title="Tambah Anggota" />
    <AuthenticatedLayout>
        <div class="max-w-2xl">
            <h1 class="mb-6 text-2xl font-bold text-gray-800">Tambah Anggota</h1>

            <form @submit.prevent="submit" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
                <div>
                    <label class="mb-1 block font-medium">Nama</label>
                    <input v-model="form.nama" type="text"
                        class="w-full rounded-md border-gray-300" />
                    <div v-if="form.errors.nama" class="mt-1 text-sm text-red-600">{{ form.errors.nama }}</div>
                </div>

                <div>
                    <label class="mb-1 block font-medium">NIS/NIM</label>
                    <input v-model="form.nis_nim" type="text"
                        class="w-full rounded-md border-gray-300" />
                    <div v-if="statusNis === 'memeriksa'" class="mt-1 text-sm text-gray-500">Memeriksa NIS/NIM...</div>
                    <div v-else-if="statusNis === 'tersedia'" class="mt-1 text-sm text-green-600">NIS/NIM tersedia.</div>
                    <div v-else-if="statusNis === 'terpakai'" class="mt-1 text-sm text-red-600">NIS/NIM sudah terdaftar.</div>
                    <div v-else-if="statusNis === 'gagal'" class="mt-1 text-sm text-yellow-700">Pemeriksaan otomatis gagal. Server tetap memvalidasi saat disimpan.</div>
                    <div v-if="form.errors.nis_nim" class="mt-1 text-sm text-red-600">{{ form.errors.nis_nim }}</div>
                </div>

                <div>
                    <label class="mb-1 block font-medium">No. HP</label>
                    <input v-model="form.no_hp" type="text"
                        class="w-full rounded-md border-gray-300" />
                    <div v-if="form.errors.no_hp" class="mt-1 text-sm text-red-600">{{ form.errors.no_hp }}</div>
                </div>

                <div>
                    <label class="mb-1 block font-medium">Foto (JPG/PNG, maksimal 2 MB)</label>
                    <input type="file" accept="image/png, image/jpeg" @change="pilihFoto"
                        class="block w-full text-sm" />
                    <div v-if="form.errors.foto" class="mt-1 text-sm text-red-600">{{ form.errors.foto }}</div>
                    <img v-if="pratinjau" :src="pratinjau" alt="Pratinjau foto"
                        class="mt-3 h-32 w-32 rounded object-cover" />
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" :disabled="form.processing || statusNis === 'terpakai'"
                        class="rounded-md bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700 disabled:opacity-50">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                    <Link href="/members" class="rounded-md bg-gray-200 px-4 py-2">Kembali</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
