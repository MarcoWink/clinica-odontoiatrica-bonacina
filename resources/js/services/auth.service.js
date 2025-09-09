import apiClient from './api';

export default {
  async login(credentials) {
    try {
      // Add device_name if not provided
      const loginData = {
        ...credentials,
        device_name: credentials.device_name || 'web-browser'
      };
      
      const response = await apiClient.post('/auth/login', loginData);
      
      // Laravel API returns data directly, not wrapped in success/data structure
      if (response.token && response.user) {
        // Store token in localStorage
        localStorage.setItem('token', response.token);
        localStorage.setItem('user', JSON.stringify(response.user));
        
        return {
          success: true,
          user: response.user,
          token: response.token,
          abilities: response.abilities || []
        };
      }
      
      return {
        success: false,
        message: 'Login failed - no token received'
      };
    } catch (error) {
      console.error('Login error:', error);
      
      return {
        success: false,
        message: error.response?.data?.message || 'Login failed. Please try again.',
        errors: error.response?.data?.errors || {}
      };
    }
  },

  async logout() {
    try {
      await apiClient.post('/auth/logout');
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      // Always clear local storage
      localStorage.removeItem('token');
      localStorage.removeItem('user');
    }
  },

  async getUser() {
    try {
      const response = await apiClient.get('/auth/user');
      
      // Laravel API returns user data directly
      if (response.user) {
        return {
          success: true,
          user: response.user,
          abilities: response.abilities || []
        };
      }
      
      return {
        success: false,
        message: 'Failed to get user data'
      };
    } catch (error) {
      console.error('Get user error:', error);
      
      return {
        success: false,
        message: 'Failed to get user data'
      };
    }
  },

  async refreshToken() {
    try {
      const refreshData = {
        device_name: 'web-browser'
      };
      
      const response = await apiClient.post('/auth/refresh', refreshData);
      
      // Laravel API returns token directly
      if (response.token) {
        localStorage.setItem('token', response.token);
        
        return {
          success: true,
          token: response.token,
          abilities: response.abilities || []
        };
      }
      
      return {
        success: false,
        message: 'Token refresh failed'
      };
    } catch (error) {
      console.error('Token refresh error:', error);
      
      return {
        success: false,
        message: 'Token refresh failed'
      };
    }
  },

  getStoredToken() {
    return localStorage.getItem('token');
  },

  getStoredUser() {
    const user = localStorage.getItem('user');
    return user ? JSON.parse(user) : null;
  },

  isAuthenticated() {
    return !!this.getStoredToken();
  }
};
