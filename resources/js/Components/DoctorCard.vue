<template>
    <div class="doctor-card">
        <h3>{{ doctor.name }}</h3>
        <p><strong>Especialidad:</strong> {{ doctor.specialty }}</p>
        <p><strong>Teléfono:</strong> {{ doctor.phone }}</p>
    </div>
</template>

<script setup>
// Este componente recibe un objeto 'doctor' como propiedad
const props = defineProps({
    doctor: Object,
});
</script>

<style scoped>
.doctor-card {
    border: 1px solid #ccc;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    background-color: #f9f9f9;
}
</style>
