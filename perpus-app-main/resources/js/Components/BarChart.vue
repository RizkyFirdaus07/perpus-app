<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import Chart from 'chart.js/auto';

const props = defineProps({
    label: { type: Array, default: () => [] },
    jumlah: { type: Array, default: () => [] },
    judul: { type: String, default: 'Jumlah peminjaman' },
});

const kanvas = ref(null);
let grafik = null;

onMounted(() => {
    grafik = new Chart(kanvas.value, {
        type: 'bar',
        data: {
            labels: [...props.label],
            datasets: [{
                label: props.judul,
                data: [...props.jumlah],
                backgroundColor: '#3b82f6',
                borderRadius: 5,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
        },
    });
});

onBeforeUnmount(() => grafik?.destroy());
</script>

<template>
    <div class="h-64"><canvas ref="kanvas"></canvas></div>
</template>
