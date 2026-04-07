import { boot } from 'quasar/wrappers'
import axios from 'axios'
import {useCounterStore}  from 'stores/example-store'
import VueApexCharts from 'vue3-apexcharts'

const api = axios.create({ 
  baseURL: process.env.API,
  timeout: 10000
})

export default boot(({ app, router }) => {
  app.use(VueApexCharts)
  app.config.globalProperties.$axios = axios
  app.config.globalProperties.$store = useCounterStore()

  const token = localStorage.getItem('tokenTor')
  if (token) {
    api.defaults.headers.common['Authorization'] = 'Bearer ' + token
    api.post('me', {}, { timeout: 5000 }).then((response) => {
  useCounterStore().user = response.data
  useCounterStore().permissions = response.data.permissions.map(p => p.name)
  useCounterStore().isLogged = true
  // ← Agregar esto:
  if (router.currentRoute.value.path === '/login') {
    router.push('/')
  }
}).catch((error) => {
  useCounterStore().isLogged = false
  localStorage.removeItem('tokenTor')
  api.defaults.headers.common['Authorization'] = ''
  if (router.currentRoute.value.path !== '/login') {
    router.push('/login')
  }
})
  } else {
    useCounterStore().isLogged = false
    if (router.currentRoute.value.path !== '/login') {
      router.push('/login')
    }
  }

  app.config.globalProperties.$api = api
})

export { api }
