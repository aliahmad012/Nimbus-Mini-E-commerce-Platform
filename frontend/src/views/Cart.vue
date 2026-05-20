<template>
  <section class="cart-page">
    <h1>Your Cart</h1>

    <div v-if="!cart.items.length" class="empty-cart">
      <div class="empty-icon">🛒</div>
      <h3>Your cart is empty</h3>
      <p>Looks like you haven't added anything yet.</p>
      <router-link to="/" class="btn-primary">Continue shopping</router-link>
    </div>

    <div v-else class="cart-grid">
      <div class="cart-items">
        <div v-for="item in cart.items" :key="item.id" class="cart-item">
          <img :src="item.image_url" :alt="item.name" class="cart-thumb" />
          <div class="cart-info">
            <router-link :to="`/product/${item.slug}`" class="cart-title">{{ item.name }}</router-link>
            <p class="cart-unit">${{ item.price.toFixed(2) }} each</p>
          </div>
          <div class="qty-control small">
            <button @click="cart.setQty(item.id, item.qty - 1)" :disabled="item.qty <= 1">−</button>
            <span>{{ item.qty }}</span>
            <button @click="cart.setQty(item.id, item.qty + 1)">+</button>
          </div>
          <div class="cart-line-total">${{ (item.price * item.qty).toFixed(2) }}</div>
          <button class="remove-btn" @click="cart.remove(item.id)" aria-label="Remove">×</button>
        </div>
      </div>

      <aside class="cart-summary">
        <h3>Summary</h3>
        <div class="sum-row">
          <span>Subtotal ({{ cart.count }} items)</span>
          <strong>${{ cart.subtotal.toFixed(2) }}</strong>
        </div>
        <div class="sum-row">
          <span>Shipping</span>
          <strong>{{ cart.subtotal >= 200 ? 'Free' : '$15.00' }}</strong>
        </div>
        <hr />
        <div class="sum-row total">
          <span>Total</span>
          <strong>${{ (cart.subtotal + (cart.subtotal >= 200 ? 0 : 15)).toFixed(2) }}</strong>
        </div>

        <form @submit.prevent="checkout" class="checkout-form">
          <label>
            <span>Full name</span>
            <input v-model="customer.name" type="text" required />
          </label>
          <label>
            <span>Email</span>
            <input v-model="customer.email" type="email" required />
          </label>
          <p v-if="error" class="error">{{ error }}</p>
          <button class="btn-primary btn-large" :disabled="loading">
            {{ loading ? 'Redirecting to Stripe…' : 'Checkout with Stripe →' }}
          </button>
          <p class="trust-text">🔒 Secure payments by Stripe. Test card: <code>4242 4242 4242 4242</code></p>
        </form>
      </aside>
    </div>
  </section>
</template>

<script setup>
import { ref } from 'vue';
import { useCartStore } from '../stores/cart';
import { apiPost } from '../api';

const cart = useCartStore();
const loading = ref(false);
const error = ref('');
const customer = ref({ name: '', email: '' });

async function checkout() {
  error.value = '';
  loading.value = true;
  try {
    const payload = {
      items: cart.items.map((i) => ({ id: i.id, qty: i.qty })),
      customer_email: customer.value.email,
      customer_name: customer.value.name,
    };
    const data = await apiPost('/checkout/session', payload);
    window.location.href = data.checkout_url;
  } catch (e) {
    error.value = e.message;
    loading.value = false;
  }
}
</script>
