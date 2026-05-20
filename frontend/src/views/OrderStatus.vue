<template>
  <section class="order-page">
    <div v-if="loading" class="loading">Loading order…</div>

    <div v-else-if="order" class="order-card">
      <div v-if="order.status === 'paid'" class="status-badge ok">
        <span class="check">✓</span> Payment successful
      </div>
      <div v-else class="status-badge pending">
        <span>⏳</span> Payment {{ order.status }}
      </div>

      <h1>Order {{ order.reference }}</h1>
      <p class="muted">A receipt has been sent to <strong>{{ order.customer_email }}</strong>.</p>

      <div class="order-items">
        <div v-for="(item, i) in order.items" :key="i" class="order-line">
          <span class="line-name">{{ item.name }} × {{ item.quantity }}</span>
          <span class="line-amount">${{ item.line_total.toFixed(2) }}</span>
        </div>
      </div>

      <hr />
      <div class="order-totals">
        <div class="sum-row">
          <span>Subtotal</span>
          <strong>${{ order.subtotal.toFixed(2) }}</strong>
        </div>
        <div class="sum-row total">
          <span>Total paid</span>
          <strong>${{ order.total.toFixed(2) }} {{ order.currency.toUpperCase() }}</strong>
        </div>
      </div>

      <router-link to="/" class="btn-primary">Continue shopping</router-link>
    </div>

    <div v-else class="empty">
      <h2>Order not found</h2>
      <router-link to="/" class="btn-primary">Back to shop</router-link>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { apiGet } from '../api';
import { useCartStore } from '../stores/cart';

const route = useRoute();
const cart = useCartStore();
const order = ref(null);
const loading = ref(true);

async function load(retries = 5) {
  try {
    const data = await apiGet(`/checkout/orders/${route.params.reference}`);
    order.value = data.data;

    // If we just came from Stripe with status=success but webhook hasn't fired yet, poll briefly.
    if (route.query.status === 'success' && order.value.status === 'pending' && retries > 0) {
      setTimeout(() => load(retries - 1), 1500);
      return;
    }

    if (order.value.status === 'paid') cart.clear();
  } catch {
    order.value = null;
  } finally {
    loading.value = false;
  }
}

onMounted(load);
</script>
