<template>
  <section class="hero">
    <div class="hero-container">
      <p class="hero-eyebrow">New · Spring 2026 Drop</p>
      <h1>Tech that <span class="grad">just feels right</span></h1>
      <p class="hero-sub">
        Curated gear for makers, designers, and developers. Free shipping over $200.
      </p>
      <a href="#products" class="btn-primary">Shop the collection →</a>
    </div>
  </section>

  <section id="products" class="products-section">
    <div class="section-header">
      <div>
        <h2>Featured Products</h2>
        <p class="muted">Hand-picked. Built to last. Backed by a 2-year warranty.</p>
      </div>
      <div class="filters">
        <input
          v-model="searchTerm"
          @input="search"
          type="text"
          placeholder="Search products…"
          class="search-input"
        />
        <select v-model="selectedCategory" @change="load" class="category-select">
          <option value="">All categories</option>
          <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
        </select>
      </div>
    </div>

    <div v-if="loading" class="loading">Loading products…</div>
    <div v-else-if="!products.length" class="empty">No products match your search.</div>

    <div class="product-grid">
      <article v-for="p in products" :key="p.id" class="product-card">
        <router-link :to="`/product/${p.slug}`" class="card-image">
          <img :src="p.image_url" :alt="p.name" loading="lazy" />
          <span class="category-tag">{{ p.category }}</span>
        </router-link>
        <div class="card-body">
          <router-link :to="`/product/${p.slug}`" class="card-title">{{ p.name }}</router-link>
          <p class="card-desc">{{ truncate(p.description, 90) }}</p>
          <div class="card-foot">
            <span class="price">${{ formatPrice(p.price) }}</span>
            <button class="btn-add" @click="addToCart(p)">Add to cart</button>
          </div>
        </div>
      </article>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { apiGet } from '../api';
import { useCartStore } from '../stores/cart';

const products = ref([]);
const categories = ref([]);
const loading = ref(true);
const searchTerm = ref('');
const selectedCategory = ref('');
const cart = useCartStore();

let searchTimer;

async function load() {
  loading.value = true;
  try {
    const params = new URLSearchParams();
    if (selectedCategory.value) params.set('category', selectedCategory.value);
    if (searchTerm.value.trim()) params.set('q', searchTerm.value.trim());
    const qs = params.toString() ? `?${params.toString()}` : '';
    const data = await apiGet(`/products${qs}`);
    products.value = data.data;
    categories.value = data.categories;
  } catch (e) {
    console.error(e);
  } finally {
    loading.value = false;
  }
}

function search() {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(load, 200);
}

function addToCart(p) {
  cart.add(p, 1);
}

function formatPrice(n) {
  return n.toFixed(2);
}

function truncate(s, n) {
  return s.length > n ? s.slice(0, n).trim() + '…' : s;
}

onMounted(load);
</script>
