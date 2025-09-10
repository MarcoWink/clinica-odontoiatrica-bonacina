<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100 dark:from-gray-900 dark:via-gray-800 dark:to-slate-900">
    <!-- Mobile menu button - fixed positioning for better accessibility -->
    <button 
      data-drawer-target="default-sidebar" 
      data-drawer-toggle="default-sidebar" 
      aria-controls="default-sidebar" 
      type="button" 
      class="fixed top-4 left-4 z-50 inline-flex items-center justify-center w-12 h-12 text-gray-600 dark:text-gray-300 bg-white dark:bg-gray-800 rounded-xl shadow-lg md:hidden hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-dental-600 dark:hover:text-dental-400 focus:outline-none focus:ring-2 focus:ring-dental-500/50 transition-all duration-200 border border-gray-200 dark:border-gray-600"
      @click="toggleSidebar"
      ref="menuBtn"
    >
      <span class="sr-only">{{ sidebarOpen ? 'Close sidebar' : 'Open sidebar' }}</span>
      <i :class="[
        'fas transition-transform duration-300',
        sidebarOpen ? 'fa-times rotate-180' : 'fa-bars'
      ]"></i>
    </button>

    <!-- Mobile backdrop overlay with improved UX -->
    <Transition
      enter-active-class="transition-opacity duration-300 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div 
        v-if="sidebarOpen && isMobile" 
        class="fixed inset-0 z-30 bg-gray-900/60 backdrop-blur-sm md:hidden"
        @click="closeSidebar"
      ></div>
    </Transition>

    <!-- Sidebar with improved mobile responsiveness -->
    <aside 
      id="default-sidebar" 
      :class="sidebarClasses" 
      :style="sidebarStyles"
      aria-label="Sidebar"
      ref="sidebar"
    >
      <div class="h-full flex flex-col border-r border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800">
        <!-- Logo Section -->
        <div class="flex-shrink-0 px-6 py-6 bg-gradient-to-r from-dental-600 via-dental-500 to-dental-600 dark:from-dental-700 dark:via-dental-600 dark:to-dental-700 relative">
          <!-- Close button for mobile -->
          <button
            v-if="isMobile"
            @click="closeSidebar"
            class="absolute top-4 right-4 w-8 h-8 bg-white/20 hover:bg-white/30 rounded-lg flex items-center justify-center transition-colors duration-200"
          >
            <i class="fas fa-times text-white text-sm"></i>
          </button>
          
          <div class="text-center">
            <div class="w-12 h-12 mx-auto mb-2 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/30">
              <i class="fas fa-tooth text-white text-2xl"></i>
            </div>
            <h1 class="text-lg font-bold text-white tracking-wide">Clinica Bonacina</h1>
            <p class="text-xs text-dental-100 font-medium">Centro Odontoiatrico</p>
          </div>
        </div>

        <!-- Navigation Items - scrollable area -->
        <div class="flex-1 overflow-y-auto px-3 py-4">
          <ul class="space-y-2 font-medium">
            <li v-for="item in navigationItems" :key="item.name">
              <router-link 
                :to="item.to"
                :class="[
                  'flex items-center p-3 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white group transition-all duration-200',
                  isActiveRoute(item.activeRoutes) ? 'bg-dental-500 dark:bg-dental-600 text-white shadow-lg' : ''
                ]"
                @click="onNavItemClick"
              >
                <i :class="[
                  item.icon,
                  'w-5 h-5 transition duration-200',
                  isActiveRoute(item.activeRoutes) ? 'text-white' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300'
                ]"></i>
                <span class="ms-3 font-medium">{{ item.name }}</span>
              </router-link>
            </li>
          </ul>
        </div>

        <!-- User section at bottom - fixed -->
        <div class="flex-shrink-0 p-4 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
          <div class="flex items-center p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-all duration-200">
            <div class="flex-shrink-0">
              <div class="w-10 h-10 bg-gradient-to-br from-dental-400 to-dental-600 rounded-lg flex items-center justify-center shadow-lg">
                <span class="text-sm font-bold text-white">
                  {{ userInitials }}
                </span>
              </div>
            </div>
            <div class="ml-3 flex-1 min-w-0">
              <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ authStore.userName }}</p>
              <p class="text-xs text-gray-600 dark:text-gray-300 truncate">{{ authStore.userEmail }}</p>
            </div>
            <button
              @click="logout"
              ref="logoutBtn"
              class="ml-2 p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 transition-all duration-200 group"
              title="Logout"
            >
              <i class="fas fa-sign-out-alt text-sm"></i>
            </button>
          </div>
        </div>
      </div>
    </aside>

    <!-- Main content area with proper margin for sidebar -->
    <div 
      :class="['transition-all duration-300 min-h-screen', isMobile ? 'pt-20 px-4 pb-4' : 'ml-80']"
    >
      <div class="flex-1 lg:flex lg:flex-col">
      <!-- Top bar -->
      <div class="sticky top-0 z-10 glass-morphism border-b border-white/20 dark:border-gray-700/20 backdrop-blur-xl">
        <div :class="['flex items-center justify-between h-18', isMobile ? 'px-4' : 'px-6']">

          <!-- Page title and breadcrumb -->
          <div class="flex-1 lg:flex-none">
            <div class="flex items-center space-x-3">
              <div v-if="breadcrumb" class="hidden md:flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-chevron-right text-xs"></i>
                <span>{{ breadcrumb }}</span>
              </div>
            </div>
          </div>

          <!-- Search and actions -->
          <div class="flex items-center space-x-4">
            <!-- Search (desktop only) -->
            <div class="hidden md:block relative">
              <div class="relative group">
                <input
                  type="text"
                  placeholder="Cerca pazienti..."
                  class="w-80 pl-12 pr-4 py-3 rounded-2xl border-0 bg-white/60 dark:bg-gray-800/60 backdrop-blur-sm placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:ring-2 focus:ring-dental-500/50 transition-all duration-200 shadow-lg"
                  v-model="searchQuery"
                  @keyup.enter="handleSearch"
                  @focus="onSearchFocus"
                  @blur="onSearchBlur"
                  ref="searchInput"
                >
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center">
                  <i class="fas fa-search text-gray-400 dark:text-gray-500 group-focus-within:text-dental-500 transition-colors duration-200"></i>
                </div>
              </div>
            </div>

            <!-- Quick actions -->
            <div class="flex items-center space-x-2">
              <!-- Notifications -->
              <button 
                ref="notificationBtn"
                class="relative p-3 text-gray-600 hover:text-dental-600 hover:bg-white/50 dark:text-gray-400 dark:hover:text-dental-400 dark:hover:bg-gray-800/50 rounded-2xl transition-all duration-200 group"
                @click="toggleNotifications"
              >
                <i class="fas fa-bell text-lg group-hover:scale-110 transition-transform duration-200"></i>
                <span v-if="notificationsStore.unreadCount > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-danger-500 text-white text-xs rounded-full flex items-center justify-center font-bold animate-pulse">
                  {{ notificationsStore.unreadCount }}
                </span>
              </button>

              <!-- Theme toggle -->
              <button 
                ref="themeBtn"
                class="p-3 text-gray-600 hover:text-dental-600 hover:bg-white/50 dark:text-gray-400 dark:hover:text-dental-400 dark:hover:bg-gray-800/50 rounded-2xl transition-all duration-200 group"
                @click="toggleTheme"
                :title="themeStore.themeLabel"
              >
                <i :class="[themeStore.themeIcon, 'text-lg group-hover:rotate-180 transition-transform duration-300']"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Page content with smooth transitions -->
      <main :class="['flex-1 overflow-y-auto', isMobile ? 'p-4' : 'p-8']">
        <router-view />
      </main>
      </div>
    </div>

    <!-- Notification panel -->
    <Transition
      enter-active-class="transition-all duration-300 ease-out"
      enter-from-class="opacity-0 translate-x-full"
      enter-to-class="opacity-100 translate-x-0"
      leave-active-class="transition-all duration-200 ease-in"
      leave-from-class="opacity-100 translate-x-0"
      leave-to-class="opacity-0 translate-x-full"
    >
      <div 
        v-if="notificationsStore.showPanel"
        class="fixed top-24 right-4 z-50"
      >
        <NotificationPanel @close="notificationsStore.hidePanel" />
      </div>
    </Transition>
  </div>
</template>

<script>
import { useAuthStore } from '@/stores/auth';
import { usePatientsStore } from '@/stores/patients';
import { useNotificationsStore } from '@/stores/notifications';
import { useThemeStore } from '@/stores/theme';
import { computed, ref, onMounted, onUnmounted, nextTick } from 'vue';
import { useRouter } from 'vue-router';
import AnimationService from '@/services/animations.service';
import NotificationPanel from '@/components/ui/NotificationPanel.vue';

// FontAwesome icon classes for navigation
const iconClasses = {
  dashboard: 'fas fa-chart-pie',
  patients: 'fas fa-user-injured', 
  appointments: 'fas fa-calendar-alt'
};

export default {
  name: 'MainLayout',
  components: {
    NotificationPanel
  },
  setup() {
    const authStore = useAuthStore();
    const patientsStore = usePatientsStore();
    const notificationsStore = useNotificationsStore();
    const themeStore = useThemeStore();
    const router = useRouter();
    
    const sidebarOpen = ref(false);
    const searchQuery = ref('');
    const isMobile = ref(window.innerWidth < 768); // md breakpoint for better mobile detection

    // Refs for animations
    const sidebar = ref(null);
    const menuBtn = ref(null);
    const logoutBtn = ref(null);
    const searchInput = ref(null);
    const notificationBtn = ref(null);
    const themeBtn = ref(null);

    const navigationItems = [
      {
        name: 'Dashboard',
        to: '/',
        icon: iconClasses.dashboard,
        activeRoutes: ['Dashboard']
      },
      {
        name: 'Pazienti',
        to: '/patients',
        icon: iconClasses.patients,
        activeRoutes: ['PatientList', 'PatientDetail']
      },
      {
        name: 'Appuntamenti',
        to: '/appointments',
        icon: iconClasses.appointments,
        activeRoutes: ['AppointmentCalendar']
      }
    ];

    const userInitials = computed(() => {
      const name = authStore.userName;
      if (name) {
        const parts = name.split(' ');
        return parts.map(part => part.charAt(0).toUpperCase()).join('').substring(0, 2);
      }
      return 'U';
    });

    const pageTitle = computed(() => {
      const routeName = router.currentRoute.value.name;
      const titles = {
        'Dashboard': 'Dashboard',
        'PatientList': 'Gestione Pazienti',
        'PatientDetail': 'Dettagli Paziente',
        'AppointmentCalendar': 'Calendario Appuntamenti'
      };
      return titles[routeName] || 'Clinica Bonacina';
    });

    const breadcrumb = computed(() => {
      const routeName = router.currentRoute.value.name;
      const breadcrumbs = {
        'PatientDetail': 'Dettagli',
        'AppointmentCalendar': 'Calendario'
      };
      return breadcrumbs[routeName] || null;
    });

    const sidebarClasses = computed(() => {
      const baseClasses = 'fixed top-0 left-0 h-screen transition-transform duration-300 ease-in-out bg-white dark:bg-gray-800 shadow-xl dark:shadow-2xl';
      const widthClasses = isMobile.value ? 'w-72 z-50' : 'w-80 z-40';
      
      return `${baseClasses} ${widthClasses}`;
    });

    const sidebarStyles = computed(() => {
      if (isMobile.value) {
        // Forza il transform con CSS inline per essere sicuri
        return {
          transform: sidebarOpen.value ? 'translateX(0)' : 'translateX(-100%)'
        };
      } else {
        return {
          transform: 'translateX(0)'
        };
      }
    });

    const isActiveRoute = (activeRoutes) => {
      return activeRoutes.includes(router.currentRoute.value.name);
    };

    const toggleSidebar = () => {
      sidebarOpen.value = !sidebarOpen.value;
      
      // Button animation
      if (menuBtn.value) {
        AnimationService.buttonPress(menuBtn.value);
      }
    };

    const closeSidebar = () => {
      sidebarOpen.value = false;
    };

    const toggleNotifications = () => {
      notificationsStore.togglePanel();
      
      // Button animation
      if (notificationBtn.value) {
        AnimationService.buttonPress(notificationBtn.value);
      }
    };

    const toggleTheme = () => {
      themeStore.toggleTheme();
      
      // Button animation
      if (themeBtn.value) {
        AnimationService.buttonPress(themeBtn.value);
      }
    };

    const logout = async () => {
      // Logout button animation
      if (logoutBtn.value) {
        AnimationService.buttonPress(logoutBtn.value);
      }
      
      await authStore.logout();
      router.push('/login');
    };

    const handleSearch = () => {
      if (searchQuery.value.trim()) {
        patientsStore.searchPatients(searchQuery.value.trim());
        
        // Navigate to patients page if not already there
        if (router.currentRoute.value.name !== 'PatientList') {
          router.push('/patients');
        }
      }
    };

    const onSearchFocus = () => {
      if (searchInput.value) {
        AnimationService.fieldFocus(searchInput.value);
      }
    };

    const onSearchBlur = () => {
      if (searchInput.value) {
        AnimationService.fieldBlur(searchInput.value);
      }
    };

    const onNavItemClick = () => {
      if (isMobile.value) {
        sidebarOpen.value = false;
      }
    };

    const onPageEnter = (element) => {
      AnimationService.pageEnter(element, () => {});
    };

    const onPageLeave = (element, done) => {
      AnimationService.pageLeave(element, done);
    };


    const handleResize = () => {
      const wasMobile = isMobile.value;
      isMobile.value = window.innerWidth < 768; // md breakpoint
      
      // Close sidebar when switching from mobile to desktop
      if (wasMobile && !isMobile.value) {
        sidebarOpen.value = false;
      }
      
      // Ensure sidebar is closed when first loading on mobile
      if (isMobile.value && sidebarOpen.value === undefined) {
        sidebarOpen.value = false;
      }
    };

    // Touch gesture handling for better mobile UX
    let touchStartX = 0;
    let touchStartY = 0;
    
    const handleTouchStart = (event) => {
      if (!isMobile.value) return;
      touchStartX = event.touches[0].clientX;
      touchStartY = event.touches[0].clientY;
    };

    const handleTouchMove = (event) => {
      if (!isMobile.value || !touchStartX || !touchStartY) return;
      
      const touchEndX = event.touches[0].clientX;
      const touchEndY = event.touches[0].clientY;
      
      const deltaX = touchEndX - touchStartX;
      const deltaY = touchEndY - touchStartY;
      
      // Prevent default if it's a horizontal swipe
      if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 10) {
        event.preventDefault();
      }
    };

    const handleTouchEnd = (event) => {
      if (!isMobile.value || !touchStartX || !touchStartY) return;
      
      const touchEndX = event.changedTouches[0].clientX;
      const touchEndY = event.changedTouches[0].clientY;
      
      const deltaX = touchEndX - touchStartX;
      const deltaY = touchEndY - touchStartY;
      
      // Check if it's a swipe gesture (more horizontal than vertical)
      if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 50) {
        if (deltaX > 0 && touchStartX < 50) {
          // Swipe right from left edge - open sidebar
          if (!sidebarOpen.value) {
            sidebarOpen.value = true;
          }
        } else if (deltaX < 0 && sidebarOpen.value) {
          // Swipe left when sidebar is open - close sidebar
          closeSidebar();
        }
      }
      
      // Reset touch coordinates
      touchStartX = 0;
      touchStartY = 0;
    };

    // Close notifications when clicking outside
    const handleClickOutside = (event) => {
      if (notificationsStore.showPanel && notificationBtn.value && !notificationBtn.value.contains(event.target)) {
        // Check if click is outside the notification panel
        const panel = document.querySelector('.notification-panel');
        if (panel && !panel.contains(event.target)) {
          notificationsStore.hidePanel();
        }
      }
    };

    onMounted(() => {
      // Initialize theme
      themeStore.initializeTheme();
      
      // Initialize sample notifications
      notificationsStore.initializeSampleNotifications();
      
      // Ensure proper initial state
      handleResize();
      
      // Force sidebar closed on mobile at startup
      if (isMobile.value) {
        sidebarOpen.value = false;
      }
      
      window.addEventListener('resize', handleResize);
      document.addEventListener('click', handleClickOutside);
      
      // Add passive touch listeners to document for better performance
      document.addEventListener('touchstart', handleTouchStart, { passive: true });
      document.addEventListener('touchmove', handleTouchMove, { passive: false });
      document.addEventListener('touchend', handleTouchEnd, { passive: true });
      
      // Initial animations
      nextTick(() => {
        if (sidebar.value) {
          AnimationService.sidebarSlideIn(sidebar.value);
        }
      });
    });

    onUnmounted(() => {
      window.removeEventListener('resize', handleResize);
      document.removeEventListener('click', handleClickOutside);
      document.removeEventListener('touchstart', handleTouchStart);
      document.removeEventListener('touchmove', handleTouchMove);
      document.removeEventListener('touchend', handleTouchEnd);
      AnimationService.killAll();
    });

    return {
      authStore,
      notificationsStore,
      themeStore,
      sidebarOpen,
      searchQuery,
      isMobile,
      navigationItems,
      userInitials,
      pageTitle,
      breadcrumb,
      sidebarClasses,
      sidebarStyles,
      sidebar,
      menuBtn,
      logoutBtn,
      searchInput,
      notificationBtn,
      themeBtn,
      isActiveRoute,
      toggleSidebar,
      closeSidebar,
      toggleNotifications,
      toggleTheme,
      logout,
      handleSearch,
      onSearchFocus,
      onSearchBlur,
      onNavItemClick,
      onPageEnter,
      onPageLeave,
      handleTouchStart,
      handleTouchMove,
      handleTouchEnd
    };
  }
};
</script>
