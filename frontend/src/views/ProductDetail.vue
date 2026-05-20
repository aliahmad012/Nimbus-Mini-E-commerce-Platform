<template>
  <section class="product-detail" v-if="product">
    <router-link to="/" class="back-link">← Back to shop</router-link>

    <div class="detail-grid">
      <div class="detail-image">
        <img :src="product.image_url" :alt="product.name" />
      </div>

      <div class="detail-body">
        <p class="detail-category">{{ product.category }}</p>
        <h1>{{ product.name }}</h1>
        <p class="detail-price">${{ product.price.toFixed(2) }}</p>
        <p class="detail-desc">{{ product.description }}</p>

        <div class="detail-meta">
          <span class="stock-pill" :class="{ low: product.stock < 10 }">
            <span class="stock-dot" /> {{ product.stock }} in stock
          </span>
        </div>

        <div class="qty-row">
          <label>Quantity</label>
          <div class="qty-control">
            <button @click="qty = Math.max(1, qty - 1)" :disabled="qty <= 1">−</button>
            <span>{{ qty }}</span>
            <button @click="qty = Math.min(product.stock, qty + 1)" :disabled="qty >= product.stock">+</button>
          </div>
        </div>

        <button class="btn-primary btn-large" @click="addAndGoCart">
          Add to cart · ${{ (product.price * qty).toFixed(2) }}
        </button>
        <button class="btn-secondary" @click="addToCart">Just add — keep shopping</button>

        <ul class="benefits">
          <li>✓ Free shipping on orders over $200</li>
          <li>✓ 2-year manufacturer warranty</li>
          <li>✓ 30-day money-back guarantee</li>
        </ul>
      </div>
    </div>
  </section>

  <div v-else-if="loading" class="loading">Loading…</div>
  <div v-else class="empty">Product not found.</div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { apiGet } from '../api';
import { useCartStore } from '../stores/cart';

const route = useRoute();
const router = useRouter();
const cart = useCartStore();
const product = ref(null);
const loading = ref(true);
const qty = ref(1);

async function load() {
  loading.value = true;
  try {
    const data = await apiGet(`/products/${route.params.slug}`);
    product.value = data.data;
  } catch (e) {
    product.value = null;
  } finally {
    loading.value = false;
  }
}

function addToCart() {
  cart.add(product.value, qty.value);
}

function addAndGoCart() {
  addToCart();
  router.push('/cart');
}

onMounted(load);
</script>
