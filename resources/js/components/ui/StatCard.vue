<template>
  <div 
    ref="cardElement"
    class="card-elevated p-6 hover:shadow-2xl group cursor-pointer transition-all duration-300"
    @mouseenter="onHover"
    @mouseleave="onHoverOut"
  >
    <div class="flex items-center justify-between">
      <div class="flex items-center space-x-4">
        <div 
          ref="iconElement"
          :class="[
            'w-14 h-14 rounded-2xl flex items-center justify-center transition-all duration-300 group-hover:scale-110',
            iconColorClasses[color]
          ]"
        >
          <component :is="iconComponent" class="w-7 h-7 text-white stat-icon" />
        </div>
        
        <div class="flex-1 min-w-0">
          <p class="text-sm font-semibold text-gray-600 stat-title">{{ title }}</p>
          
          <div v-if="loading" class="mt-2">
            <div class="loading-shimmer h-8 w-20 rounded-lg"></div>
          </div>
          <p v-else ref="valueElement" class="text-3xl font-bold text-gray-900 mt-1 stat-value">
            {{ displayValue }}
          </p>
          
          <div class="flex items-center mt-2 space-x-2">
            <div v-if="trend !== null" class="flex items-center">
              <div 
                :class="[
                  'w-5 h-5 rounded-full flex items-center justify-center mr-2',
                  trend > 0 ? 'bg-success-100' : trend < 0 ? 'bg-danger-100' : 'bg-gray-100'
                ]"
              >
                <svg 
                  v-if="trend > 0" 
                  class="w-3 h-3 text-success-600" 
                  fill="none" 
                  stroke="currentColor" 
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M7 17l9.2-9.2M17 8v9m-9-9h9"></path>
                </svg>
                <svg 
                  v-else-if="trend < 0" 
                  class="w-3 h-3 text-danger-600" 
                  fill="none" 
                  stroke="currentColor" 
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 17l-9.2-9.2M8 16V7m9 9H8"></path>
                </svg>
              </div>
              <span 
                :class="[
                  'text-sm font-semibold',
                  trend > 0 ? 'text-success-600' : trend < 0 ? 'text-danger-600' : 'text-gray-600'
                ]"
              >
                {{ Math.abs(trend) }}%
              </span>
            </div>
            
            <p v-if="subtitle" class="text-xs text-gray-500 font-medium">{{ subtitle }}</p>
          </div>
        </div>
      </div>
      
      <!-- Additional visual element -->
      <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
        <div :class="['w-8 h-8 rounded-lg flex items-center justify-center', lightColorClasses[color]]">
          <svg class="w-4 h-4" :class="iconTextColorClasses[color]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
        </div>
      </div>
    </div>
    
    <!-- Background decoration -->
    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 opacity-5 group-hover:opacity-10 transition-opacity duration-300">
      <component :is="iconComponent" class="w-full h-full" :class="iconTextColorClasses[color]" />
    </div>
  </div>
</template>

<script>
import { computed, ref, onMounted, watch } from 'vue';
import AnimationService from '@/services/animations.service';

export default {
  name: 'StatCard',
  props: {
    title: {
      type: String,
      required: true
    },
    value: {
      type: [Number, String],
      required: true
    },
    icon: {
      type: String,
      default: 'chart'
    },
    color: {
      type: String,
      default: 'dental',
      validator: (value) => ['dental', 'primary', 'success', 'warning', 'danger', 'blue', 'green', 'yellow', 'red', 'purple', 'indigo'].includes(value)
    },
    loading: {
      type: Boolean,
      default: false
    },
    trend: {
      type: Number,
      default: null
    },
    subtitle: {
      type: String,
      default: null
    }
  },
  setup(props) {
    const cardElement = ref(null);
    const iconElement = ref(null);
    const valueElement = ref(null);
    const displayValue = ref(0);

    const iconColorClasses = {
      dental: 'bg-gradient-to-br from-dental-500 to-dental-600 shadow-dental-500/25',
      primary: 'bg-gradient-to-br from-primary-500 to-primary-600 shadow-primary-500/25',
      success: 'bg-gradient-to-br from-success-500 to-success-600 shadow-success-500/25',
      warning: 'bg-gradient-to-br from-warning-500 to-warning-600 shadow-warning-500/25',
      danger: 'bg-gradient-to-br from-danger-500 to-danger-600 shadow-danger-500/25',
      blue: 'bg-gradient-to-br from-blue-500 to-blue-600 shadow-blue-500/25',
      green: 'bg-gradient-to-br from-green-500 to-green-600 shadow-green-500/25',
      yellow: 'bg-gradient-to-br from-yellow-500 to-yellow-600 shadow-yellow-500/25',
      red: 'bg-gradient-to-br from-red-500 to-red-600 shadow-red-500/25',
      purple: 'bg-gradient-to-br from-purple-500 to-purple-600 shadow-purple-500/25',
      indigo: 'bg-gradient-to-br from-indigo-500 to-indigo-600 shadow-indigo-500/25'
    };

    const lightColorClasses = {
      dental: 'bg-dental-100',
      primary: 'bg-primary-100',
      success: 'bg-success-100',
      warning: 'bg-warning-100',
      danger: 'bg-danger-100',
      blue: 'bg-blue-100',
      green: 'bg-green-100',
      yellow: 'bg-yellow-100',
      red: 'bg-red-100',
      purple: 'bg-purple-100',
      indigo: 'bg-indigo-100'
    };

    const iconTextColorClasses = {
      dental: 'text-dental-600',
      primary: 'text-primary-600',
      success: 'text-success-600',
      warning: 'text-warning-600',
      danger: 'text-danger-600',
      blue: 'text-blue-600',
      green: 'text-green-600',
      yellow: 'text-yellow-600',
      red: 'text-red-600',
      purple: 'text-purple-600',
      indigo: 'text-indigo-600'
    };

    const iconComponents = {
      users: {
        template: `
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
        `
      },
      calendar: {
        template: `
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
        `
      },
      clock: {
        template: `
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        `
      },
      exclamation: {
        template: `
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
          </svg>
        `
      },
      chart: {
        template: `
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
          </svg>
        `
      }
    };

    const iconComponent = computed(() => {
      return iconComponents[props.icon] || iconComponents.chart;
    });

    const formattedValue = computed(() => {
      if (typeof props.value === 'number') {
        return props.value.toLocaleString();
      }
      return props.value;
    });

    const animateValue = (from, to) => {
      if (typeof to === 'number' && valueElement.value) {
        AnimationService.countUp(valueElement.value, from, to, 2);
      } else {
        displayValue.value = to;
      }
    };

    const onHover = () => {
      if (cardElement.value) {
        AnimationService.cardHover(cardElement.value);
      }
    };

    const onHoverOut = () => {
      if (cardElement.value) {
        AnimationService.cardHoverOut(cardElement.value);
      }
    };

    // Watch for value changes to trigger animations
    watch(() => props.value, (newValue, oldValue) => {
      if (!props.loading && newValue !== oldValue) {
        animateValue(oldValue || 0, newValue);
      }
    });

    onMounted(() => {
      if (!props.loading) {
        animateValue(0, props.value);
      }
      
      // Initial stats reveal animation
      if (cardElement.value) {
        AnimationService.statsReveal(cardElement.value);
      }
    });

    return {
      cardElement,
      iconElement,
      valueElement,
      displayValue,
      iconColorClasses,
      lightColorClasses,
      iconTextColorClasses,
      iconComponent,
      formattedValue,
      onHover,
      onHoverOut
    };
  }
};
</script>
