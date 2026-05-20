import { createApp } from 'vue';
import { createPinia } from 'pinia';
import { createRouter, createWebHistory } from 'vue-router';
import App from './App.vue';
import Home from './views/Home.vue';
import ProductDetail from './views/ProductDetail.vue';
import Cart from './views/Cart.vue';
import OrderStatus from './views/OrderStatus.vue';
import { useCartStore } from './stores/cart';
import './style.css';

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', component: Home },
    { path: '/product/:slug', component: ProductDetail },
    { path: '/cart', component: Cart },
    { path: '/order/:reference', component: OrderStatus },
  ],
  scrollBehavior() { return { top: 0 }; },
});

const app = createApp(App);
const pinia = createPinia();
app.use(pinia);

const cart = useCartStore();
cart.hydrate();

app.use(router);
app.mount('#app');
