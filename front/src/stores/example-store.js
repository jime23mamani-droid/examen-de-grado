import { defineStore } from 'pinia';

export const useCounterStore = defineStore('counter', {
  state: () => ({
    counter: 0,
    user: {},
    isLogged: !!localStorage.getItem('tokenTor'),
    permissions: [],
  }),

  getters: {
    doubleCount: (state) => state.counter * 2,

    hasPermission: (state) => {
      return (permissionName) => state.permissions.includes(permissionName);
    },
  },

  actions: {
    increment() {
      this.counter++;
    },

    setUser(userData) {
      this.user = userData;
    },

    setPermissions(permissionList) {
      this.permissions = permissionList;
    },

    logout() {
      this.user = {};
      this.permissions = [];
      this.isLogged = false;
      localStorage.removeItem('tokenTor');
    }
  },
});