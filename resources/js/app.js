import './bootstrap';
import '../css/app.css';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './App.vue';

// Import GSAP
import { gsap } from 'gsap';

// Make GSAP available globally
window.gsap = gsap;

const pinia = createPinia();
const app = createApp(App);

// Global error handler
app.config.errorHandler = (err, instance, info) => {
  console.error('Global error:', err, info);
};

// Global properties
app.config.globalProperties.$gsap = gsap;

app.use(pinia);
app.use(router);
app.mount('#app');
