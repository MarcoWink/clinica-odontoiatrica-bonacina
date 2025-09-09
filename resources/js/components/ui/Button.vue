<template>
  <component
    :is="tag"
    :to="to"
    :href="href"
    :type="tag === 'button' ? type : undefined"
    :disabled="disabled || loading"
    :class="buttonClasses"
    @click="handleClick"
    ref="buttonElement"
  >
    <!-- Loading state -->
    <div v-if="loading" class="flex items-center justify-center">
      <LoadingSpinner 
        :size="spinnerSize" 
        :color="spinnerColor"
        :class="{ 'mr-2': $slots.default }"
      />
      <slot v-if="$slots.default" />
    </div>

    <!-- Normal state -->
    <div v-else class="flex items-center justify-center">
      <!-- Left icon -->
      <component 
        v-if="iconLeft" 
        :is="iconLeft" 
        :class="[iconSizeClasses[size], { 'mr-2': $slots.default }]"
      />
      
      <!-- Default slot -->
      <slot />
      
      <!-- Right icon -->
      <component 
        v-if="iconRight" 
        :is="iconRight" 
        :class="[iconSizeClasses[size], { 'ml-2': $slots.default }]"
      />
    </div>

    <!-- Ripple effect -->
    <span 
      v-if="ripple"
      ref="rippleElement"
      class="absolute inset-0 overflow-hidden rounded-inherit"
    >
      <span 
        v-for="(rippleItem, index) in ripples"
        :key="index"
        class="absolute bg-white/20 rounded-full pointer-events-none animate-ping"
        :style="rippleItem.style"
      ></span>
    </span>
  </component>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import LoadingSpinner from './LoadingSpinner.vue';
import AnimationService from '@/services/animations.service';

export default {
  name: 'Button',
  components: {
    LoadingSpinner
  },
  props: {
    // Button type and behavior
    tag: {
      type: String,
      default: 'button',
      validator: (value) => ['button', 'router-link', 'a'].includes(value)
    },
    type: {
      type: String,
      default: 'button',
      validator: (value) => ['button', 'submit', 'reset'].includes(value)
    },
    to: {
      type: [String, Object],
      default: null
    },
    href: {
      type: String,
      default: null
    },

    // Appearance
    variant: {
      type: String,
      default: 'primary',
      validator: (value) => ['primary', 'secondary', 'ghost', 'outline', 'danger', 'success', 'warning'].includes(value)
    },
    size: {
      type: String,
      default: 'md',
      validator: (value) => ['xs', 'sm', 'md', 'lg', 'xl'].includes(value)
    },
    rounded: {
      type: String,
      default: 'md',
      validator: (value) => ['none', 'sm', 'md', 'lg', 'xl', 'full'].includes(value)
    },

    // State
    disabled: {
      type: Boolean,
      default: false
    },
    loading: {
      type: Boolean,
      default: false
    },

    // Icons
    iconLeft: {
      type: Object,
      default: null
    },
    iconRight: {
      type: Object,
      default: null
    },

    // Effects
    ripple: {
      type: Boolean,
      default: true
    },
    animate: {
      type: Boolean,
      default: true
    }
  },
  emits: ['click'],
  setup(props, { emit }) {
    const buttonElement = ref(null);
    const rippleElement = ref(null);
    const ripples = ref([]);

    const baseClasses = 'relative inline-flex items-center justify-center font-semibold transition-all duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed overflow-hidden';

    const variantClasses = {
      primary: 'bg-gradient-to-r from-dental-600 to-dental-700 hover:from-dental-700 hover:to-dental-800 text-white shadow-lg hover:shadow-xl focus:ring-dental-500 transform hover:scale-105',
      secondary: 'bg-white hover:bg-gray-50 text-gray-700 border-2 border-gray-200 hover:border-gray-300 shadow-md hover:shadow-lg focus:ring-dental-500 transform hover:scale-105',
      ghost: 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:ring-dental-500',
      outline: 'border-2 border-dental-600 text-dental-600 hover:bg-dental-600 hover:text-white focus:ring-dental-500 transform hover:scale-105',
      danger: 'bg-gradient-to-r from-danger-600 to-danger-700 hover:from-danger-700 hover:to-danger-800 text-white shadow-lg hover:shadow-xl focus:ring-danger-500 transform hover:scale-105',
      success: 'bg-gradient-to-r from-success-600 to-success-700 hover:from-success-700 hover:to-success-800 text-white shadow-lg hover:shadow-xl focus:ring-success-500 transform hover:scale-105',
      warning: 'bg-gradient-to-r from-warning-600 to-warning-700 hover:from-warning-700 hover:to-warning-800 text-white shadow-lg hover:shadow-xl focus:ring-warning-500 transform hover:scale-105'
    };

    const sizeClasses = {
      xs: 'px-3 py-1.5 text-xs',
      sm: 'px-4 py-2 text-sm',
      md: 'px-6 py-3 text-sm',
      lg: 'px-8 py-4 text-base',
      xl: 'px-10 py-5 text-lg'
    };

    const roundedClasses = {
      none: 'rounded-none',
      sm: 'rounded-sm',
      md: 'rounded-lg',
      lg: 'rounded-xl',
      xl: 'rounded-2xl',
      full: 'rounded-full'
    };

    const iconSizeClasses = {
      xs: 'w-3 h-3',
      sm: 'w-4 h-4',
      md: 'w-5 h-5',
      lg: 'w-6 h-6',
      xl: 'w-7 h-7'
    };

    const buttonClasses = computed(() => [
      baseClasses,
      variantClasses[props.variant],
      sizeClasses[props.size],
      roundedClasses[props.rounded]
    ]);

    const spinnerSize = computed(() => {
      return props.size === 'xs' ? 'xs' : props.size === 'sm' ? 'sm' : 'sm';
    });

    const spinnerColor = computed(() => {
      return ['primary', 'danger', 'success', 'warning'].includes(props.variant) ? 'white' : 'dental';
    });

    const createRipple = (event) => {
      if (!props.ripple || !rippleElement.value) return;

      const button = buttonElement.value;
      const rect = button.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = event.clientX - rect.left - size / 2;
      const y = event.clientY - rect.top - size / 2;

      const ripple = {
        style: {
          width: `${size}px`,
          height: `${size}px`,
          left: `${x}px`,
          top: `${y}px`
        }
      };

      ripples.value.push(ripple);

      // Remove ripple after animation
      setTimeout(() => {
        ripples.value.shift();
      }, 600);
    };

    const handleClick = (event) => {
      if (props.disabled || props.loading) return;

      // Create ripple effect
      createRipple(event);

      // Button press animation
      if (props.animate && buttonElement.value) {
        AnimationService.buttonPress(buttonElement.value);
      }

      emit('click', event);
    };

    return {
      buttonElement,
      rippleElement,
      ripples,
      buttonClasses,
      iconSizeClasses,
      spinnerSize,
      spinnerColor,
      handleClick
    };
  }
};
</script>

<style scoped>
.rounded-inherit {
  border-radius: inherit;
}
</style>
