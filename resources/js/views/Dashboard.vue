<template>
  <div class="space-y-8 animate-fade-in">
    <!-- Welcome Section -->
    <div 
      ref="welcomeSection"
      class="relative overflow-hidden card-elevated bg-gradient-to-br from-dental-500 via-dental-600 to-dental-700 p-8 text-white"
    >
      <!-- Background patterns -->
      <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full -mr-48 -mt-48 floating"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-white rounded-full -ml-32 -mb-32"></div>
      </div>
      
      <!-- Content -->
      <div class="relative z-10">
        <div class="flex items-center justify-between flex-wrap gap-6">
          <div class="flex-1 min-w-0">
            <div class="flex items-center space-x-4 mb-4">
              <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/30 pulse-slow">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
              </div>
              <div>
                <h1 class="text-3xl font-bold mb-2">Benvenuto, {{ authStore.userName }}!</h1>
                <p class="text-dental-100 text-lg font-medium">
                  {{ formattedDate }}
                </p>
                <p class="text-dental-200 text-sm mt-1">
                  Ecco un riepilogo della tua giornata lavorativa
                </p>
              </div>
            </div>
          </div>
          
          <!-- Quick stats preview -->
          <div class="flex items-center space-x-6">
            <div class="text-center">
              <div class="text-2xl font-bold">{{ stats.todayAppointments }}</div>
              <div class="text-xs text-dental-200">Oggi</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold">{{ stats.totalPatients }}</div>
              <div class="text-xs text-dental-200">Pazienti</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Statistics Cards -->
    <div ref="statsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <StatCard
        v-for="(stat, index) in statsCards"
        :key="stat.key"
        :title="stat.title"
        :value="stat.value"
        :icon="stat.icon"
        :color="stat.color"
        :loading="statsLoading"
        :trend="stat.trend"
        :subtitle="stat.subtitle"
        :style="{ animationDelay: `${index * 0.1}s` }"
        class="animate-slide-up"
      />
    </div>

    <!-- Main Content Grid -->
    <div ref="mainContent" class="grid grid-cols-1 xl:grid-cols-3 gap-8">
      <!-- Today's Appointments -->
      <div class="xl:col-span-2 card-elevated p-6 hover:shadow-2xl transition-all duration-300">
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-br from-success-400 to-success-600 rounded-xl flex items-center justify-center">
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Appuntamenti di Oggi</h3>
          </div>
          <router-link
            to="/appointments"
            class="btn-ghost text-dental-600 hover:text-dental-700"
          >
            Vedi tutti
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </router-link>
        </div>
        
        <div v-if="appointmentsLoading" class="flex justify-center py-12">
          <div class="relative">
            <div class="animate-spin rounded-full h-12 w-12 border-4 border-dental-200"></div>
            <div class="animate-spin rounded-full h-12 w-12 border-4 border-dental-500 border-t-transparent absolute top-0"></div>
          </div>
        </div>
        
        <div v-else-if="!todayAppointments || todayAppointments.length === 0" class="text-center py-12">
          <div class="w-20 h-20 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
          <h4 class="text-lg font-semibold text-gray-900 mb-2">Nessun appuntamento</h4>
          <p class="text-gray-500">Non hai appuntamenti programmati per oggi</p>
        </div>
        
        <div v-else ref="appointmentsList" class="space-y-4">
          <AppointmentCard
            v-for="(appointment, index) in (todayAppointments || [])"
            :key="appointment.id"
            :appointment="appointment"
            :style="{ animationDelay: `${index * 0.1}s` }"
            class="animate-scale-in"
            @confirm="handleConfirmAppointment"
          />
        </div>
      </div>

      <!-- Side Panel -->
      <div class="space-y-6">
        <!-- Recent Patients -->
        <div class="card-elevated p-6">
          <div class="flex items-center justify-between mb-6">
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
              </div>
              <h3 class="text-lg font-bold text-gray-900">Pazienti Recenti</h3>
            </div>
            <router-link
              to="/patients"
              class="btn-ghost text-dental-600 hover:text-dental-700"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </router-link>
          </div>
          
          <div v-if="patientsLoading" class="flex justify-center py-8">
            <div class="relative">
              <div class="animate-spin rounded-full h-8 w-8 border-2 border-dental-200"></div>
              <div class="animate-spin rounded-full h-8 w-8 border-2 border-dental-500 border-t-transparent absolute top-0"></div>
            </div>
          </div>
          
          <div v-else-if="!recentPatients || recentPatients.length === 0" class="text-center py-8">
            <div class="w-16 h-16 mx-auto mb-3 bg-gray-100 rounded-full flex items-center justify-center">
              <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
            </div>
            <p class="text-gray-500 text-sm">Nessun paziente registrato</p>
          </div>
          
          <div v-else ref="patientsList" class="space-y-3">
            <PatientCard
              v-for="(patient, index) in (recentPatients || [])"
              :key="patient.id"
              :patient="patient"
              :compact="true"
              :style="{ animationDelay: `${index * 0.05}s` }"
              class="animate-scale-in"
            />
          </div>
        </div>

        <!-- Quick Stats -->
        <div class="card-elevated p-6 bg-gradient-to-br from-gray-50 to-white">
          <h3 class="text-lg font-bold text-gray-900 mb-4">Panoramica Rapida</h3>
          <div class="space-y-4">
            <div class="flex items-center justify-between p-3 bg-white rounded-xl shadow-sm">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-success-100 rounded-lg flex items-center justify-center">
                  <svg class="w-4 h-4 text-success-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                </div>
                <span class="text-sm font-medium text-gray-700">Completati</span>
              </div>
              <span class="text-lg font-bold text-gray-900">12</span>
            </div>
            
            <div class="flex items-center justify-between p-3 bg-white rounded-xl shadow-sm">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-warning-100 rounded-lg flex items-center justify-center">
                  <svg class="w-4 h-4 text-warning-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <span class="text-sm font-medium text-gray-700">In corso</span>
              </div>
              <span class="text-lg font-bold text-gray-900">3</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div ref="quickActions" class="card-elevated p-8 bg-gradient-to-r from-white to-gray-50">
      <div class="text-center mb-8">
        <h3 class="text-2xl font-bold gradient-text mb-2">Azioni Rapide</h3>
        <p class="text-gray-600">Gestisci pazienti e appuntamenti con un click</p>
      </div>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <button
          ref="newPatientBtn"
          @click="openNewPatientModal"
          class="group relative bg-white hover:bg-gradient-to-r hover:from-dental-500 hover:to-dental-600 border-2 border-dental-200 hover:border-dental-500 rounded-2xl p-6 transition-all duration-300 hover:shadow-xl hover:scale-105"
        >
          <div class="text-center">
            <div class="w-12 h-12 mx-auto mb-4 bg-dental-100 group-hover:bg-white/20 rounded-2xl flex items-center justify-center transition-colors duration-300">
              <svg class="w-6 h-6 text-dental-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </div>
            <h4 class="font-semibold text-gray-900 group-hover:text-white transition-colors duration-300">Nuovo Paziente</h4>
            <p class="text-sm text-gray-500 group-hover:text-dental-100 transition-colors duration-300 mt-1">Registra un nuovo paziente</p>
          </div>
        </button>
        
        <button
          ref="newAppointmentBtn"
          @click="openNewAppointmentModal"
          class="group relative bg-white hover:bg-gradient-to-r hover:from-primary-500 hover:to-primary-600 border-2 border-primary-200 hover:border-primary-500 rounded-2xl p-6 transition-all duration-300 hover:shadow-xl hover:scale-105"
        >
          <div class="text-center">
            <div class="w-12 h-12 mx-auto mb-4 bg-primary-100 group-hover:bg-white/20 rounded-2xl flex items-center justify-center transition-colors duration-300">
              <svg class="w-6 h-6 text-primary-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            <h4 class="font-semibold text-gray-900 group-hover:text-white transition-colors duration-300">Nuovo Appuntamento</h4>
            <p class="text-sm text-gray-500 group-hover:text-primary-100 transition-colors duration-300 mt-1">Prenota un appuntamento</p>
          </div>
        </button>
        
        <router-link
          to="/patients"
          class="group relative bg-white hover:bg-gradient-to-r hover:from-success-500 hover:to-success-600 border-2 border-success-200 hover:border-success-500 rounded-2xl p-6 transition-all duration-300 hover:shadow-xl hover:scale-105"
        >
          <div class="text-center">
            <div class="w-12 h-12 mx-auto mb-4 bg-success-100 group-hover:bg-white/20 rounded-2xl flex items-center justify-center transition-colors duration-300">
              <svg class="w-6 h-6 text-success-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <h4 class="font-semibold text-gray-900 group-hover:text-white transition-colors duration-300">Cerca Pazienti</h4>
            <p class="text-sm text-gray-500 group-hover:text-success-100 transition-colors duration-300 mt-1">Trova pazienti esistenti</p>
          </div>
        </router-link>
        
        <router-link
          to="/appointments"
          class="group relative bg-white hover:bg-gradient-to-r hover:from-warning-500 hover:to-warning-600 border-2 border-warning-200 hover:border-warning-500 rounded-2xl p-6 transition-all duration-300 hover:shadow-xl hover:scale-105"
        >
          <div class="text-center">
            <div class="w-12 h-12 mx-auto mb-4 bg-warning-100 group-hover:bg-white/20 rounded-2xl flex items-center justify-center transition-colors duration-300">
              <svg class="w-6 h-6 text-warning-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            <h4 class="font-semibold text-gray-900 group-hover:text-white transition-colors duration-300">Calendario</h4>
            <p class="text-sm text-gray-500 group-hover:text-warning-100 transition-colors duration-300 mt-1">Visualizza calendario</p>
          </div>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, nextTick, onUnmounted } from 'vue';
import { useAuthStore } from '@/stores/auth';
import { usePatientsStore } from '@/stores/patients';
import { useAppointmentsStore } from '@/stores/appointments';
import StatCard from '@/components/ui/StatCard.vue';
import AppointmentCard from '@/components/ui/AppointmentCard.vue';
import PatientCard from '@/components/ui/PatientCard.vue';
import AnimationService from '@/services/animations.service';

export default {
  name: 'Dashboard',
  components: {
    StatCard,
    AppointmentCard,
    PatientCard
  },
  setup() {
    const authStore = useAuthStore();
    const patientsStore = usePatientsStore();
    const appointmentsStore = useAppointmentsStore();

    const statsLoading = ref(false);

    // Refs for animations
    const welcomeSection = ref(null);
    const statsGrid = ref(null);
    const mainContent = ref(null);
    const quickActions = ref(null);
    const appointmentsList = ref(null);
    const patientsList = ref(null);
    const newPatientBtn = ref(null);
    const newAppointmentBtn = ref(null);

    const stats = ref({
      totalPatients: 0,
      todayAppointments: 0,
      weekAppointments: 0,
      pendingAppointments: 0
    });

    const statsCards = computed(() => [
      {
        key: 'totalPatients',
        title: 'Pazienti Totali',
        value: stats.value.totalPatients,
        icon: 'users',
        color: 'dental',
        trend: 12,
        subtitle: 'Rispetto al mese scorso'
      },
      {
        key: 'todayAppointments',
        title: 'Appuntamenti Oggi',
        value: stats.value.todayAppointments,
        icon: 'calendar',
        color: 'success',
        trend: 8,
        subtitle: 'In programma'
      },
      {
        key: 'weekAppointments',
        title: 'Questa Settimana',
        value: stats.value.weekAppointments,
        icon: 'clock',
        color: 'warning',
        trend: -3,
        subtitle: 'Appuntamenti totali'
      },
      {
        key: 'pendingAppointments',
        title: 'In Attesa Conferma',
        value: stats.value.pendingAppointments,
        icon: 'exclamation',
        color: 'danger',
        trend: null,
        subtitle: 'Da confermare'
      }
    ]);

    const formattedDate = computed(() => {
      const date = new Date();
      const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      };
      
      return date.toLocaleDateString('it-IT', options)
        .replace(/^\w/, c => c.toUpperCase());
    });

    const patientsLoading = computed(() => patientsStore.loading);
    const appointmentsLoading = computed(() => appointmentsStore.loading);

    const recentPatients = computed(() => {
      return patientsStore.patients ? patientsStore.patients.slice(0, 4) : [];
    });

    const todayAppointments = computed(() => {
      return appointmentsStore.todayAppointments ? appointmentsStore.todayAppointments.slice(0, 6) : [];
    });

    const loadDashboardData = async () => {
      statsLoading.value = true;

      try {
        // Load patients
        await patientsStore.loadPatients({ per_page: 10 });
        
        // Load today's appointments
        const today = new Date().toISOString().split('T')[0];
        await appointmentsStore.loadAppointmentsByDate(today);

        // Calculate stats with some demo data enhancement
        const baseStats = {
          totalPatients: patientsStore.totalPatients || 156,
          todayAppointments: (appointmentsStore.todayAppointments && appointmentsStore.todayAppointments.length) || 8,
          weekAppointments: (appointmentsStore.upcomingAppointments && appointmentsStore.upcomingAppointments.length) || 23,
          pendingAppointments: (appointmentsStore.appointments && appointmentsStore.appointments.filter ? appointmentsStore.appointments.filter(a => a.status === 'scheduled').length : 0) || 4
        };

        // Animate counter updates
        Object.keys(baseStats).forEach((key, index) => {
          setTimeout(() => {
            stats.value[key] = baseStats[key];
          }, index * 200);
        });

      } catch (error) {
        console.error('Error loading dashboard data:', error);
      } finally {
        statsLoading.value = false;
      }
    };

    const handleConfirmAppointment = async (appointmentId) => {
      await appointmentsStore.confirmAppointment(appointmentId);
      loadDashboardData();
    };

    const openNewPatientModal = () => {
      console.log('Open new patient modal');
      
      // Button animation
      if (newPatientBtn.value) {
        AnimationService.buttonPress(newPatientBtn.value);
      }
    };

    const openNewAppointmentModal = () => {
      console.log('Open new appointment modal');
      
      // Button animation
      if (newAppointmentBtn.value) {
        AnimationService.buttonPress(newAppointmentBtn.value);
      }
    };

    const initializeAnimations = () => {
      nextTick(() => {
        // Welcome section animation
        if (welcomeSection.value) {
          AnimationService.pageEnter(welcomeSection.value, () => {});
        }

        // Stats grid stagger animation
        if (statsGrid.value) {
          const statCards = statsGrid.value.querySelectorAll('.animate-slide-up');
          AnimationService.staggerIn(statCards, 0.1);
        }

        // Main content animation
        if (mainContent.value) {
          AnimationService.pageEnter(mainContent.value, () => {});
        }

        // Quick actions animation
        if (quickActions.value) {
          const actionButtons = quickActions.value.querySelectorAll('.group');
          AnimationService.staggerIn(actionButtons, 0.05);
        }

        // Animate lists when they have content
        setTimeout(() => {
          if (appointmentsList.value) {
            const appointments = appointmentsList.value.querySelectorAll('.animate-scale-in');
            AnimationService.staggerIn(appointments, 0.1);
          }

          if (patientsList.value) {
            const patients = patientsList.value.querySelectorAll('.animate-scale-in');
            AnimationService.staggerIn(patients, 0.05);
          }
        }, 1000);
      });
    };

    onMounted(() => {
      loadDashboardData();
      initializeAnimations();
    });

    onUnmounted(() => {
      AnimationService.killAll();
    });

    return {
      authStore,
      stats,
      statsCards,
      statsLoading,
      formattedDate,
      patientsLoading,
      appointmentsLoading,
      recentPatients,
      todayAppointments,
      welcomeSection,
      statsGrid,
      mainContent,
      quickActions,
      appointmentsList,
      patientsList,
      newPatientBtn,
      newAppointmentBtn,
      handleConfirmAppointment,
      openNewPatientModal,
      openNewAppointmentModal
    };
  }
};
</script>
