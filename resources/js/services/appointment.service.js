import apiClient from './api';

export default {
  async getAppointments(params = {}) {
    try {
      const response = await apiClient.get('/appointments', { params });
      
      if (response.success) {
        return {
          success: true,
          data: response.data.data,
          pagination: {
            current_page: response.data.current_page,
            last_page: response.data.last_page,
            per_page: response.data.per_page,
            total: response.data.total,
            from: response.data.from,
            to: response.data.to
          }
        };
      }
      
      return {
        success: false,
        message: response.message || 'Failed to fetch appointments'
      };
    } catch (error) {
      console.error('Get appointments error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to fetch appointments'
      };
    }
  },

  async getAppointment(id) {
    try {
      const response = await apiClient.get(`/appointments/${id}`);
      
      if (response.success) {
        return {
          success: true,
          data: response.data
        };
      }
      
      return {
        success: false,
        message: response.message || 'Failed to fetch appointment'
      };
    } catch (error) {
      console.error('Get appointment error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to fetch appointment'
      };
    }
  },

  async createAppointment(appointmentData) {
    try {
      const response = await apiClient.post('/appointments', appointmentData);
      
      if (response.success) {
        return {
          success: true,
          data: response.data,
          message: response.message || 'Appointment created successfully'
        };
      }
      
      return {
        success: false,
        message: response.message || 'Failed to create appointment'
      };
    } catch (error) {
      console.error('Create appointment error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to create appointment',
        errors: error.response?.data?.errors || {}
      };
    }
  },

  async updateAppointment(id, appointmentData) {
    try {
      const response = await apiClient.put(`/appointments/${id}`, appointmentData);
      
      if (response.success) {
        return {
          success: true,
          data: response.data,
          message: response.message || 'Appointment updated successfully'
        };
      }
      
      return {
        success: false,
        message: response.message || 'Failed to update appointment'
      };
    } catch (error) {
      console.error('Update appointment error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to update appointment',
        errors: error.response?.data?.errors || {}
      };
    }
  },

  async deleteAppointment(id) {
    try {
      const response = await apiClient.delete(`/appointments/${id}`);
      
      if (response.success) {
        return {
          success: true,
          message: response.message || 'Appointment deleted successfully'
        };
      }
      
      return {
        success: false,
        message: response.message || 'Failed to delete appointment'
      };
    } catch (error) {
      console.error('Delete appointment error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to delete appointment'
      };
    }
  },

  async confirmAppointment(id) {
    try {
      const response = await apiClient.post(`/appointments/${id}/confirm`);
      
      if (response.success) {
        return {
          success: true,
          data: response.data,
          message: response.message || 'Appointment confirmed successfully'
        };
      }
      
      return {
        success: false,
        message: response.message || 'Failed to confirm appointment'
      };
    } catch (error) {
      console.error('Confirm appointment error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to confirm appointment'
      };
    }
  },

  async getAppointmentsByDate(date) {
    return this.getAppointments({ date });
  },

  async getAppointmentsByPatient(patientId) {
    return this.getAppointments({ patient_id: patientId });
  }
};
