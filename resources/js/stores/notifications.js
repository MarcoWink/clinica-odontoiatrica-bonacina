import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useNotificationsStore = defineStore('notifications', () => {
  // State
  const notifications = ref([]);
  const showPanel = ref(false);

  // Getters
  const unreadCount = computed(() => 
    notifications.value.filter(n => !n.read).length
  );

  const sortedNotifications = computed(() => 
    notifications.value.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
  );

  // Actions
  const addNotification = (notification) => {
    const newNotification = {
      id: Date.now() + Math.random(),
      type: notification.type || 'info', // info, success, warning, error
      title: notification.title,
      message: notification.message,
      read: false,
      created_at: new Date().toISOString(),
      action: notification.action || null,
      icon: notification.icon || getDefaultIcon(notification.type),
      ...notification
    };
    
    notifications.value.unshift(newNotification);
    
    // Auto-remove after 30 seconds for non-important notifications
    if (notification.type === 'info' || notification.type === 'success') {
      setTimeout(() => {
        removeNotification(newNotification.id);
      }, 30000);
    }
  };

  const markAsRead = (notificationId) => {
    const notification = notifications.value.find(n => n.id === notificationId);
    if (notification) {
      notification.read = true;
    }
  };

  const markAllAsRead = () => {
    notifications.value.forEach(n => n.read = true);
  };

  const removeNotification = (notificationId) => {
    const index = notifications.value.findIndex(n => n.id === notificationId);
    if (index > -1) {
      notifications.value.splice(index, 1);
    }
  };

  const clearAll = () => {
    notifications.value = [];
  };

  const togglePanel = () => {
    showPanel.value = !showPanel.value;
  };

  const hidePanel = () => {
    showPanel.value = false;
  };

  const getDefaultIcon = (type) => {
    const icons = {
      info: 'fas fa-info-circle',
      success: 'fas fa-check-circle',
      warning: 'fas fa-exclamation-triangle',
      error: 'fas fa-times-circle'
    };
    return icons[type] || 'fas fa-bell';
  };

  // Initialize with some sample notifications
  const initializeSampleNotifications = () => {
    addNotification({
      type: 'warning',
      title: 'Appuntamento in arrivo',
      message: 'Mario Rossi ha un appuntamento tra 30 minuti',
      action: {
        label: 'Visualizza',
        route: '/appointments'
      }
    });

    addNotification({
      type: 'info',
      title: 'Nuovo paziente registrato',
      message: 'Lucia Bianchi è stata aggiunta al sistema',
      action: {
        label: 'Vedi dettagli',
        route: '/patients'
      }
    });

    addNotification({
      type: 'success',
      title: 'Backup completato',
      message: 'Il backup automatico è stato completato con successo'
    });
  };

  return {
    // State
    notifications,
    showPanel,
    
    // Getters
    unreadCount,
    sortedNotifications,
    
    // Actions
    addNotification,
    markAsRead,
    markAllAsRead,
    removeNotification,
    clearAll,
    togglePanel,
    hidePanel,
    initializeSampleNotifications
  };
});
