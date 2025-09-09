import apiClient from './api';

export default {
  async getPatients(params = {}) {
    try {
      const response = await apiClient.get('/patients', { params });
      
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
        message: response.message || 'Failed to fetch patients'
      };
    } catch (error) {
      console.error('Get patients error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to fetch patients'
      };
    }
  },

  async getPatient(id) {
    try {
      const response = await apiClient.get(`/patients/${id}`);
      
      if (response.success) {
        return {
          success: true,
          data: response.data
        };
      }
      
      return {
        success: false,
        message: response.message || 'Failed to fetch patient'
      };
    } catch (error) {
      console.error('Get patient error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to fetch patient'
      };
    }
  },

  async createPatient(patientData) {
    try {
      const response = await apiClient.post('/patients', patientData);
      
      if (response.success) {
        return {
          success: true,
          data: response.data,
          message: response.message || 'Patient created successfully'
        };
      }
      
      return {
        success: false,
        message: response.message || 'Failed to create patient'
      };
    } catch (error) {
      console.error('Create patient error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to create patient',
        errors: error.response?.data?.errors || {}
      };
    }
  },

  async updatePatient(id, patientData) {
    try {
      const response = await apiClient.put(`/patients/${id}`, patientData);
      
      if (response.success) {
        return {
          success: true,
          data: response.data,
          message: response.message || 'Patient updated successfully'
        };
      }
      
      return {
        success: false,
        message: response.message || 'Failed to update patient'
      };
    } catch (error) {
      console.error('Update patient error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to update patient',
        errors: error.response?.data?.errors || {}
      };
    }
  },

  async deletePatient(id) {
    try {
      const response = await apiClient.delete(`/patients/${id}`);
      
      if (response.success) {
        return {
          success: true,
          message: response.message || 'Patient deleted successfully'
        };
      }
      
      return {
        success: false,
        message: response.message || 'Failed to delete patient'
      };
    } catch (error) {
      console.error('Delete patient error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Failed to delete patient'
      };
    }
  },

  async searchPatients(query) {
    return this.getPatients({ search: query });
  }
};
