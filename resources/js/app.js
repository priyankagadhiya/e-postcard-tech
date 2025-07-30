import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import App from './layouts/App.vue';
import router from './router';

const app = createApp(App);
app.use(router);
app.use(createPinia());
app.mount('#app');
