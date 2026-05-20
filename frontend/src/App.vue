<template>
  <header class="navbar">
    <div class="nav-container">
      <router-link to="/" class="brand">
        <div class="brand-mark"></div>
        <span>Nimbus</span>
      </router-link>
      <nav class="nav-links">
        <router-link to="/">Shop</router-link>
        <a href="#" @click.prevent>About</a>
        <a href="#" @click.prevent>Support</a>
      </nav>
      <router-link to="/cart" class="cart-btn">
        <span class="cart-icon">🛒</span>
        <span>Cart</span>
        <span v-if="cart.count" class="cart-pill">{{ cart.count }}</span>
      </router-link>
    </div>
  </header>

  <main>
    <router-view />
  </main>

  <footer class="footer">
    <p>© {{ new Date().getFullYear() }} Nimbus · Built with Laravel + Vue 3 + Stripe</p>
  </footer>
</template>

<script setup>
import { useCartStore } from './stores/cart';
const cart = useCartStore();
</script>
