<template>
  <div class="min-h-screen flex flex-col bg-gradient-to-b from-blue-50 to-white text-gray-900">
    <Header />

    <main>
      <!-- Hero секція -->
      <section
        class="pt-28 md:pt-32 px-8 md:px-20 flex flex-col md:flex-row items-center justify-between relative overflow-hidden"
      >
        <div class="max-w-lg mb-12 md:mb-0 z-10">
          <h2 class="text-5xl md:text-6xl font-extrabold mb-6 text-blue-900 leading-tight">
            Знайди свій стиль з
            <a href="/" class="text-gray-600 hover:text-blue-700 transition-colors">
              <span class="text-blue-700">Shinpachi</span>
            </a>
          </h2>
          <p class="text-gray-700 mb-8 text-lg leading-relaxed">
            Високоякісні окуляри, створені з точністю та характером.
            Стиль, який підкреслює індивідуальність.
          </p>
          <div class="relative w-full">
            <input
              v-model="search"
              placeholder="Пошук моделей..."
              class="w-full p-4 pr-12 border border-blue-200 rounded-2xl shadow-sm focus:ring-4 focus:ring-blue-200 focus:border-blue-500 outline-none transition"
            />
          </div>
        </div>

        <div class="relative">
          <img
            src="/images/hero-glasses.jpg"
            alt="Glasses"
            class="w-96 md:w-[28rem] drop-shadow-2xl rounded-2xl animate-float"
          />
          <div
            class="absolute -z-10 bg-blue-200/40 w-96 h-96 rounded-full blur-3xl top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"
          ></div>
        </div>
      </section>

      <!-- Популярні моделі -->
      <section class="px-8 md:px-20 py-20 bg-gradient-to-b from-white to-blue-50 relative">
        <h3 class="text-3xl font-semibold mb-10 text-center text-blue-900">
          Популярні моделі
        </h3>

        <div v-if="filteredProducts.length" class="relative group">
          <!-- Кнопка вліво -->
          <button
            @click="scrollLeft"
            class="absolute left-0 top-1/2 transform -translate-y-1/2 bg-white shadow-md border border-blue-100 text-blue-700 p-3 rounded-full opacity-0 group-hover:opacity-100 transition z-10"
          >
            <
          </button>

          <!-- Контейнер зі скролом -->
          <div
            ref="scrollContainer"
            class="flex space-x-6 overflow-x-auto scroll-smooth pb-4 scrollbar-thin scrollbar-thumb-blue-400 scrollbar-track-blue-100"
          >
            <div
              v-for="product in filteredProducts"
              :key="product.id"
              @click="goToProduct(product.id)"
              class="flex-shrink-0 w-72 bg-white rounded-2xl shadow-lg border border-blue-100 hover:-translate-y-2 hover:shadow-2xl transition transform duration-300 cursor-pointer"
            >
              <img
                :src="product.image"
                :alt="product.name"
                class="w-full h-56 object-cover rounded-t-2xl"
              />
              <div class="p-6">
                <h4 class="font-semibold text-xl text-blue-900 mb-2">{{ product.name }}</h4>
                <p class="text-gray-700 mb-4">{{ product.price }} ₴</p>
                <button
                  @click.stop="addToCart(product.id)"
                  class="w-full bg-green-600 text-white py-2.5 rounded-xl font-semibold hover:bg-green-700 transition"
                >
                  Додати до кошика
                </button>
                <button
                  @click.stop="goToProduct(product.id)"
                  class="w-full bg-blue-700 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-800 transition"
                >
                  Детальніше
                </button>
              </div>
            </div>
          </div>

          <!-- Кнопка вправо -->
          <button
            @click="scrollRight"
            class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-white shadow-md border border-blue-100 text-blue-700 p-3 rounded-full opacity-0 group-hover:opacity-100 transition z-10"
          >
            >
          </button>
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
const scrollContainer = ref(null)

const filteredProducts = computed(() =>
  products.value.filter((p) =>
    p.name.toLowerCase().includes(search.value.toLowerCase())
  )
)

function goToProduct(id) {
  router.visit(`/product/${id}`)
}


function addToCart(id) {
  router.post(`/cart/add/${id}`, {}, { preserveState: true })
}

// Прокрутка вліво/вправо
function scrollLeft() {
  if (scrollContainer.value) {
    scrollContainer.value.scrollBy({ left: -300, behavior: 'smooth' })
  }
}

function scrollRight() {
  if (scrollContainer.value) {
    scrollContainer.value.scrollBy({ left: 300, behavior: 'smooth' })
  }
}
</script>

<style scoped>
main {
  padding-top: 80px;
}

@keyframes float {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}
.animate-float {
  animation: float 4s ease-in-out infinite;
}

/* Красивий скролбар */
.scrollbar-thin {
  scrollbar-width: thin;
}
.scrollbar-thumb-blue-400::-webkit-scrollbar-thumb {
  background-color: #60a5fa;
  border-radius: 8px;
}
.scrollbar-track-blue-100::-webkit-scrollbar-track {
  background-color: #e0f2fe;
}
</style>
