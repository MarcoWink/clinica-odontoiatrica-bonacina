<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Calendario Appuntamenti</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
          Gestisci gli appuntamenti dei pazienti
        </p>
      </div>
      <div class="mt-4 sm:mt-0">
        <button
          @click="openNewAppointmentModal"
          class="btn-primary"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Nuovo Appuntamento
        </button>
      </div>
    </div>

    <!-- Calendar Navigation -->
    <div class="card p-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <button
            @click="previousMonth"
            class="p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </button>
          <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
            {{ currentMonthYear }}
          </h2>
          <button
            @click="nextMonth"
            class="p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </button>
        </div>
        <div class="flex items-center space-x-2">
          <button
            @click="goToToday"
            class="btn-secondary text-sm"
          >
            Oggi
          </button>
          <select
            v-model="currentView"
            class="form-input text-sm"
          >
            <option value="month">Mese</option>
            <option value="week">Settimana</option>
            <option value="day">Giorno</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Calendar Grid -->
    <div class="card overflow-hidden">
      <!-- Calendar Header -->
      <div class="grid grid-cols-7 bg-gray-50 border-b border-gray-200">
        <div 
          v-for="day in weekDays" 
          :key="day"
          class="px-4 py-3 text-sm font-medium text-gray-700 text-center"
        >
          {{ day }}
        </div>
      </div>

      <!-- Calendar Days -->
      <div class="grid grid-cols-7">
        <div
          v-for="day in calendarDays"
          :key="`${day.date}-${day.isCurrentMonth}`"
          :class="[
            'min-h-32 border-b border-r border-gray-200 p-2',
            day.isCurrentMonth ? 'bg-white' : 'bg-gray-50',
            day.isToday ? 'bg-dental-50' : '',
            'hover:bg-gray-100 cursor-pointer transition-colors duration-200'
          ]"
          @click="selectDay(day)"
        >
          <div class="flex items-center justify-between mb-2">
            <span 
              :class="[
                'text-sm font-medium',
                day.isCurrentMonth ? 'text-gray-900' : 'text-gray-400',
                day.isToday ? 'bg-dental-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs' : ''
              ]"
            >
              {{ day.dayNumber }}
            </span>
            <span v-if="getAppointmentsForDay(day.date) && getAppointmentsForDay(day.date).length > 0" class="text-xs text-dental-600 font-medium">
              {{ getAppointmentsForDay(day.date).length }}
            </span>
          </div>
          
          <!-- Appointments for the day -->
          <div class="space-y-1">
            <div
              v-for="appointment in (getAppointmentsForDay(day.date) || []).slice(0, 3)"
              :key="appointment.id"
              :class="[
                'text-xs px-2 py-1 rounded truncate',
                getAppointmentColor(appointment.status)
              ]"
              @click.stop="viewAppointment(appointment)"
            >
              {{ appointment.appointment_time ? appointment.appointment_time.substring(0, 5) : '' }} 
              {{ appointment.patient?.name }} {{ appointment.patient?.surname }}
            </div>
            <div 
              v-if="getAppointmentsForDay(day.date) && getAppointmentsForDay(day.date).length > 3"
              class="text-xs text-gray-500 px-2"
            >
              +{{ getAppointmentsForDay(day.date).length - 3 }} altri
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Today's Appointments -->
    <div class="card">
      <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Appuntamenti di Oggi</h3>
      </div>
      
      <div v-if="loading" class="flex justify-center py-8">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-dental-500"></div>
      </div>
      
      <div v-else-if="!todayAppointments || todayAppointments.length === 0" class="text-center py-8">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <p class="mt-2 text-sm text-gray-500">Nessun appuntamento per oggi</p>
      </div>
      
      <div v-else class="divide-y divide-gray-200">
        <div
          v-for="appointment in (todayAppointments || [])"
          :key="appointment.id"
          class="p-6 hover:bg-gray-50 transition-colors duration-200"
        >
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
              <div class="flex-shrink-0">
                <div class="h-10 w-10 bg-dental-100 rounded-full flex items-center justify-center">
                  <span class="text-sm font-medium text-dental-600">
                    {{ getPatientInitials(appointment.patient) }}
                  </span>
                </div>
              </div>
              <div>
                <h4 class="text-sm font-semibold text-gray-900">
                  {{ appointment.patient?.name }} {{ appointment.patient?.surname }}
                </h4>
                <p class="text-sm text-gray-600">
                  {{ formatAppointmentType(appointment.appointment_type) }}
                </p>
                <div class="flex items-center mt-1 space-x-4 text-xs text-gray-500">
                  <span>{{ appointment.appointment_time ? appointment.appointment_time.substring(0, 5) : '' }}</span>
                  <span>{{ appointment.duration_minutes }} min</span>
                </div>
              </div>
            </div>
            <div class="flex items-center space-x-3">
              <span 
                :class="[
                  'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                  getAppointmentStatusColor(appointment.status)
                ]"
              >
                {{ formatStatus(appointment.status) }}
              </span>
              <button
                v-if="appointment.status === 'scheduled'"
                @click="confirmAppointment(appointment.id)"
                class="text-green-600 hover:text-green-700 text-sm font-medium"
              >
                Conferma
              </button>
              <button
                @click="editAppointment(appointment)"
                class="text-indigo-600 hover:text-indigo-700 text-sm font-medium"
              >
                Modifica
              </button>
            </div>
          </div>
          <div v-if="appointment.notes" class="mt-3">
            <p class="text-sm text-gray-600 bg-gray-50 rounded px-3 py-2">
              {{ appointment.notes }}
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Placeholder Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeModal"></div>
        <div class="relative bg-white rounded-lg max-w-lg w-full p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">
              {{ modalTitle }}
            </h3>
            <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
          <p class="text-gray-600">
            {{ modalContent }}
          </p>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="btn-secondary">
              Chiudi
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useAppointmentsStore } from '@/stores/appointments';

export default {
  name: 'AppointmentCalendar',
  setup() {
    const appointmentsStore = useAppointmentsStore();
    
    const currentDate = ref(new Date());
    const currentView = ref('month');
    const selectedDay = ref(null);
    const showModal = ref(false);
    const modalTitle = ref('');
    const modalContent = ref('');

    const weekDays = ['Dom', 'Lun', 'Mar', 'Mer', 'Gio', 'Ven', 'Sab'];

    const loading = computed(() => appointmentsStore.loading);
    const appointments = computed(() => appointmentsStore.appointments);

    const currentMonthYear = computed(() => {
      return currentDate.value.toLocaleDateString('it-IT', {
        month: 'long',
        year: 'numeric'
      });
    });

    const todayAppointments = computed(() => {
      if (!appointments.value || !Array.isArray(appointments.value)) {
        return [];
      }
      const today = new Date().toISOString().split('T')[0];
      return appointments.value.filter(appointment => 
        appointment.appointment_date === today
      );
    });

    const calendarDays = computed(() => {
      const year = currentDate.value.getFullYear();
      const month = currentDate.value.getMonth();
      
      const firstDayOfMonth = new Date(year, month, 1);
      const lastDayOfMonth = new Date(year, month + 1, 0);
      const firstDayOfWeek = firstDayOfMonth.getDay();
      
      const days = [];
      
      // Previous month days
      for (let i = firstDayOfWeek - 1; i >= 0; i--) {
        const date = new Date(year, month, -i);
        days.push({
          date: date.toISOString().split('T')[0],
          dayNumber: date.getDate(),
          isCurrentMonth: false,
          isToday: false
        });
      }
      
      // Current month days
      for (let day = 1; day <= lastDayOfMonth.getDate(); day++) {
        const date = new Date(year, month, day);
        const dateString = date.toISOString().split('T')[0];
        const today = new Date().toISOString().split('T')[0];
        
        days.push({
          date: dateString,
          dayNumber: day,
          isCurrentMonth: true,
          isToday: dateString === today
        });
      }
      
      // Next month days to fill the grid
      const remainingDays = 42 - days.length; // 6 weeks * 7 days
      for (let day = 1; day <= remainingDays; day++) {
        const date = new Date(year, month + 1, day);
        days.push({
          date: date.toISOString().split('T')[0],
          dayNumber: day,
          isCurrentMonth: false,
          isToday: false
        });
      }
      
      return days;
    });

    const getAppointmentsForDay = (date) => {
      if (!appointments.value || !Array.isArray(appointments.value)) {
        return [];
      }
      return appointments.value.filter(appointment => 
        appointment.appointment_date === date
      );
    };

    const getAppointmentColor = (status) => {
      const colors = {
        scheduled: 'bg-yellow-100 text-yellow-800',
        confirmed: 'bg-green-100 text-green-800',
        completed: 'bg-blue-100 text-blue-800',
        cancelled: 'bg-red-100 text-red-800'
      };
      return colors[status] || 'bg-gray-100 text-gray-800';
    };

    const getAppointmentStatusColor = (status) => {
      const colors = {
        scheduled: 'bg-yellow-100 text-yellow-800',
        confirmed: 'bg-green-100 text-green-800',
        completed: 'bg-blue-100 text-blue-800',
        cancelled: 'bg-red-100 text-red-800'
      };
      return colors[status] || 'bg-gray-100 text-gray-800';
    };

    const getPatientInitials = (patient) => {
      if (!patient) return 'N/A';
      
      const name = patient.name || '';
      const surname = patient.surname || '';
      
      const firstInitial = name.charAt(0).toUpperCase();
      const lastInitial = surname.charAt(0).toUpperCase();
      
      return `${firstInitial}${lastInitial}`;
    };

    const formatAppointmentType = (type) => {
      const typeMap = {
        first_visit: 'Prima Visita',
        hygiene: 'Igiene Dentale',
        checkup: 'Controllo',
        treatment: 'Trattamento'
      };
      return typeMap[type] || type;
    };

    const formatStatus = (status) => {
      const statusMap = {
        scheduled: 'Programmato',
        confirmed: 'Confermato',
        completed: 'Completato',
        cancelled: 'Cancellato'
      };
      return statusMap[status] || status;
    };

    const previousMonth = () => {
      currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() - 1, 1);
      loadAppointments();
    };

    const nextMonth = () => {
      currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() + 1, 1);
      loadAppointments();
    };

    const goToToday = () => {
      currentDate.value = new Date();
      loadAppointments();
    };

    const selectDay = (day) => {
      selectedDay.value = day;
      const appointments = getAppointmentsForDay(day.date);
      
      if (appointments.length > 0) {
        modalTitle.value = `Appuntamenti del ${day.dayNumber}`;
        modalContent.value = `Sono presenti ${appointments.length} appuntamenti per questa giornata.`;
      } else {
        modalTitle.value = `Giorno selezionato: ${day.dayNumber}`;
        modalContent.value = 'Nessun appuntamento per questa giornata.';
      }
      
      showModal.value = true;
    };

    const openNewAppointmentModal = () => {
      modalTitle.value = 'Nuovo Appuntamento';
      modalContent.value = 'Il form per creare un nuovo appuntamento sarà implementato nel prossimo step.';
      showModal.value = true;
    };

    const viewAppointment = (appointment) => {
      modalTitle.value = 'Dettagli Appuntamento';
      modalContent.value = `Appuntamento di ${appointment.patient?.name} ${appointment.patient?.surname} alle ${appointment.appointment_time?.substring(0, 5)}.`;
      showModal.value = true;
    };

    const editAppointment = (appointment) => {
      modalTitle.value = 'Modifica Appuntamento';
      modalContent.value = 'Il form per modificare l\'appuntamento sarà implementato nel prossimo step.';
      showModal.value = true;
    };

    const confirmAppointment = async (appointmentId) => {
      await appointmentsStore.confirmAppointment(appointmentId);
    };

    const closeModal = () => {
      showModal.value = false;
      selectedDay.value = null;
    };

    const loadAppointments = async () => {
      // Load appointments for current month
      const year = currentDate.value.getFullYear();
      const month = String(currentDate.value.getMonth() + 1).padStart(2, '0');
      const startDate = `${year}-${month}-01`;
      
      await appointmentsStore.loadAppointments({ 
        start_date: startDate,
        per_page: 100 
      });
    };

    onMounted(() => {
      loadAppointments();
    });

    return {
      currentDate,
      currentView,
      selectedDay,
      showModal,
      modalTitle,
      modalContent,
      weekDays,
      loading,
      appointments,
      currentMonthYear,
      todayAppointments,
      calendarDays,
      getAppointmentsForDay,
      getAppointmentColor,
      getAppointmentStatusColor,
      getPatientInitials,
      formatAppointmentType,
      formatStatus,
      previousMonth,
      nextMonth,
      goToToday,
      selectDay,
      openNewAppointmentModal,
      viewAppointment,
      editAppointment,
      confirmAppointment,
      closeModal
    };
  }
};
</script>
