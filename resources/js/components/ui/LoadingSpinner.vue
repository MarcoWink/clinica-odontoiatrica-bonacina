<template>
  <div 
    :class="[
      'relative inline-flex items-center justify-center',
      sizeClasses[size]
    ]"
  >
    <!-- Primary spinner -->
    <div 
      :class="[
        'animate-spin rounded-full border-4',
        colorClasses[color],
        sizeClasses[size]
      ]"
    ></div>
    
    <!-- Secondary spinner (optional overlay) -->
    <div 
      v-if="overlay"
      :class="[
        'absolute animate-spin rounded-full border-4 border-t-transparent',
        overlayColorClasses[color],
        sizeClasses[size]
      ]"
      style="animation-direction: reverse; animation-duration: 1.5s;"
    ></div>

    <!-- Pulse dot in center -->
    <div 
      v-if="pulse"
      :class="[
        'absolute rounded-full animate-pulse',
        pulseColorClasses[color],
        pulseSizeClasses[size]
      ]"
    ></div>

    <!-- Text label -->
    <span 
      v-if="label" 
      :class="[
        'ml-3 font-medium animate-pulse',
        textColorClasses[color],
        textSizeClasses[size]
      ]"
    >
      {{ label }}
    </span>
  </div>
</template>

<script>
export default {
  name: 'LoadingSpinner',
  props: {
    size: {
      type: String,
      default: 'md',
      validator: (value) => ['xs', 'sm', 'md', 'lg', 'xl'].includes(value)
    },
    color: {
      type: String,
      default: 'dental',
      validator: (value) => ['dental', 'primary', 'success', 'warning', 'danger', 'white'].includes(value)
    },
    overlay: {
      type: Boolean,
      default: false
    },
    pulse: {
      type: Boolean,
      default: false
    },
    label: {
      type: String,
      default: null
    }
  },
  setup() {
    const sizeClasses = {
      xs: 'w-4 h-4',
      sm: 'w-6 h-6',
      md: 'w-8 h-8',
      lg: 'w-12 h-12',
      xl: 'w-16 h-16'
    };

    const colorClasses = {
      dental: 'border-dental-200 border-t-dental-500',
      primary: 'border-primary-200 border-t-primary-500',
      success: 'border-success-200 border-t-success-500',
      warning: 'border-warning-200 border-t-warning-500',
      danger: 'border-danger-200 border-t-danger-500',
      white: 'border-white/20 border-t-white'
    };

    const overlayColorClasses = {
      dental: 'border-dental-100 border-t-dental-300',
      primary: 'border-primary-100 border-t-primary-300',
      success: 'border-success-100 border-t-success-300',
      warning: 'border-warning-100 border-t-warning-300',
      danger: 'border-danger-100 border-t-danger-300',
      white: 'border-white/10 border-t-white/50'
    };

    const pulseColorClasses = {
      dental: 'bg-dental-500',
      primary: 'bg-primary-500',
      success: 'bg-success-500',
      warning: 'bg-warning-500',
      danger: 'bg-danger-500',
      white: 'bg-white'
    };

    const pulseSizeClasses = {
      xs: 'w-1 h-1',
      sm: 'w-1.5 h-1.5',
      md: 'w-2 h-2',
      lg: 'w-3 h-3',
      xl: 'w-4 h-4'
    };

    const textColorClasses = {
      dental: 'text-dental-600',
      primary: 'text-primary-600',
      success: 'text-success-600',
      warning: 'text-warning-600',
      danger: 'text-danger-600',
      white: 'text-white'
    };

    const textSizeClasses = {
      xs: 'text-xs',
      sm: 'text-sm',
      md: 'text-sm',
      lg: 'text-base',
      xl: 'text-lg'
    };

    return {
      sizeClasses,
      colorClasses,
      overlayColorClasses,
      pulseColorClasses,
      pulseSizeClasses,
      textColorClasses,
      textSizeClasses
    };
  }
};
</script>
