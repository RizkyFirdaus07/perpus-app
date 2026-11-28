<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = useForm({
    nama: '',
    nis_nim: '',
    no_hp: '',
    foto: null,
});

const pratinjau = ref(null);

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
                    <button type="submit" :disabled="form.processing"
                        class="rounded-md bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700 disabled:opacity-50">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                    <Link href="/members" class="rounded-md bg-gray-200 px-4 py-2">Kembali</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
