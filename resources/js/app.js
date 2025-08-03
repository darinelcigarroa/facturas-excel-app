import { createApp } from 'vue'
import App from '@/App.vue' // Este componente debe incluir <RouterView />
import router from '@/router'
import 'toastify-js/src/toastify.css'

createApp(App)
  .use(router)
  .mount('#app')
