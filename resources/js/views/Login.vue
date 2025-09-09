<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-dental-50 via-white to-primary-50 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Background decorations -->
    <div class="absolute inset-0 overflow-hidden">
      <div class="absolute -top-40 -right-40 w-80 h-80 bg-dental-400/10 rounded-full blur-3xl floating"></div>
      <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-primary-400/10 rounded-full blur-3xl" style="animation-delay: -2s;"></div>
      <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-128 h-128 bg-gradient-to-r from-dental-100/20 to-primary-100/20 rounded-full blur-3xl"></div>
    </div>

    <div ref="loginContainer" class="relative z-10 max-w-md w-full space-y-8">
      <!-- Header -->
      <div ref="headerSection" class="text-center">
        <div class="mb-8">
          <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-dental-500 to-dental-600 rounded-3xl shadow-2xl flex items-center justify-center floating">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
          </div>
          <h1 class="text-4xl font-bold gradient-text mb-3">
            Clinica Bonacina
          </h1>
          <p class="text-lg text-gray-600 font-medium">
            Sistema di Gestione Odontoiatrica
          </p>
          <p class="text-sm text-gray-500 mt-2">
            Accedi per gestire pazienti e appuntamenti
          </p>
        </div>
      </div>
      
      <!-- Login Form -->
      <div ref="formSection" class="card-elevated p-8 bg-white/80 backdrop-blur-sm">
        <form class="space-y-6" @submit.prevent="handleLogin">
          <div class="space-y-5">
            <div>
              <label for="email" class="form-label">
                <div class="flex items-center space-x-2">
                  <svg class="w-4 h-4 text-dental-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                  </svg>
                  <span>Email</span>
                </div>
              </label>
              <input
                id="email"
                ref="emailInput"
                name="email"
                type="email"
                autocomplete="email"
                required
                v-model="form.email"
                class="form-input"
                :class="{ 
                  'border-danger-300 focus:border-danger-500 focus:ring-danger-500': errors.email,
                  'border-success-300 focus:border-success-500 focus:ring-success-500': form.email && !errors.email
                }"
                placeholder="esempio@email.com"
                @focus="onFieldFocus"
                @blur="onFieldBlur"
              >
              <Transition name="slide-up">
                <p v-if="errors.email" class="mt-2 text-sm text-danger-600 font-medium">
                  {{ errors.email[0] }}
                </p>
              </Transition>
            </div>
            
            <div>
              <label for="password" class="form-label">
                <div class="flex items-center space-x-2">
                  <svg class="w-4 h-4 text-dental-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                  </svg>
                  <span>Password</span>
                </div>
              </label>
              <div class="relative">
                <input
                  id="password"
                  ref="passwordInput"
                  name="password"
                  :type="showPassword ? 'text' : 'password'"
                  autocomplete="current-password"
                  required
                  v-model="form.password"
                  class="form-input pr-12"
                  :class="{ 
                    'border-danger-300 focus:border-danger-500 focus:ring-danger-500': errors.password,
                    'border-success-300 focus:border-success-500 focus:ring-success-500': form.password && !errors.password
                  }"
                  placeholder="Inserisci la tua password"
                  @focus="onFieldFocus"
                  @blur="onFieldBlur"
                >
                <button
                  type="button"
                  @click="togglePassword"
                  class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition-colors duration-200"
                >
                  <svg v-if="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L8.464 8.464a10.02 10.02 0 00-5.878 5.878m5.878-5.878L12 7.757m2.122 2.121L16.536 11.464a10.02 10.02 0 005.878-5.878M12 7.757l2.122 2.121M12 7.757V4a8 8 0 018 8M4.222 4.222l15.556 15.556"></path>
                  </svg>
                  <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                </button>
              </div>
              <Transition name="slide-up">
                <p v-if="errors.password" class="mt-2 text-sm text-danger-600 font-medium">
                  {{ errors.password[0] }}
                </p>
              </Transition>
            </div>
          </div>

          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <input
                id="remember"
                name="remember"
                type="checkbox"
                v-model="form.remember"
                class="h-4 w-4 text-dental-600 focus:ring-dental-500 border-gray-300 rounded transition-colors duration-200"
              >
              <label for="remember" class="ml-3 block text-sm font-medium text-gray-700">
                Ricordami
              </label>
            </div>
            <button type="button" class="text-sm font-medium text-dental-600 hover:text-dental-700 transition-colors duration-200">
              Password dimenticata?
            </button>
          </div>

          <!-- Error message -->
          <Transition
            name="slide-up"
            enter-active-class="transition-all duration-300 ease-out"
            enter-from-class="opacity-0 transform -translate-y-2"
            enter-to-class="opacity-100 transform translate-y-0"
            leave-active-class="transition-all duration-200 ease-in"
            leave-from-class="opacity-100 transform translate-y-0"
            leave-to-class="opacity-0 transform -translate-y-2"
          >
            <div v-if="error" class="bg-danger-50 border border-danger-200 rounded-2xl p-4">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div class="w-8 h-8 bg-danger-100 rounded-full flex items-center justify-center">
                    <svg class="w-4 h-4 text-danger-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                </div>
                <div class="ml-3">
                  <p class="text-sm font-medium text-danger-700">{{ error }}</p>
                </div>
              </div>
            </div>
          </Transition>

          <div>
            <button
              type="submit"
              ref="submitBtn"
              :disabled="loading"
              class="btn-primary w-full py-4 text-lg font-semibold relative overflow-hidden"
              :class="{ 'opacity-75 cursor-not-allowed': loading }"
              @click="onSubmitClick"
            >
              <Transition name="fade" mode="out-in">
                <div v-if="loading" class="flex items-center justify-center">
                  <div class="w-6 h-6 border-2 border-white border-t-transparent rounded-full animate-spin mr-3"></div>
                  <span>Accesso in corso...</span>
                </div>
                <div v-else class="flex items-center justify-center">
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                  </svg>
                  <span>Accedi</span>
                </div>
              </Transition>
            </button>
          </div>
        </form>
      </div>

      <!-- Footer -->
      <div ref="footerSection" class="text-center">
        <div class="space-y-4">
          <p class="text-sm text-gray-600">
            Sistema di gestione per la Clinica Odontoiatrica Bonacina
          </p>
          <div class="flex items-center justify-center space-x-6 text-xs text-gray-500">
            <span>© Clinica Bonacina</span>
            <span>•</span>
            <button class="hover:text-dental-600 transition-colors duration-200">Privacy</button>
            <span>•</span>
            <button class="hover:text-dental-600 transition-colors duration-200">Supporto</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, nextTick, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import AnimationService from '@/services/animations.service';

export default {
  name: 'Login',
  setup() {
    const router = useRouter();
    const authStore = useAuthStore();

    // Refs for animations
    const loginContainer = ref(null);
    const headerSection = ref(null);
    const formSection = ref(null);
    const footerSection = ref(null);
    const emailInput = ref(null);
    const passwordInput = ref(null);
    const submitBtn = ref(null);

    const form = ref({
      email: '',
      password: '',
      remember: false
    });

    const errors = ref({});
    const showPassword = ref(false);

    const loading = computed(() => authStore.loading);
    const error = computed(() => authStore.error);

    const togglePassword = () => {
      showPassword.value = !showPassword.value;
    };

    const onFieldFocus = (event) => {
      AnimationService.fieldFocus(event.target);
    };

    const onFieldBlur = (event) => {
      AnimationService.fieldBlur(event.target);
    };

    const onSubmitClick = () => {
      if (submitBtn.value) {
        AnimationService.buttonPress(submitBtn.value);
      }
    };

    const handleLogin = async () => {
      // Clear previous errors
      errors.value = {};
      authStore.clearError();

      // Add subtle loading animation
      if (submitBtn.value) {
        AnimationService.loadingPulse(submitBtn.value);
      }

      try {
        const result = await authStore.login({
          email: form.value.email,
          password: form.value.password,
          remember: form.value.remember
        });

        if (result.success) {
          // Success animation before redirect
          if (formSection.value) {
            AnimationService.pageLeave(formSection.value, () => {
              router.push('/');
            });
          } else {
            router.push('/');
          }
        } else {
          errors.value = result.errors || {};
          
          // Shake animation on error
          if (formSection.value) {
            AnimationService.buttonPress(formSection.value);
          }
        }
      } catch (error) {
        console.error('Login error:', error);
      }
    };

    const initializeAnimations = () => {
      nextTick(() => {
        // Stagger in animation for all sections
        const sections = [headerSection.value, formSection.value, footerSection.value];
        sections.forEach((section, index) => {
          if (section) {
            setTimeout(() => {
              AnimationService.pageEnter(section, () => {});
            }, index * 200);
          }
        });

        // Container animation
        if (loginContainer.value) {
          AnimationService.pageEnter(loginContainer.value, () => {});
        }
      });
    };

    onMounted(() => {
      initializeAnimations();
    });

    onUnmounted(() => {
      AnimationService.killAll();
    });

    return {
      form,
      errors,
      loading,
      error,
      showPassword,
      loginContainer,
      headerSection,
      formSection,
      footerSection,
      emailInput,
      passwordInput,
      submitBtn,
      togglePassword,
      onFieldFocus,
      onFieldBlur,
      onSubmitClick,
      handleLogin
    };
  }
};
</script>
