<template>
  <div 
    :class="[
      'border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200',
      { 'cursor-pointer': clickable }
    ]"
    @click="handleClick"
  >
    <div class="flex items-center justify-between">
      <div class="flex items-center space-x-3">
        <div class="flex-shrink-0">
          <div class="w-10 h-10 bg-dental-100 rounded-full flex items-center justify-center">
            <span class="text-dental-600 font-medium text-sm">
              {{ patientInitials }}
            </span>
          </div>
        </div>
        
        <div class="flex-1 min-w-0">
          <h4 class="text-sm font-semibold text-gray-900 truncate">
            {{ patient.name }} {{ patient.surname }}
          </h4>
          <div class="flex items-center space-x-2 mt-1">
            <p class="text-xs text-gray-500">
              {{ formatAge(patient.date_of_birth) }} anni
            </p>
            <span class="text-gray-300">•</span>
            <p class="text-xs text-gray-500">
              {{ patient.phone || 'Telefono non disponibile' }}
            </p>
          </div>
          
          <div v-if="!compact && patient.email" class="mt-1">
            <p class="text-xs text-gray-500">
              {{ patient.email }}
            </p>
          </div>
          
          <div v-if="!compact && patient.last_visit_date" class="mt-1">
            <p class="text-xs text-green-600">
              Ultima visita: {{ formatDate(patient.last_visit_date) }}
            </p>
          </div>
          
          <div v-else-if="!compact && !patient.first_visit_completed" class="mt-1">
            <p class="text-xs text-yellow-600">
              Prima visita non ancora effettuata
            </p>
          </div>
        </div>
      </div>

      <div v-if="!compact" class="flex flex-col space-y-2">
        <router-link
          :to="`/patients/${patient.id}`"
          class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded-full transition-colors duration-200 text-center"
        >
          Dettagli
        </router-link>
        
        <button
          @click.stop="$emit('edit', patient.id)"
          class="text-xs bg-gray-100 text-gray-700 hover:bg-gray-200 px-3 py-1 rounded-full transition-colors duration-200"
        >
          Modifica
        </button>
        
        <button
          @click.stop="$emit('delete', patient.id)"
          class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1 rounded-full transition-colors duration-200"
        >
          Elimina
        </button>
      </div>
      
      <div v-else class="flex items-center">
        <div 
          :class="[
            'w-3 h-3 rounded-full',
            patient.first_visit_completed ? 'bg-green-400' : 'bg-yellow-400'
          ]"
          :title="patient.first_visit_completed ? 'Prima visita completata' : 'Prima visita da effettuare'"
        ></div>
      </div>
    </div>

    <!-- Medical notes preview (only if not compact) -->
    <div v-if="!compact && patient.medical_notes" class="mt-3 pt-3 border-t border-gray-100">
      <p class="text-xs text-gray-600 bg-yellow-50 rounded px-2 py-1">
        <span class="font-medium">Note mediche:</span> 
        {{ truncateText(patient.medical_notes, 100) }}
      </p>
    </div>

    <!-- Allergies (only if not compact) -->
    <div v-if="!compact && patient.allergies" class="mt-2">
      <p class="text-xs text-red-600 bg-red-50 rounded px-2 py-1">
        <span class="font-medium">Allergie:</span> 
        {{ patient.allergies }}
      </p>
    </div>
  </div>
</template>

<script>
import { computed } from 'vue';
import { useRouter } from 'vue-router';

export default {
  name: 'PatientCard',
  props: {
    patient: {
      type: Object,
      required: true
    },
    compact: {
      type: Boolean,
      default: false
    },
    clickable: {
      type: Boolean,
      default: true
    }
  },
  emits: ['edit', 'delete'],
  setup(props) {
    const router = useRouter();

    const patientInitials = computed(() => {
      const name = props.patient.name || '';
      const surname = props.patient.surname || '';
      
      const firstInitial = name.charAt(0).toUpperCase();
      const lastInitial = surname.charAt(0).toUpperCase();
      
      return `${firstInitial}${lastInitial}`;
    });

    const formatAge = (dateOfBirth) => {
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

    const truncateText = (text, maxLength = 100) => {
      if (!text) return '';
      
      if (text.length <= maxLength) return text;
      
      return text.substring(0, maxLength) + '...';
    };

    const handleClick = () => {
      if (props.clickable) {
        router.push(`/patients/${props.patient.id}`);
      }
    };

    return {
      patientInitials,
      formatAge,
      formatDate,
      truncateText,
      handleClick
    };
  }
};
</script>
