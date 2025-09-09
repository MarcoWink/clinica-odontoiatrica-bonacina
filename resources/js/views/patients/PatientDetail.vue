<template>
  <div class="space-y-6">
    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-dental-500"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">Errore nel caricamento</h3>
      <p class="mt-1 text-sm text-gray-500">{{ error }}</p>
      <div class="mt-6">
        <button @click="loadPatient" class="btn-primary">
          Riprova
        </button>
      </div>
    </div>

    <!-- Patient Details -->
    <div v-else-if="patient">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center space-x-4">
          <router-link to="/patients" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </router-link>
          <div>
            <h1 class="text-2xl font-bold text-gray-900">
              {{ patient.name }} {{ patient.surname }}
            </h1>
            <p class="text-sm text-gray-600">
              Paziente registrato il {{ formatDate(patient.created_at) }}
            </p>
          </div>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
          <button @click="editPatient" class="btn-secondary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Modifica
          </button>
          <button @click="newAppointment" class="btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            Nuovo Appuntamento
          </button>
        </div>
      </div>

      <!-- Patient Information Cards -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Personal Information -->
        <div class="card p-6">
          <div class="flex items-center mb-4">
            <div class="h-12 w-12 bg-dental-100 rounded-full flex items-center justify-center">
              <span class="text-lg font-medium text-dental-600">
                {{ getPatientInitials(patient) }}
              </span>
            </div>
            <div class="ml-4">
              <h2 class="text-lg font-medium text-gray-900">Informazioni Personali</h2>
              <p class="text-sm text-gray-600">Dati anagrafici del paziente</p>
            </div>
          </div>

          <dl class="space-y-3">
            <div>
              <dt class="text-sm font-medium text-gray-500">Nome Completo</dt>
              <dd class="text-sm text-gray-900">{{ patient.name }} {{ patient.surname }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Data di Nascita</dt>
              <dd class="text-sm text-gray-900">
                {{ formatDate(patient.date_of_birth) }}
                <span class="text-gray-500">({{ calculateAge(patient.date_of_birth) }} anni)</span>
              </dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Codice Fiscale</dt>
              <dd class="text-sm text-gray-900 font-mono">{{ patient.tax_code }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Indirizzo</dt>
              <dd class="text-sm text-gray-900">
                {{ patient.address }}<br>
                {{ patient.postal_code }} {{ patient.city }}
              </dd>
            </div>
          </dl>
        </div>

        <!-- Contact Information -->
        <div class="card p-6">
          <div class="flex items-center mb-4">
            <div class="h-12 w-12 bg-green-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h2 class="text-lg font-medium text-gray-900">Contatti</h2>
              <p class="text-sm text-gray-600">Informazioni di contatto</p>
            </div>
          </div>

          <dl class="space-y-3">
            <div>
              <dt class="text-sm font-medium text-gray-500">Telefono</dt>
              <dd class="text-sm text-gray-900">
                <a :href="`tel:${patient.phone}`" class="text-dental-600 hover:text-dental-700">
                  {{ patient.phone }}
                </a>
              </dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Email</dt>
              <dd class="text-sm text-gray-900">
                <a :href="`mailto:${patient.email}`" class="text-dental-600 hover:text-dental-700">
                  {{ patient.email }}
                </a>
              </dd>
            </div>
          </dl>
        </div>

        <!-- Medical Status -->
        <div class="card p-6">
          <div class="flex items-center mb-4">
            <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h2 class="text-lg font-medium text-gray-900">Stato Medico</h2>
              <p class="text-sm text-gray-600">Informazioni cliniche</p>
            </div>
          </div>

          <dl class="space-y-3">
            <div>
              <dt class="text-sm font-medium text-gray-500">Prima Visita</dt>
              <dd class="text-sm">
                <span 
                  :class="[
                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                    patient.first_visit_completed 
                      ? 'bg-green-100 text-green-800' 
                      : 'bg-yellow-100 text-yellow-800'
                  ]"
                >
                  {{ patient.first_visit_completed ? 'Completata' : 'Da effettuare' }}
                </span>
              </dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Ultima Visita</dt>
              <dd class="text-sm text-gray-900">
                {{ patient.last_visit_date ? formatDate(patient.last_visit_date) : 'Nessuna visita registrata' }}
              </dd>
            </div>
          </dl>
        </div>
      </div>

      <!-- Medical Notes and Allergies -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Medical Notes -->
        <div class="card p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Note Mediche</h3>
          <div v-if="patient.medical_notes" class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
            <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ patient.medical_notes }}</p>
          </div>
          <div v-else class="text-sm text-gray-500 italic">
            Nessuna nota medica registrata.
          </div>
        </div>

        <!-- Allergies -->
        <div class="card p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Allergie</h3>
          <div v-if="patient.allergies" class="bg-red-50 border border-red-200 rounded-md p-4">
            <div class="flex">
              <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
              </div>
              <div class="ml-3">
                <p class="text-sm text-red-700 whitespace-pre-wrap">{{ patient.allergies }}</p>
              </div>
            </div>
          </div>
          <div v-else class="text-sm text-gray-500 italic">
            Nessuna allergia registrata.
          </div>
        </div>
      </div>

      <!-- Recent Appointments Section -->
      <div class="card">
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <h3 class="text-lg font-medium text-gray-900">Appuntamenti Recenti</h3>
            <router-link to="/appointments" class="text-dental-600 hover:text-dental-700 text-sm font-medium">
              Vedi tutti
            </router-link>
          </div>
        </div>
        <div class="p-6">
          <div class="text-center py-8">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <p class="mt-2 text-sm text-gray-500">
              Gli appuntamenti verranno mostrati qui una volta implementato il sistema di gestione appuntamenti.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { usePatientsStore } from '@/stores/patients';

export default {
  name: 'PatientDetail',
  setup() {
    const route = useRoute();
    const patientsStore = usePatientsStore();
    
    const patientId = ref(route.params.id);

    const loading = computed(() => patientsStore.loading);
    const error = computed(() => patientsStore.error);
    const patient = computed(() => patientsStore.currentPatient);

    const getPatientInitials = (patient) => {
      const name = patient.name || '';
      const surname = patient.surname || '';
      
      const firstInitial = name.charAt(0).toUpperCase();
      const lastInitial = surname.charAt(0).toUpperCase();
      
      return `${firstInitial}${lastInitial}`;
    };

    const calculateAge = (dateOfBirth) => {
      if (!dateOfBirth) return 'N/A';
      
      try {
        const birthDate = new Date(dateOfBirth);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
          age--;
        }
        
        return age;
      } catch (error) {
        return 'N/A';
      }
    };

    const formatDate = (dateString) => {
      if (!dateString) return '';
      
      try {
        const date = new Date(dateString);
        return date.toLocaleDateString('it-IT', {
          day: '2-digit',
          month: '2-digit',
          year: 'numeric'
        });
      } catch (error) {
        return dateString;
      }
    };

    const loadPatient = async () => {
      await patientsStore.loadPatient(patientId.value);
    };

    const editPatient = () => {
      console.log('Edit patient functionality will be implemented');
    };

    const newAppointment = () => {
      console.log('New appointment functionality will be implemented');
    };

    onMounted(() => {
      loadPatient();
    });

    return {
      loading,
      error,
      patient,
      getPatientInitials,
      calculateAge,
      formatDate,
      loadPatient,
      editPatient,
      newAppointment
    };
  }
};
</script>
