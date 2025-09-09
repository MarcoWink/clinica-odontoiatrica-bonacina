<template>
  <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
    <div class="flex items-center justify-between">
      <div class="flex-1">
        <div class="flex items-center space-x-3">
          <div 
            :class="[
              'w-3 h-3 rounded-full',
              statusColors[appointment.status] || 'bg-gray-400'
            ]"
          ></div>
          <div>
            <h4 class="text-sm font-semibold text-gray-900">
              {{ appointment.patient?.name || 'Paziente non specificato' }} {{ appointment.patient?.surname || '' }}
            </h4>
            <p class="text-sm text-gray-600">
              {{ formatAppointmentType(appointment.appointment_type) }}
            </p>
          </div>
        </div>
        
        <div class="mt-2 flex items-center space-x-4 text-xs text-gray-500">
          <div class="flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ formatTime(appointment.appointment_time) }}
          </div>
          <div class="flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ formatStatus(appointment.status) }}
          </div>
          <div v-if="appointment.duration_minutes" class="flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ appointment.duration_minutes }} min
          </div>
        </div>

        <div v-if="appointment.notes" class="mt-2">
          <p class="text-xs text-gray-600 bg-gray-50 rounded px-2 py-1">
            {{ appointment.notes }}
          </p>
        </div>
      </div>

      <div class="flex flex-col space-y-2 ml-4">
        <button
          v-if="appointment.status === 'scheduled'"
          @click="$emit('confirm', appointment.id)"
          class="text-xs bg-green-100 text-green-700 hover:bg-green-200 px-3 py-1 rounded-full transition-colors duration-200"
        >
          Conferma
        </button>
        
        <router-link
          :to="`/patients/${appointment.patient?.id}`"
          v-if="appointment.patient?.id"
          class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded-full transition-colors duration-200 text-center"
        >
          Dettagli
        </router-link>
        
        <button
          @click="$emit('edit', appointment.id)"
          class="text-xs bg-gray-100 text-gray-700 hover:bg-gray-200 px-3 py-1 rounded-full transition-colors duration-200"
        >
          Modifica
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AppointmentCard',
  props: {
    appointment: {
      type: Object,
      required: true
    }
  },
  emits: ['confirm', 'edit'],
  setup() {
    const statusColors = {
      scheduled: 'bg-yellow-400',
      confirmed: 'bg-green-400',
      completed: 'bg-blue-400',
      cancelled: 'bg-red-400'
    };

    const formatTime = (timeString) => {
      if (!timeString) return '';
      
      try {
        const [hours, minutes] = timeString.split(':');
        return `${hours}:${minutes}`;
      } catch (error) {
        return timeString;
      }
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

    const formatAppointmentType = (type) => {
      const typeMap = {
        first_visit: 'Prima Visita',
        hygiene: 'Igiene Dentale',
        checkup: 'Controllo',
        treatment: 'Trattamento'
      };
      return typeMap[type] || type;
    };

    return {
      statusColors,
      formatTime,
      formatStatus,
      formatAppointmentType
    };
  }
};
</script>
