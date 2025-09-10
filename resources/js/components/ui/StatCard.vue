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
          <i :class="iconClass" class="text-white stat-icon text-xl"></i>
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
                <i 
                  v-if="trend > 0" 
                  class="fas fa-arrow-up text-success-600 text-xs"
                ></i>
                <i 
                  v-else-if="trend < 0" 
                  class="fas fa-arrow-down text-danger-600 text-xs"
                ></i>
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
          <i class="fas fa-chevron-right" :class="iconTextColorClasses[color]"></i>
        </div>
      </div>
    </div>
    
    <!-- Background decoration -->
    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 opacity-5 group-hover:opacity-10 transition-opacity duration-300">
      <i :class="[iconClass, 'text-8xl', iconTextColorClasses[color]]"></i>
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

    const iconClasses = {
      users: 'fas fa-users',
      calendar: 'fas fa-calendar-alt',
      clock: 'fas fa-clock',
      exclamation: 'fas fa-exclamation-triangle',
      chart: 'fas fa-chart-bar'
    };

    const iconClass = computed(() => {
      return iconClasses[props.icon] || iconClasses.chart;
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
      iconClass,
      formattedValue,
      onHover,
      onHoverOut
    };
  }
};
</script>
