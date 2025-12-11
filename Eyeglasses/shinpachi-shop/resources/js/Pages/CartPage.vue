<template>
  <div class="min-h-screen flex flex-col bg-gray-50">
    <Header />

    <main class="flex-1 max-w-7xl mx-auto p-8">
      <h1 class="text-3xl font-bold mb-6">Ваш кошик</h1>

      <!-- Сторінка кошика -->
      <div v-if="!orderPlaced">
        <div v-if="cartArray.length">
          <table class="w-full border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
              <tr>
                <th class="p-4 text-left">Продукт</th>
                <th class="p-4">Ціна</th>
                <th class="p-4">Кількість</th>
                <th class="p-4">Сума</th>
                <th class="p-4"></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in cartArray" :key="item.id" class="border-b">
                <td class="p-4 flex items-center space-x-4">
                  <img :src="item.image" alt="" class="w-16 h-16 object-cover rounded" />
                  <span>{{ item.name }}</span>
                </td>
                <td class="p-4 text-center">{{ item.price }} ₴</td>
                <td class="p-4 text-center">
                  <input
                    type="number"
                    min="1"
                    v-model.number="item.quantity"
                    @change="updateQuantity(item.id, item.quantity)"
                    class="w-16 text-center border rounded"
                  />
                </td>
                <td class="p-4 text-center">{{ item.price * item.quantity }} ₴</td>
                <td class="p-4 text-center">
                  <button @click="removeFromCart(item.id)" class="text-red-600 hover:underline">
                    Видалити
                  </button>
                </td>
              </tr>
            </tbody>
          </table>

          <div class="flex justify-between mt-6 items-center flex-wrap gap-4">
            <div class="flex gap-2 flex-wrap">
              <button
                @click="clearCart"
                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition"
              >
                Очистити кошик
              </button>

              <button
                @click="placeOrder"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition"
              >
                Замовити
              </button>
            </div>

            <span class="text-xl font-semibold">Загальна сума: {{ totalPrice }} ₴</span>
          </div>
        </div>

        <p v-else class="text-gray-500 text-center mt-10">Кошик порожній</p>
      </div>

      <!-- Повідомлення після оформлення замовлення -->
      <div v-else class="text-center mt-20">
        <h2 class="text-4xl font-bold text-green-700 mb-4">Дякуємо за покупку!</h2>
        <p class="text-gray-700">Ваше замовлення успішно оформлено.</p>
      </div>
    </main>

    <Footer />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
import { usePage, router } from '@inertiajs/vue3'

const { props } = usePage()
const cart = ref(props.cart || {})

// Перетворюємо об'єкт кошика у масив
const cartArray = computed(() => Object.values(cart.value))

// Загальна сума
const totalPrice = computed(() =>
  cartArray.value.reduce((sum, item) => sum + item.price * item.quantity, 0)
)

const orderPlaced = ref(false)

// Видалити товар
function removeFromCart(id) {
  router.post(`/cart/remove/${id}`, {}, { preserveState: true, replace: true })
    .then(() => router.reload({ only: ['cart'] }))
}

// Очистити кошик
function clearCart() {
  router.post('/cart/clear', {}, { preserveState: true, replace: true })
    .then(() => router.reload({ only: ['cart'] }))
}

// Зміна кількості
function updateQuantity(id, newQty) {
  router.post(`/cart/update/${id}`, { quantity: newQty }, { preserveState: true, replace: true })
    .then(() => router.reload({ only: ['cart'] }))
}

// Оформлення замовлення
function placeOrder() {
  router.post('/cart/clear', {}, { preserveState: true, replace: true })
    .then(() => {
      orderPlaced.value = true
      router.reload({ only: ['cart'] })
    })
  router.post('/')
}
</script>

<style scoped>
main {
  padding-top: 80px; /* висота Header */
}
</style>
