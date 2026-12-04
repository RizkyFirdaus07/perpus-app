```vue
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import axios from 'axios';

const props = defineProps({ members: Object, search: String });
const page = usePage();

const keyword = ref(props.search ?? '');
const hasilCari = ref(null);
const sedangMencari = ref(false);
const pesanError = ref('');
let timer = null;
let permintaan = null;

const daftarAnggota = computed(() => hasilCari.value ?? props.members.data);

function alamatFoto(member) {
    if (!member.foto) return null;

    // Mendukung nama file maupun path members/nama-file.jpg
    return `/storage/${String(member.foto).replace(/^\/+/, '')}`;
}

function fotoGagal(event) {
    event.target.style.display = 'none';
    event.target.nextElementSibling.style.display = 'flex';
}

async function ambilHasil() {
    if (permintaan) permintaan.abort();

    const controller = new AbortController();
    permintaan = controller;
    sedangMencari.value = true;
    pesanError.value = '';

    try {
        const respons = await axios.get(route('members.search'), {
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

function hapus(member) {
    if (confirm(`Yakin ingin menghapus anggota "${member.nama}"?`)) {
        router.delete(route('members.destroy', member.id), {
            onSuccess: () => {
                if (keyword.value.trim()) ambilHasil();
            },
        });
    }
}

onBeforeUnmount(() => {
    clearTimeout(timer);
    if (permintaan) permintaan.abort();
});
</script>

<template>
    <Head title="Data Anggota" />

    <AuthenticatedLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Data Anggota</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola informasi dan foto anggota perpustakaan.</p>
        </div>

        <div v-if="page.props.flash?.success"
            class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800">
            {{ page.props.flash.success }}
        </div>

        <div class="mb-4 flex flex-wrap items-center gap-3">
            <Link href="/members/create"
                class="rounded-md bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
                + Tambah Anggota
            </Link>

            <input
                v-model="keyword"
                type="text"
                placeholder="Cari nama atau NIS/NIM..."
                class="w-72 rounded-md border border-gray-300 px-3 py-2"
            />

            <span v-if="sedangMencari" class="text-sm text-gray-500">
                Mencari...
            </span>
        </div>

        <p v-if="pesanError" class="mb-3 text-sm text-red-600">
            {{ pesanError }}
        </p>

        <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">Foto</th>
                        <th class="px-4 py-3">NIS/NIM</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">No. HP</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr v-for="member in daftarAnggota"
                        :key="member.id"
                        class="border-t hover:bg-gray-50">

                        <td class="px-4 py-3">
                            <div class="relative h-16 w-16 overflow-hidden rounded-lg bg-gray-100">
                                <img
                                    v-if="member.foto"
                                    :src="alamatFoto(member)"
                                    alt="Foto anggota"
                                    class="h-full w-full object-cover"
                                    @error="fotoGagal"
                                />

                                <div
                                    class="flex h-full w-full items-center justify-center text-xs text-gray-400"
                                    :style="{ display: member.foto ? 'none' : 'flex' }">
                                    Tidak ada foto
                                </div>
                            </div>
                        </td>

                        <td class="px-4 py-3">{{ member.nis_nim }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800">{{ member.nama }}</td>
                        <td class="px-4 py-3">{{ member.no_hp || '-' }}</td>

                        <td class="px-4 py-3">
                            <div class="flex gap-3">
                                <Link
                                    :href="route('members.edit', member.id)"
                                    class="font-medium text-blue-600 hover:underline">
                                    Edit
                                </Link>

                                <button
                                    type="button"
                                    @click="hapus(member)"
                                    class="font-medium text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr v-if="daftarAnggota.length === 0">
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Tidak ada anggota yang ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="!keyword.trim() && members.links.length > 3"
            class="mt-4 flex flex-wrap gap-1">
            <template v-for="link in members.links" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    v-html="link.label"
                    class="rounded border px-3 py-1 text-sm"
                    :class="link.active ? 'bg-blue-600 text-white' : 'bg-white hover:bg-gray-100'"
                />

                <span
                    v-else
                    v-html="link.label"
                    class="rounded border px-3 py-1 text-sm text-gray-400"
                />
            </template>
        </div>
    </AuthenticatedLayout>
</template>
```