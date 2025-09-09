<template>
  <div 
    ref="notificationElement"
    :class="[
      'max-w-sm w-full glass-morphism rounded-2xl shadow-2xl p-4 pointer-events-auto',
      'border-l-4',
      typeColors[type].border,
      typeColors[type].bg
    ]"
  >
    <div class="flex items-start">
      <div class="flex-shrink-0">
        <div :class="['w-8 h-8 rounded-full flex items-center justify-center', typeColors[type].iconBg]">
          <component :is="typeIcons[type]" :class="['w-5 h-5', typeColors[type].icon]" />
        </div>
      </div>
      
      <div class="ml-3 flex-1">
        <h4 v-if="title" :class="['text-sm font-semibold', typeColors[type].title]">
          {{ title }}
        </h4>
        <p :class="['text-sm', title ? 'mt-1' : '', typeColors[type].text]">
          {{ message }}
        </p>
        
        <!-- Actions -->
        <div v-if="actions.length > 0" class="mt-3 flex space-x-3">
          <button
            v-for="action in actions"
            :key="action.label"
            @click="action.handler"
            :class="[
              'text-xs font-medium px-3 py-1.5 rounded-lg transition-colors duration-200',
              action.primary ? typeColors[type].primaryAction : typeColors[type].secondaryAction
            ]"
          >
            {{ action.label }}
          </button>
        </div>
      </div>
      
      <!-- Close button -->
      <div class="ml-4 flex-shrink-0">
        <button
          @click="close"
          :class="[
            'rounded-lg p-1.5 inline-flex text-gray-400 hover:text-gray-600 focus:outline-none transition-colors duration-200',
            typeColors[type].close
          ]"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
    </div>
    
    <!-- Progress bar for auto-dismiss -->
    <div 
      v-if="autoClose"
      class="mt-3 h-1 bg-gray-200 rounded-full overflow-hidden"
    >
      <div 
        ref="progressBar"
        :class="['h-full rounded-full transition-all duration-100', typeColors[type].progress]"
        :style="{ width: progressWidth + '%' }"
      ></div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, onUnmounted } from 'vue';
import AnimationService from '@/services/animations.service';

// Icon components
const SuccessIcon = {
  template: `
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
    </svg>
  `
};

const ErrorIcon = {
  template: `
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6m0 0l6-6m-6 6l6 6"></path>
    </svg>
  `
};

const WarningIcon = {
  template: `
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
    </svg>
  `
};

const InfoIcon = {
  template: `
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
  `
};

export default {
  name: 'Notification',
  components: {
    SuccessIcon,
    ErrorIcon,
    WarningIcon,
    InfoIcon
  },
  props: {
    type: {
      type: String,
      default: 'info',
      validator: (value) => ['success', 'error', 'warning', 'info'].includes(value)
    },
    title: {
      type: String,
      default: null
    },
    message: {
      type: String,
      required: true
    },
    autoClose: {
      type: Boolean,
      default: true
    },
    duration: {
      type: Number,
      default: 5000
    },
    actions: {
      type: Array,
      default: () => []
    }
  },
  emits: ['close'],
  setup(props, { emit }) {
    const notificationElement = ref(null);
    const progressBar = ref(null);
    const progressWidth = ref(100);
    
    let autoCloseTimer = null;
    let progressTimer = null;

    const typeColors = {
      success: {
        border: 'border-l-success-500',
        bg: 'bg-success-50/90',
        iconBg: 'bg-success-100',
        icon: 'text-success-600',
        title: 'text-success-900',
        text: 'text-success-700',
        progress: 'bg-success-500',
        close: 'hover:bg-success-100',
        primaryAction: 'bg-success-600 text-white hover:bg-success-700',
        secondaryAction: 'text-success-600 hover:bg-success-100'
      },
      error: {
        border: 'border-l-danger-500',
        bg: 'bg-danger-50/90',
        iconBg: 'bg-danger-100',
        icon: 'text-danger-600',
        title: 'text-danger-900',
        text: 'text-danger-700',
        progress: 'bg-danger-500',
        close: 'hover:bg-danger-100',
        primaryAction: 'bg-danger-600 text-white hover:bg-danger-700',
        secondaryAction: 'text-danger-600 hover:bg-danger-100'
      },
      warning: {
        border: 'border-l-warning-500',
        bg: 'bg-warning-50/90',
        iconBg: 'bg-warning-100',
        icon: 'text-warning-600',
        title: 'text-warning-900',
        text: 'text-warning-700',
        progress: 'bg-warning-500',
        close: 'hover:bg-warning-100',
        primaryAction: 'bg-warning-600 text-white hover:bg-warning-700',
        secondaryAction: 'text-warning-600 hover:bg-warning-100'
      },
      info: {
        border: 'border-l-primary-500',
        bg: 'bg-primary-50/90',
        iconBg: 'bg-primary-100',
        icon: 'text-primary-600',
        title: 'text-primary-900',
        text: 'text-primary-700',
        progress: 'bg-primary-500',
        close: 'hover:bg-primary-100',
        primaryAction: 'bg-primary-600 text-white hover:bg-primary-700',
        secondaryAction: 'text-primary-600 hover:bg-primary-100'
      }
    };

    const typeIcons = {
      success: SuccessIcon,
      error: ErrorIcon,
      warning: WarningIcon,
      info: InfoIcon
    };

    const close = () => {
      if (autoCloseTimer) {
        clearTimeout(autoCloseTimer);
      }
      if (progressTimer) {
        clearInterval(progressTimer);
      }
      
      // Exit animation
      if (notificationElement.value) {
        AnimationService.notificationSlideOut(notificationElement.value);
        setTimeout(() => {
          emit('close');
        }, 300);
      } else {
        emit('close');
      }
    };

    const startAutoClose = () => {
      if (!props.autoClose) return;

      const startTime = Date.now();
      
      progressTimer = setInterval(() => {
        const elapsed = Date.now() - startTime;
        const remaining = Math.max(0, props.duration - elapsed);
        progressWidth.value = (remaining / props.duration) * 100;
        
        if (remaining <= 0) {
          clearInterval(progressTimer);
        }
      }, 50);

      autoCloseTimer = setTimeout(() => {
        close();
      }, props.duration);
    };

    onMounted(() => {
      // Entry animation
      if (notificationElement.value) {
        AnimationService.notificationSlideIn(notificationElement.value);
      }
      
      startAutoClose();
    });

    onUnmounted(() => {
      if (autoCloseTimer) {
        clearTimeout(autoCloseTimer);
      }
      if (progressTimer) {
        clearInterval(progressTimer);
      }
    });

    return {
      notificationElement,
      progressBar,
      progressWidth,
      typeColors,
      typeIcons,
      close
    };
  }
};
</script>
