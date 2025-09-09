import { defineStore } from 'pinia';
import appointmentService from '@/services/appointment.service';

export const useAppointmentsStore = defineStore('appointments', {
  state: () => ({
    appointments: [],
    currentAppointment: null,
    loading: false,
    pagination: {
      current_page: 1,
      last_page: 1,
      per_page: 15,
      total: 0,
      from: 0,
      to: 0
    },
    filters: {
      date: '',
      type: '',
      status: '',
      patient_id: '',
      page: 1
    },
    error: null
  }),

  actions: {
    async loadAppointments(params = {}) {
      this.loading = true;
      this.error = null;

      try {
        const result = await appointmentService.getAppointments({
          ...this.filters,
          ...params
        });

        if (result.success) {
          this.appointments = result.data;
          this.pagination = result.pagination;
          
          return {
            success: true,
            data: result.data
          };
        } else {
          this.error = result.message;
          
          return {
            success: false,
            message: result.message
          };
        }
      } catch (error) {
        this.error = 'An unexpected error occurred';
        
        return {
          success: false,
          message: 'An unexpected error occurred'
        };
      } finally {
        this.loading = false;
      }
    },

    async loadAppointment(id) {
      this.loading = true;
      this.error = null;

      try {
        const result = await appointmentService.getAppointment(id);

        if (result.success) {
          this.currentAppointment = result.data;
          
          return {
            success: true,
            data: result.data
          };
        } else {
          this.error = result.message;
          
          return {
            success: false,
            message: result.message
          };
        }
      } catch (error) {
        this.error = 'An unexpected error occurred';
        
        return {
          success: false,
          message: 'An unexpected error occurred'
        };
      } finally {
        this.loading = false;
      }
    },

    async createAppointment(appointmentData) {
      this.loading = true;
      this.error = null;

      try {
        const result = await appointmentService.createAppointment(appointmentData);

        if (result.success) {
          // Refresh the list to include the new appointment
          await this.loadAppointments();
          
          return {
            success: true,
            data: result.data,
            message: result.message
          };
        } else {
          this.error = result.message;
          
          return {
            success: false,
            message: result.message,
            errors: result.errors || {}
          };
        }
      } catch (error) {
        this.error = 'An unexpected error occurred';
        
        return {
          success: false,
          message: 'An unexpected error occurred'
        };
      } finally {
        this.loading = false;
      }
    },

    async updateAppointment(id, appointmentData) {
      this.loading = true;
      this.error = null;

      try {
        const result = await appointmentService.updateAppointment(id, appointmentData);

        if (result.success) {
          // Update the appointment in the list
          const index = this.appointments.findIndex(a => a.id === id);
          if (index !== -1) {
            this.appointments[index] = result.data;
          }
          
          // Update current appointment if it's the same
          if (this.currentAppointment && this.currentAppointment.id === id) {
            this.currentAppointment = result.data;
          }
          
          return {
            success: true,
            data: result.data,
            message: result.message
          };
        } else {
          this.error = result.message;
          
          return {
            success: false,
            message: result.message,
            errors: result.errors || {}
          };
        }
      } catch (error) {
        this.error = 'An unexpected error occurred';
        
        return {
          success: false,
          message: 'An unexpected error occurred'
        };
      } finally {
        this.loading = false;
      }
    },

    async deleteAppointment(id) {
      this.loading = true;
      this.error = null;

      try {
        const result = await appointmentService.deleteAppointment(id);

        if (result.success) {
          // Remove the appointment from the list
          this.appointments = this.appointments.filter(a => a.id !== id);
          
          // Clear current appointment if it was deleted
          if (this.currentAppointment && this.currentAppointment.id === id) {
            this.currentAppointment = null;
          }
          
          return {
            success: true,
            message: result.message
          };
        } else {
          this.error = result.message;
          
          return {
            success: false,
            message: result.message
          };
        }
      } catch (error) {
        this.error = 'An unexpected error occurred';
        
        return {
          success: false,
          message: 'An unexpected error occurred'
        };
      } finally {
        this.loading = false;
      }
    },

    async confirmAppointment(id) {
      this.loading = true;
      this.error = null;

      try {
        const result = await appointmentService.confirmAppointment(id);

        if (result.success) {
          // Update the appointment in the list
          const index = this.appointments.findIndex(a => a.id === id);
          if (index !== -1) {
            this.appointments[index] = result.data;
          }
          
          // Update current appointment if it's the same
          if (this.currentAppointment && this.currentAppointment.id === id) {
            this.currentAppointment = result.data;
          }
          
          return {
            success: true,
            data: result.data,
            message: result.message
          };
        } else {
          this.error = result.message;
          
          return {
            success: false,
            message: result.message
          };
        }
      } catch (error) {
        this.error = 'An unexpected error occurred';
        
        return {
          success: false,
          message: 'An unexpected error occurred'
        };
      } finally {
        this.loading = false;
      }
    },

    async loadAppointmentsByDate(date) {
      this.filters.date = date;
      this.filters.page = 1;
      return await this.loadAppointments();
    },

    async loadAppointmentsByPatient(patientId) {
      this.filters.patient_id = patientId;
      this.filters.page = 1;
      return await this.loadAppointments();
    },

    setPage(page) {
      this.filters.page = page;
      return this.loadAppointments();
    },

    setFilters(filters) {
      this.filters = { ...this.filters, ...filters, page: 1 };
      return this.loadAppointments();
    },

    clearError() {
      this.error = null;
    },

    clearCurrentAppointment() {
      this.currentAppointment = null;
    },

    clearFilters() {
      this.filters = {
        date: '',
        type: '',
        status: '',
        patient_id: '',
        page: 1
      };
    }
  },

  getters: {
    totalAppointments: (state) => state.pagination ? state.pagination.total : 0,
    
    hasAppointments: (state) => state.appointments && Array.isArray(state.appointments) ? state.appointments.length > 0 : false,
    
    isLastPage: (state) => state.pagination ? state.pagination.current_page >= state.pagination.last_page : true,
    
    isFirstPage: (state) => state.pagination ? state.pagination.current_page <= 1 : true,

    todayAppointments: (state) => {
      if (!state.appointments || !Array.isArray(state.appointments)) {
        return [];
      }
      const today = new Date().toISOString().split('T')[0];
      return state.appointments.filter(appointment => 
        appointment.appointment_date === today
      );
    },

    upcomingAppointments: (state) => {
      if (!state.appointments || !Array.isArray(state.appointments)) {
        return [];
      }
      const today = new Date().toISOString().split('T')[0];
      return state.appointments.filter(appointment => 
        appointment.appointment_date >= today && 
        appointment.status !== 'cancelled' && 
        appointment.status !== 'completed'
      );
    }
  }
});
