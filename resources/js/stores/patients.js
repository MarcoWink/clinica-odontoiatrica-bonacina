import { defineStore } from 'pinia';
import patientService from '@/services/patient.service';

export const usePatientsStore = defineStore('patients', {
  state: () => ({
    patients: [],
    currentPatient: null,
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
      search: '',
      page: 1
    },
    error: null
  }),

  actions: {
    async loadPatients(params = {}) {
      this.loading = true;
      this.error = null;

      try {
        const result = await patientService.getPatients({
          ...this.filters,
          ...params
        });

        if (result.success) {
          this.patients = result.data;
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

    async loadPatient(id) {
      this.loading = true;
      this.error = null;

      try {
        const result = await patientService.getPatient(id);

        if (result.success) {
          this.currentPatient = result.data;
          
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

    async createPatient(patientData) {
      this.loading = true;
      this.error = null;

      try {
        const result = await patientService.createPatient(patientData);

        if (result.success) {
          // Refresh the list to include the new patient
          await this.loadPatients();
          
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

    async updatePatient(id, patientData) {
      this.loading = true;
      this.error = null;

      try {
        const result = await patientService.updatePatient(id, patientData);

        if (result.success) {
          // Update the patient in the list
          const index = this.patients.findIndex(p => p.id === id);
          if (index !== -1) {
            this.patients[index] = result.data;
          }
          
          // Update current patient if it's the same
          if (this.currentPatient && this.currentPatient.id === id) {
            this.currentPatient = result.data;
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

    async deletePatient(id) {
      this.loading = true;
      this.error = null;

      try {
        const result = await patientService.deletePatient(id);

        if (result.success) {
          // Remove the patient from the list
          this.patients = this.patients.filter(p => p.id !== id);
          
          // Clear current patient if it was deleted
          if (this.currentPatient && this.currentPatient.id === id) {
            this.currentPatient = null;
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

    async searchPatients(query) {
      this.filters.search = query;
      this.filters.page = 1;
      return await this.loadPatients();
    },

    setPage(page) {
      this.filters.page = page;
      return this.loadPatients();
    },

    clearError() {
      this.error = null;
    },

    clearCurrentPatient() {
      this.currentPatient = null;
    }
  },

  getters: {
    totalPatients: (state) => state.pagination ? state.pagination.total : 0,
    
    hasPatients: (state) => state.patients && Array.isArray(state.patients) ? state.patients.length > 0 : false,
    
    isLastPage: (state) => state.pagination ? state.pagination.current_page >= state.pagination.last_page : true,
    
    isFirstPage: (state) => state.pagination ? state.pagination.current_page <= 1 : true
  }
});
