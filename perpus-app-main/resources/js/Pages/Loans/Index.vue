<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    loans: Object,
});
</script>

<template>
    <Head title="Data Peminjaman" />

    <AuthenticatedLayout>
        <div class="p-4">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Data Peminjaman</h1>
                    <p class="mt-1 text-sm text-gray-600">Daftar transaksi peminjaman buku perpustakaan.</p>
                </div>
                <Link
                    href="/loans/create"
                    class="rounded-md bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700"
                >
                    + Pinjam Buku
                </Link>
            </div>

            <div
                v-if="$page.props.flash?.success"
                class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800"
            >
                {{ $page.props.flash.success }}
            </div>

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table class="w-full border-collapse text-left text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="border px-4 py-3">Anggota</th>
                            <th class="border px-4 py-3">Buku</th>
                            <th class="border px-4 py-3">Tanggal Pinjam</th>
                            <th class="border px-4 py-3">Jatuh Tempo</th>
                            <th class="border px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="loan in loans.data" :key="loan.id" class="hover:bg-gray-50">
                            <td class="border px-4 py-3">
                                <div class="font-medium text-gray-800">{{ loan.member?.nama ?? 'Anggota tidak ditemukan' }}</div>
                                <div class="text-xs text-gray-500">{{ loan.member?.nis_nim ?? '-' }}</div>
                            </td>
                            <td class="border px-4 py-3">
                                <div class="font-medium text-gray-800">{{ loan.book?.judul ?? 'Buku tidak ditemukan' }}</div>
                                <div class="text-xs text-gray-500">{{ loan.book?.kode_buku ?? '-' }}</div>
                            </td>
                            <td class="border px-4 py-3">{{ loan.tanggal_pinjam }}</td>
                            <td class="border px-4 py-3">{{ loan.tanggal_kembali_rencana }}</td>
                            <td class="border px-4 py-3">
                                <span
                                    class="rounded-full px-2 py-1 text-xs font-semibold"
                                    :class="loan.status === 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'"
                                >
                                    {{ loan.status }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="loans.data.length === 0">
                            <td colspan="5" class="border px-4 py-8 text-center text-gray-500">
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="loans.links?.length" class="mt-4 flex flex-wrap gap-1">
                <template v-for="link in loans.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        class="rounded border px-3 py-2 text-sm"
                        :class="link.active ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'"
                        v-html="link.label"
                    />
                    <span
                        v-else
                        class="rounded border px-3 py-2 text-sm text-gray-400"
                        v-html="link.label"
                    />
                </template>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
