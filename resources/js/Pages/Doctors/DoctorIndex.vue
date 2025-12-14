<template>
  <div>
    <h1 class="text-3xl font-bold mb-6">Directorio de Médicos - Web Semántica</h1>
    
    <!-- JSON-LD Section -->
    <div class="mb-8 p-4 bg-blue-50 rounded-lg">
      <h2 class="text-xl font-semibold mb-2">JSON-LD Semántico (Inyectado automáticamente)</h2>
      <details class="mb-4">
        <summary class="cursor-pointer text-blue-700 font-medium">Ver/Esconder JSON-LD completo</summary>
        <pre class="mt-2 bg-gray-900 text-gray-100 p-4 rounded overflow-x-auto text-sm">{{ formattedJsonLd }}</pre>
      </details>
      
      <div class="flex space-x-4">
        <button @click="copyJsonLd" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
          Copiar JSON-LD
        </button>
        <a :href="apiUrl" target="_blank" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
          Ver API pura
        </a>
        <a :href="validatorUrl" target="_blank" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
          Validar en Schema.org
        </a>
      </div>
    </div>
    
    <!-- Doctors List -->
    <div v-if="loading" class="text-center py-8">
      <p class="text-gray-600">Cargando doctores...</p>
    </div>
    
    <div v-else-if="error" class="text-center py-8 text-red-600">
      <p>Error: {{ error }}</p>
    </div>
    
    <div v-else-if="doctors.length === 0" class="text-center py-8">
      <p class="text-gray-600">No hay doctores registrados.</p>
    </div>
    
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="doctor in doctors" :key="doctor.id" 
           class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition-shadow">
        <div class="flex items-center space-x-4 mb-4">
          <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
            <span class="text-2xl text-blue-600 font-bold">
              {{ doctor.name.charAt(0) }}
            </span>
          </div>
          <div>
            <h3 class="text-lg font-bold text-gray-800">Dr. {{ doctor.name }}</h3>
            <p class="text-gray-600">{{ doctor.medicalSpecialty || 'Medicina General' }}</p>
          </div>
        </div>
        
        <div class="space-y-2 text-sm">
          <p><span class="font-semibold">Email:</span> {{ doctor.email }}</p>
          <p><span class="font-semibold">Teléfono:</span> {{ doctor.telephone }}</p>
          <p><span class="font-semibold">Afiliación:</span> {{ doctor.worksFor?.name || 'Clínica Central' }}</p>
        </div>
        
        <div class="mt-6 flex justify-between">
          <a :href="`/doctors/${doctor.id}`" 
             class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            Ver Perfil
          </a>
          <a :href="`/api/doctors/${doctor.id}`" target="_blank"
             class="px-4 py-2 border border-blue-600 text-blue-600 rounded hover:bg-blue-50 transition">
            JSON-LD
          </a>
        </div>
      </div>
    </div>
    
    <!-- JSON-LD Validation Info -->
    <div class="mt-12 p-6 bg-gray-50 rounded-lg">
      <h2 class="text-xl font-bold mb-4">Validación Web Semántica</h2>
      <p class="mb-4">Esta página incluye datos estructurados en formato JSON-LD que pueden ser utilizados por motores de búsqueda y aplicaciones semánticas.</p>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-4 bg-white rounded shadow">
          <h3 class="font-bold mb-2">Schema.org</h3>
          <p>Los datos siguen el vocabulario de Schema.org para profesionales médicos.</p>
        </div>
        <div class="p-4 bg-white rounded shadow">
          <h3 class="font-bold mb-2">JSON-LD</h3>
          <p>Formato recomendado por Google para datos estructurados.</p>
        </div>
        <div class="p-4 bg-white rounded shadow">
          <h3 class="font-bold mb-2">API REST</h3>
          <p>Los mismos datos están disponibles en la API REST para integraciones.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'

const doctors = ref([])
const jsonLdData = ref(null)
const loading = ref(true)
const error = ref(null)

const apiUrl = computed(() => '/api/doctors')
const validatorUrl = computed(() => 
  `https://validator.schema.org/#url=${encodeURIComponent(window.location.origin + apiUrl.value)}`
)

const formattedJsonLd = computed(() => {
  return jsonLdData.value ? JSON.stringify(jsonLdData.value, null, 2) : ''
})

const fetchDoctors = async () => {
  try {
    loading.value = true
    const response = await fetch(apiUrl.value)
    if (!response.ok) throw new Error(`HTTP ${response.status}`)
    
    const data = await response.json()
    jsonLdData.value = data
    
    // Extraer doctores del JSON-LD
    if (data.employee && Array.isArray(data.employee)) {
      doctors.value = data.employee
    } else {
      doctors.value = []
    }
    
    // Inyectar JSON-LD en el head para SEO
    injectJsonLd(data)
    
  } catch (err) {
    error.value = err.message
    console.error('Error fetching doctors:', err)
  } finally {
    loading.value = false
  }
}

const injectJsonLd = (data) => {
  // Remover script anterior si existe
  const existingScript = document.querySelector('script[type="application/ld+json"]')
  if (existingScript) existingScript.remove()
  
  // Crear nuevo script
  const script = document.createElement('script')
  script.type = 'application/ld+json'
  script.text = JSON.stringify(data)
  document.head.appendChild(script)
  
  console.log('JSON-LD inyectado para SEO', data)
}

const copyJsonLd = async () => {
  try {
    await navigator.clipboard.writeText(formattedJsonLd.value)
    alert('JSON-LD copiado al portapapeles')
  } catch (err) {
    console.error('Error copying:', err)
  }
}

onMounted(() => {
  fetchDoctors()
})
</script>

<style scoped>
/* Estilos adicionales si son necesarios */
</style>