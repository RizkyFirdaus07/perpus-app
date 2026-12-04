<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    members: Array,
    books: Array,
});

const form = useForm({
    member_id: '',
    book_id: '',
});

function submit() {
    form.post(route('loans.store'));
}
</script>

<template>
    <Head title="Pinjam Buku" />

    <AuthenticatedLayout>
        <div class="mx-auto max-w-3xl p-4">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Pinjam Buku</h1>
                <p class="mt-1 text-gray-600">
                    Pilih anggota dan buku yang masih memiliki stok.
                </p>
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label for="member_id" class="mb-1 block font-medium text-gray-700">
                            Anggota
                        </label>
                        <select
                            id="member_id"
                            v-model="form.member_id"
                            class="w-full rounded-md border border-gray-300 p-3"
                        >
                            <option value="" disabled>-- Pilih anggota --</option>
                            <option
                                v-for="member in members"
                                :key="member.id"
                                :value="member.id"
                            >
                                {{ member.nama }} ({{ member.nis_nim }})
                            </option>
                        </select>
                        <p v-if="form.errors.member_id" class="mt-1 text-sm text-red-600">
                            {{ form.errors.member_id }}
                        </p>
                        <p v-if="members.length === 0" class="mt-1 text-sm text-yellow-700">
                            Belum ada anggota. Tambahkan anggota melalui menu Data Anggota.
                        </p>
                    </div>

                    <div>
                        <label for="book_id" class="mb-1 block font-medium text-gray-700">
                            Buku
                        </label>
                        <select
                            id="book_id"
                            v-model="form.book_id"
                            class="w-full rounded-md border border-gray-300 p-3"
                        >
                            <option value="" disabled>-- Pilih buku --</option>
                            <option
                                v-for="book in books"
                                :key="book.id"
                                :value="book.id"
                            >
                                {{ book.judul }} ({{ book.kode_buku }}, stok: {{ book.stok }})
                            </option>
                        </select>
                        <p v-if="form.errors.book_id" class="mt-1 text-sm text-red-600">
                            {{ form.errors.book_id }}
                        </p>
                        <p v-if="books.length === 0" class="mt-1 text-sm text-yellow-700">
                            Tidak ada buku dengan stok tersedia. Tambahkan stok melalui menu Data Buku.
                        </p>
                    </div>

                    <div class="rounded-md bg-blue-50 p-4 text-sm text-blue-800">
                        Tanggal pinjam diisi otomatis oleh sistem. Jatuh tempo adalah 7 hari setelah tanggal pinjam.
                    </div>

                    <div class="flex flex-wrap gap-3 border-t pt-5">
                        <button
                            type="submit"
                            :disabled="form.processing || members.length === 0 || books.length === 0"
                            class="rounded-md bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Peminjaman' }}
                        </button>
                        <Link
                            href="/loans"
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
