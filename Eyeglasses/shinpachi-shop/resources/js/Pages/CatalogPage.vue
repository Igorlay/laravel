<template>
  <div class="min-h-screen flex flex-col bg-gradient-to-b from-blue-50 to-white text-gray-900">
    <Header />

    <main>
      <section class="pt-28 px-8 md:px-20">
        <h2 class="text-5xl font-extrabold text-blue-900 mb-6">Каталог</h2>
        <input
          v-model="search"
          placeholder="Пошук моделей..."
          class="w-full p-4 mb-10 border border-blue-200 rounded-2xl shadow-sm focus:ring-4 focus:ring-blue-200 focus:border-blue-500 outline-none transition"
        />
      </section>

      <section class="px-8 md:px-20 pb-20">
        <div v-if="filteredProducts.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
          <div
            v-for="product in filteredProducts"
            :key="product.id"
            @click="goToProduct(product.id)"
            class="bg-white rounded-2xl shadow-lg border border-blue-100 hover:-translate-y-2 hover:shadow-2xl transition transform duration-300 cursor-pointer"
          >
            <img :src="product.image" :alt="product.name" class="w-full h-56 object-cover rounded-t-2xl" />
            <div class="p-6">
              <h4 class="font-semibold text-xl text-blue-900 mb-2">{{ product.name }}</h4>
              <p class="text-gray-700 mb-4">{{ product.price }} ₴</p>
              <button
                @click.stop="addToCart(product.id)"
                class="w-full bg-green-600 text-white py-2.5 rounded-xl font-semibold hover:bg-green-700 transition"
              >
                Додати до кошика
              </button>
              <button @click.stop="goToProduct(product.id)" class="w-full bg-blue-700 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-800 transition">
                Детальніше  
              </button>
            </div>
          </div>
        </div>
        <p v-else class="text-center text-gray-500">Каталог порожній або не завантажено.</p>
      </section>
    </main>

    <Footer />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { usePage, router } from '@inertiajs/vue3'
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'

const { props } = usePage()
const products = ref(props.products || [])
const search = ref('')

const filteredProducts = computed(() =>
  products.value.filter(p => p.name.toLowerCase().includes(search.value.toLowerCase()))
)

function addToCart(id) {
  router.post(`/cart/add/${id}`)
}

function goToProduct(id) {
  router.visit(`/product/${id}`)
}
</script>
