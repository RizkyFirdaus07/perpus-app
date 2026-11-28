<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    members: Object,
    search: String,
});

const page = usePage();
const keyword = ref(props.search ?? '');

function cari() {
    router.get('/members', { search: keyword.value }, { preserveState: true });
}

function hapus(member) {
    if (confirm(`Yakin ingin menghapus anggota "${member.nama}"?`)) {
        router.delete(route('members.destroy', member.id));
    }
}
</script>

<template>
    <Head title="Data Anggota" />

    <AuthenticatedLayout>
        <h1 class="mb-6 text-2xl font-bold text-gray-800">Data Anggota</h1>

        <div v-if="page.props.flash?.success"
            class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800">
            {{ page.props.flash.success }}
        </div>

        <div class="mb-4 flex flex-wrap items-center gap-3">
            <Link href="/members/create"
                class="rounded-md bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
                + Tambah Anggota
            </Link>
            <input v-model="keyword" @keyup.enter="cari" type="text"
                placeholder="Cari nama atau NIS/NIM..."
                class="w-72 rounded-md border border-gray-300 px-3 py-2" />
        </div>

        <div class="overflow-hidden rounded-lg bg-white shadow-sm">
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
                    <tr v-for="member in members.data" :key="member.id" class="border-t">
                        <td class="px-4 py-3">
                            <img v-if="member.foto" :src="`/storage/${member.foto}`"
                                alt="Foto anggota" class="h-16 w-16 rounded object-cover" />
                            <span v-else>-</span>
                        </td>
                        <td class="px-4 py-3">{{ member.nis_nim }}</td>
                        <td class="px-4 py-3">{{ member.nama }}</td>
                        <td class="px-4 py-3">{{ member.no_hp || '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-3">
                                <Link :href="route('members.edit', member.id)"
                                    class="font-medium text-blue-600 hover:underline">Edit</Link>
                                <button type="button" @click="hapus(member)"
                                    class="font-medium text-red-600 hover:underline">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="members.data.length === 0">
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Belum ada data anggota.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="members.links.length > 3" class="mt-4 flex flex-wrap gap-1">
            <template v-for="link in members.links" :key="link.label">
                <Link v-if="link.url" :href="link.url" v-html="link.label"
                    class="rounded border px-3 py-1 text-sm"
                    :class="link.active ? 'bg-blue-600 text-white' : 'bg-white hover:bg-gray-100'" />
                <span v-else v-html="link.label"
                    class="rounded border px-3 py-1 text-sm text-gray-400" />
            </template>
        </div>
    </AuthenticatedLayout>
</template>
