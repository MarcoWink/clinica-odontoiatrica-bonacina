import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

// Views
import Login from '@/views/Login.vue';
import MainLayout from '@/layouts/MainLayout.vue';
import Dashboard from '@/views/Dashboard.vue';
import PatientList from '@/views/patients/PatientList.vue';
import PatientDetail from '@/views/patients/PatientDetail.vue';
import AppointmentCalendar from '@/views/appointments/AppointmentCalendar.vue';

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: Login,
    meta: { requiresGuest: true }
  },
  {
    path: '/',
    component: MainLayout,
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        name: 'Dashboard',
        component: Dashboard
      },
      {
        path: '/patients',
        name: 'PatientList',
        component: PatientList
      },
      {
        path: '/patients/:id',
        name: 'PatientDetail',
        component: PatientDetail
      },
      {
        path: '/appointments',
        name: 'AppointmentCalendar',
        component: AppointmentCalendar
      }
    ]
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

// Navigation guards
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore();
  
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login');
  } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
    next('/');
  } else {
    next();
  }
});

export default router;
