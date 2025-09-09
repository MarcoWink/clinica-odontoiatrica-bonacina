<template>
  <div id="app" class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100">
    <!-- Global loading overlay -->
    <Transition
      name="fade"
      enter-active-class="transition-opacity duration-300 ease-out"
      leave-active-class="transition-opacity duration-200 ease-in"
    >
      <div 
        v-if="globalLoading"
        class="fixed inset-0 z-50 bg-white/80 backdrop-blur-sm flex items-center justify-center"
      >
        <div class="text-center">
          <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-dental-500 to-dental-600 rounded-3xl shadow-2xl flex items-center justify-center animate-bounce">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
          </div>
          <h3 class="text-lg font-semibold text-gray-900 mb-2">Clinica Bonacina</h3>
          <p class="text-sm text-gray-600">Caricamento in corso...</p>
        </div>
      </div>
    </Transition>

    <!-- Main app content with page transitions -->
    <router-view />

    <!-- Global notification container -->
    <Teleport to="body">
      <div 
        id="notifications"
        class="fixed top-4 right-4 z-50 space-y-4 pointer-events-none"
      >
        <!-- Notifications will be rendered here -->
      </div>
    </Teleport>

    <!-- Global modal container -->
    <Teleport to="body">
      <div id="modals"></div>
    </Teleport>
  </div>
</template>

<script>
import { ref, onMounted, watch } from 'vue';
import { useRouter } from 'vue-router';

export default {
  name: 'App',
  setup() {
    const router = useRouter();
    const globalLoading = ref(true);

    // Hide global loading after initial load
    onMounted(() => {
      setTimeout(() => {
        globalLoading.value = false;
      }, 1000);
    });

    // Show loading on route changes (optional)
    watch(
      () => router.currentRoute.value,
      (to, from) => {
        if (from && to.path !== from.path) {
          globalLoading.value = true;
          setTimeout(() => {
            globalLoading.value = false;
          }, 500);
        }
      }
    );

    return {
      globalLoading
    };
  }
}
</script>

<style>
/* Global styles are loaded from app.css with Tailwind */

/* Additional Vue transition classes */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.slide-up-enter-active {
  transition: all 0.3s ease-out;
}

.slide-up-leave-active {
  transition: all 0.2s ease-in;
}

.slide-up-enter-from {
  opacity: 0;
  transform: translateY(10px);
}

.slide-up-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

/* Smooth scrolling for the entire app */
html {
  scroll-behavior: smooth;
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, #0d9488, #14b8a6);
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(180deg, #0f766e, #0d9488);
}

/* Focus visible for better accessibility */
*:focus-visible {
  outline: 2px solid #14b8a6;
  outline-offset: 2px;
}

/* Disable focus outline for mouse users */
*:focus:not(:focus-visible) {
  outline: none;
}

/* Selection colors */
::selection {
  background-color: #ccfbf1;
  color: #134e4a;
}

/* Improved text rendering */
body {
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  text-rendering: optimizeLegibility;
}
</style>