<template>
    <div class="p-8">
        <h1 class="text-3xl font-bold mb-6">Perfil del Médico</h1>
        
        <div v-if="loading">Cargando...</div>
        <div v-else-if="error" class="text-red-600">{{ error }}</div>
        <div v-else>
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h2 class="text-2xl font-bold">{{ doctorData.name }}</h2>
                <p>Email: {{ doctorData.email }}</p>
                <p>Teléfono: {{ doctorData.telephone }}</p>
                <p>Especialidad: {{ doctorData.medicalSpecialty || 'General' }}</p>
            </div>
            
            <div class="bg-gray-100 p-4 rounded">
                <h3 class="font-bold mb-2">JSON-LD:</h3>
                <pre class="text-sm overflow-x-auto">{{ formattedJsonLd }}</pre>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'

const props = defineProps({
    doctorId: String
})

const doctorData = ref({})
const jsonLd = ref(null)
const loading = ref(true)
const error = ref(null)

const formattedJsonLd = computed(() => {
    return jsonLd.value ? JSON.stringify(jsonLd.value, null, 2) : ''
})

onMounted(async () => {
    try {
        const id = props.doctorId || window.location.pathname.split('/').pop()
        const response = await fetch(`/api/doctors/${id}`)
        
        if (!response.ok) throw new Error('Error al cargar doctor')
        
        const data = await response.json()
        jsonLd.value = data
        doctorData.value = {
            name: data.name,
            email: data.email,
            telephone: data.telephone,
            medicalSpecialty: data.medicalSpecialty
        }
    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
})
</script>
