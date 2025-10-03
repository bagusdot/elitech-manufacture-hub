<template>
  <div>
    <h3>Order Produksi</h3>
    <form @submit.prevent="submitOrder">
      <input v-model="quantity" type="number" placeholder="Jumlah Produksi" required />
      <button type="submit">Kirim Order</button>
    </form>
  </div>
</template>

<script>
export default {
  data() {
    return {
      quantity: 0
    }
  },
  methods: {
    submitOrder() {
      axios.post('/api/production-order', { quantity: this.quantity })
        .then(response => {
          console.log('Order berhasil dikirim:', response.data);
        })
        .catch(error => {
          console.error('Terjadi kesalahan:', error);
        });
    }
  }
}
</script>
