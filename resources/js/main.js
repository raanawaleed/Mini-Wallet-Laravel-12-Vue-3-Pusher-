import { createApp } from 'vue'
import App from './App.vue'
import axios from 'axios'
import Echo from 'laravel-echo'
import Pusher from 'pusher-js'
import { useAuth } from './composables/useAuth'

// --- Axios defaults ---
axios.defaults.baseURL = import.meta.env.VITE_API_BASE_URL || ''
axios.defaults.headers.common['Accept'] = 'application/json'

// --- Auth boot ---
const auth = useAuth()

auth.boot().finally(() => {
  // Create app only after auth is ready
  const app = createApp(App)

  // Provide axios globally
  app.config.globalProperties.$axios = axios

  // Provide auth globally
  app.provide('auth', auth)

  // --- Laravel Echo setup (optional if keys provided) ---
  if (import.meta.env.VITE_PUSHER_APP_KEY) {
    window.Pusher = Pusher

    const echo = new Echo({
      broadcaster: 'pusher',
      key: import.meta.env.VITE_PUSHER_APP_KEY,
      cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
      forceTLS: import.meta.env.VITE_PUSHER_FORCE_TLS === 'true',
      authEndpoint: '/broadcasting/auth',
      auth: {
        headers: {
          Authorization: auth.token() ? `Bearer ${auth.token()}` : '',
        },
      },
    })

    app.config.globalProperties.$echo = echo
    app.provide('echo', echo)
  }

  // Finally mount
  app.mount('#app')
})
