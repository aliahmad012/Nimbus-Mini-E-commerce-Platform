import { defineStore } from 'pinia';

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: [], // { id, slug, name, price, image_url, qty }
  }),
  getters: {
    count: (s) => s.items.reduce((sum, i) => sum + i.qty, 0),
    subtotal: (s) => s.items.reduce((sum, i) => sum + i.price * i.qty, 0),
  },
  actions: {
    hydrate() {
      const raw = localStorage.getItem('nimbus_cart');
      if (!raw) return;
      try {
        this.items = JSON.parse(raw);
      } catch {
        localStorage.removeItem('nimbus_cart');
      }
    },
    persist() {
      localStorage.setItem('nimbus_cart', JSON.stringify(this.items));
    },
    add(product, qty = 1) {
      const existing = this.items.find((i) => i.id === product.id);
      if (existing) {
        existing.qty = Math.min(99, existing.qty + qty);
      } else {
        this.items.push({
          id: product.id,
          slug: product.slug,
          name: product.name,
          price: product.price,
          image_url: product.image_url,
          qty,
        });
      }
      this.persist();
    },
    setQty(id, qty) {
      const item = this.items.find((i) => i.id === id);
      if (!item) return;
      item.qty = Math.max(1, Math.min(99, qty));
      this.persist();
    },
    remove(id) {
      this.items = this.items.filter((i) => i.id !== id);
      this.persist();
    },
    clear() {
      this.items = [];
      this.persist();
    },
  },
});
