<template>
  <Header />
  <div class="min-h-screen bg-gray-50 flex flex-col items-center py-10 px-4">
    <div class="max-w-3xl bg-white shadow-md rounded-2xl p-6">
      <img
        v-if="product.image"
        :src="product.image"
        alt="Product image"
        class="w-full h-64 object-cover rounded-xl mb-6"
      />
      <h1 class="text-3xl font-bold mb-2 text-gray-800">{{ product.name }}</h1>
      <p class="text-gray-500 mb-4">{{ product.description }}</p>
      <p class="text-xl font-semibold text-gray-700 mb-6">{{ product.price }} грн</p>

      <button
        @click.stop="addToCart(product.id)"
        class="w-full bg-green-600 text-white py-2.5 rounded-xl font-semibold hover:bg-green-700 transition"
      >
        Додати до кошика
      </button>
    </div>
  </div>
  <Footer />
</template>

<script setup>
  import { usePage } from '@inertiajs/vue3'
  import Header from '../Components/Header.vue'
  import Footer from '../Components/Footer.vue'

  const { product } = usePage().props


  function addToCart(id) {
    router.post(`/cart/add/${id}`)
  }
</script>

<style scoped>
  img {
    transition: transform 0.3s ease;
  }
  img:hover {
    transform: scale(1.02);
  }
</style>