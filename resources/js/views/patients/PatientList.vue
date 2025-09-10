<template>
  <div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Gestione Pazienti</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
          {{ totalPatients }} {{ totalPatients === 1 ? 'paziente registrato' : 'pazienti registrati' }}
        </p>
      </div>
      <div class="mt-4 sm:mt-0">
        <button
          @click="openCreateModal"
          class="btn-primary"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Nuovo Paziente
        </button>
      </div>
    </div>

    <!-- Filters Section -->
    <div class="card p-4">
      <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4 space-y-4 sm:space-y-0">
        <div class="flex-1">
          <label for="search" class="sr-only">Cerca pazienti</label>
          <div class="relative">
            <input
              id="search"
              type="text"
              v-model="searchQuery"
              @keyup.enter="handleSearch"
              class="form-input pl-10"
              placeholder="Cerca per nome, cognome, email o codice fiscale..."
            >
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
              <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
          </div>
        </div>
        <div class="flex space-x-2">
          <button
            @click="handleSearch"
            class="btn-primary"
          >
            Cerca
          </button>
          <button
            @click="clearSearch"
            class="btn-secondary"
          >
            Reset
          </button>
        </div>
      </div>
    </div>

    <!-- Patients Table -->
    <div class="card">
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Lista Pazienti</h2>
      </div>
      
      <div v-if="loading" class="flex justify-center py-12">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-dental-500"></div>
      </div>
      
      <div v-else-if="!patients || patients.length === 0" class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Nessun paziente trovato</h3>
        <p class="mt-1 text-sm text-gray-500">
          {{ searchQuery ? 'Nessun paziente corrisponde ai criteri di ricerca.' : 'Inizia aggiungendo il primo paziente.' }}
        </p>
        <div class="mt-6">
          <button
            @click="openCreateModal"
            class="btn-primary"
          >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Aggiungi Paziente
          </button>
        </div>
      </div>
      
      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Paziente
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Contatti
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Età
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Prima Visita
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Ultima Visita
              </th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                Azioni
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr
              v-for="patient in (patients || [])"
              :key="patient.id"
              class="hover:bg-gray-50 transition-colors duration-200"
            >
              <td class="px-6 py-4">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-dental-100 flex items-center justify-center">
                      <span class="text-sm font-medium text-dental-600">
                        {{ getPatientInitials(patient) }}
                      </span>
                    </div>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">
                      {{ patient.name }} {{ patient.surname }}
                    </div>
                    <div class="text-sm text-gray-500">
                      {{ patient.tax_code }}
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm text-gray-900">{{ patient.phone }}</div>
                <div class="text-sm text-gray-500">{{ patient.email }}</div>
              </td>
              <td class="px-6 py-4 text-sm text-gray-900">
                {{ calculateAge(patient.date_of_birth) }} anni
              </td>
              <td class="px-6 py-4">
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
              </td>
              <td class="px-6 py-4 text-sm text-gray-900">
                {{ patient.last_visit_date ? formatDate(patient.last_visit_date) : 'Nessuna' }}
              </td>
              <td class="px-6 py-4 text-right text-sm font-medium space-x-2">
                <router-link
                  :to="`/patients/${patient.id}`"
                  class="text-dental-600 hover:text-dental-900"
                >
                  Dettagli
                </router-link>
                <button
                  @click="editPatient(patient)"
                  class="text-indigo-600 hover:text-indigo-900"
                >
                  Modifica
                </button>
                <button
                  @click="confirmDelete(patient)"
                  class="text-red-600 hover:text-red-900"
                >
                  Elimina
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="pagination.last_page > 1" class="px-6 py-4 border-t border-gray-200">
        <div class="flex items-center justify-between">
          <div class="text-sm text-gray-700">
            Mostrando <span class="font-medium">{{ pagination.from }}</span> -
            <span class="font-medium">{{ pagination.to }}</span> di
            <span class="font-medium">{{ pagination.total }}</span> risultati
          </div>
          <div class="flex space-x-2">
            <button
              @click="loadPage(pagination.current_page - 1)"
              :disabled="pagination.current_page <= 1"
              class="btn-secondary disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Precedente
            </button>
            <button
              @click="loadPage(pagination.current_page + 1)"
              :disabled="pagination.current_page >= pagination.last_page"
              class="btn-secondary disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Successiva
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Modal (placeholder) -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeModal"></div>
        <div class="relative bg-white rounded-lg max-w-lg w-full p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">
              {{ isEditing ? 'Modifica Paziente' : 'Nuovo Paziente' }}
            </h3>
            <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
          <p class="text-gray-600">
            Il form per la gestione pazienti sarà implementato nel prossimo step.
          </p>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="btn-secondary">
              Chiudi
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="cancelDelete"></div>
        <div class="relative bg-white rounded-lg max-w-md w-full p-6">
          <div class="flex items-center mb-4">
            <div class="flex-shrink-0">
              <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h3 class="text-lg font-medium text-gray-900">Conferma Eliminazione</h3>
            </div>
          </div>
          <div class="mb-6">
            <p class="text-sm text-gray-600">
              Sei sicuro di voler eliminare il paziente <strong>{{ patientToDelete?.name }} {{ patientToDelete?.surname }}</strong>?
              Questa azione non può essere annullata.
            </p>
          </div>
          <div class="flex justify-end space-x-3">
            <button @click="cancelDelete" class="btn-secondary">
              Annulla
            </button>
            <button @click="confirmDeletePatient" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium">
              Elimina
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { usePatientsStore } from '@/stores/patients';

export default {
  name: 'PatientList',
  setup() {
    const patientsStore = usePatientsStore();
    
    const searchQuery = ref('');
    const showModal = ref(false);
    const showDeleteModal = ref(false);
    const isEditing = ref(false);
    const selectedPatient = ref(null);
    const patientToDelete = ref(null);

    const loading = computed(() => patientsStore.loading);
    const patients = computed(() => patientsStore.patients);
    const pagination = computed(() => patientsStore.pagination);
    const totalPatients = computed(() => patientsStore.totalPatients);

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

    const handleSearch = async () => {
      if (searchQuery.value.trim()) {
        await patientsStore.searchPatients(searchQuery.value.trim());
      } else {
        await patientsStore.loadPatients();
      }
    };

    const clearSearch = async () => {
      searchQuery.value = '';
      await patientsStore.loadPatients();
    };

    const loadPage = (page) => {
      patientsStore.setPage(page);
    };

    const openCreateModal = () => {
      isEditing.value = false;
      selectedPatient.value = null;
      showModal.value = true;
    };

    const editPatient = (patient) => {
      isEditing.value = true;
      selectedPatient.value = patient;
      showModal.value = true;
    };

    const closeModal = () => {
      showModal.value = false;
      selectedPatient.value = null;
      isEditing.value = false;
    };

    const confirmDelete = (patient) => {
      patientToDelete.value = patient;
      showDeleteModal.value = true;
    };

    const cancelDelete = () => {
      patientToDelete.value = null;
      showDeleteModal.value = false;
    };

    const confirmDeletePatient = async () => {
      if (patientToDelete.value) {
        await patientsStore.deletePatient(patientToDelete.value.id);
        cancelDelete();
      }
    };

    onMounted(() => {
      patientsStore.loadPatients();
    });

    return {
      searchQuery,
      showModal,
      showDeleteModal,
      isEditing,
      selectedPatient,
      patientToDelete,
      loading,
      patients,
      pagination,
      totalPatients,
      getPatientInitials,
      calculateAge,
      formatDate,
      handleSearch,
      clearSearch,
      loadPage,
      openCreateModal,
      editPatient,
      closeModal,
      confirmDelete,
      cancelDelete,
      confirmDeletePatient
    };
  }
};
</script>
