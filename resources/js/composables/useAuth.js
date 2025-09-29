// resources/js/composables/useAuth.js
import { ref } from 'vue'
import axios from 'axios'

const user = ref(null)
const token = ref(localStorage.getItem('token'))
const isReady = ref(false)

export function useAuth() {
  async function boot() {
    if (token.value) {
      try {
        axios.defaults.headers.common['Authorization'] = `Bearer ${token.value}`
        const { data } = await axios.get('/api/user')
        user.value = data
      } catch {
        user.value = null
        token.value = null
        localStorage.removeItem('token')
      }
    }
    isReady.value = true
  }

  function login(newToken) {
    token.value = newToken
    localStorage.setItem('token', newToken)
    axios.defaults.headers.common['Authorization'] = `Bearer ${newToken}`
  }

  function logout() {
    token.value = null
    user.value = null
    localStorage.removeItem('token')
    delete axios.defaults.headers.common['Authorization']
  }

  return { user, token, isReady, boot, login, logout }
}
