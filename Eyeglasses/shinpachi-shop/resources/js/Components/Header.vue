<template>
  <header class="bg-white/90 backdrop-blur shadow-sm sticky top-0 z-10 border-b border-blue-100">
    <div class="max-w-7xl mx-auto flex justify-between items-center p-4">
      <!-- Логотип -->
      <Link href="/" class="text-2xl font-bold text-blue-900 tracking-tight">
        Shinpachi Shop
      </Link>

      <!-- Навігація -->
      <nav class="hidden md:flex items-center space-x-6 text-lg font-medium">
        <Link
          v-for="link in navLinks"
          :key="link.url"
          :href="link.url"
          class="transition-colors"
          :class="currentPath === link.url ? 'text-blue-700 font-semibold' : 'text-gray-600 hover:text-blue-700'"
        >
          {{ link.label }}
        </Link>

        <!-- Кнопки справа -->
        <template v-if="!authUser">
          <Link href="/login" class="ml-4 text-gray-600 hover:text-blue-700 transition">
            Увійти
          </Link>
          <Link href="/register" class="ml-2 text-gray-600 hover:text-blue-700 transition">
            Зареєструватись
          </Link>
        </template>

        <template v-else>
          <!-- Кошик -->
          <Link href="/cart" class="relative text-gray-600 hover:text-blue-700 transition ml-4">
            🛒
            <span
              v-if="cartCount > 0"
              class="absolute -top-2 -right-3 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"
            >
              {{ cartCount }}
            </span>
          </Link>

          <!-- Профіль -->
          <Link href="/profile" class="ml-4 text-gray-600 hover:text-blue-700 transition">
            {{ authUser.name }}
          </Link>
        </template>
      </nav>

      <!-- Мобільна кнопка меню -->
      <button
        @click="toggleMenu"
        class="md:hidden text-blue-900 hover:text-blue-700 transition ml-2"
      >
        <svg v-if="!menuOpen" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- Мобільне меню -->
    <div v-if="menuOpen" class="md:hidden flex flex-col items-center bg-white border-t border-blue-100 shadow-md py-4 space-y-3">
      <Link
        v-for="link in navLinks"
        :key="link.url"
        :href="link.url"
        class="text-lg text-gray-700 hover:text-blue-700 font-medium transition"
        @click="toggleMenu"
      >
        {{ link.label }}
      </Link>

      <template v-if="!authUser">
        <Link href="/login" class="text-lg text-gray-700 hover:text-blue-700 font-medium transition">
          Увійти
        </Link>
        <Link href="/register" class="text-lg text-gray-700 hover:text-blue-700 font-medium transition">
          Зареєструватись
        </Link>
      </template>

      <template v-else>
        <Link href="/cart" class="text-lg text-gray-700 hover:text-blue-700 font-medium transition">
          Кошик ({{ cartCount }})
        </Link>
        <Link href="/profile" class="text-lg text-gray-700 hover:text-blue-700 font-medium transition">
          {{ authUser.name }}
        </Link>
      </template>
    </div>
  </header>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const menuOpen = ref(false)
const currentPath = ref('/')
const { props } = usePage()

// Авторизований користувач
const authUser = props.auth?.user || null

// Кількість товарів у кошику
const cartCount = props.cart ? Object.values(props.cart).reduce((sum, item) => sum + item.quantity, 0) : 0

const navLinks = [
  { url: '/', label: 'Головна' },
  { url: '/catalog', label: 'Каталог' },
  { url: '/about', label: 'Про нас' },
  { url: '/contacts', label: 'Контакти' },
]

const toggleMenu = () => menuOpen.value = !menuOpen.value

onMounted(() => {
  currentPath.value = window.location.pathname
})
</script>
