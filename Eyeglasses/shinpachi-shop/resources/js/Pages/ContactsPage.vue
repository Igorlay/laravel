<template>
  <div class="min-h-screen flex flex-col bg-gradient-to-b from-white to-blue-50 text-gray-900">
    <Header />

    <main class="px-8 md:px-20 py-24">
      <section class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-bold text-blue-900 mb-6">Зв'яжіться з нами</h2>
        <p class="text-gray-700 mb-10 text-lg">
          Ми завжди відкриті до спілкування — запитання, відгуки чи пропозиції можна надіслати нам будь-яким зручним способом.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-left">
          <div class="bg-white p-6 rounded-2xl shadow-md border border-blue-100">
            <h3 class="text-xl font-semibold text-blue-800 mb-2">Адреса</h3>
            <p class="text-gray-700">м. Олександрія, вул. Східна, 53</p>
          </div>

          <div class="bg-white p-6 rounded-2xl shadow-md border border-blue-100">
            <h3 class="text-xl font-semibold text-blue-800 mb-2">Телефон</h3>
            <p class="text-gray-700">+380 (68) 067-24-05</p>
          </div>

          <div class="bg-white p-6 rounded-2xl shadow-md border border-blue-100">
            <h3 class="text-xl font-semibold text-blue-800 mb-2">Email</h3>
            <p class="text-gray-700">support@shinpachi.shop</p>
          </div>
        </div>

        <form class="mt-16 bg-white p-8 rounded-2xl shadow-lg border border-blue-100 max-w-2xl mx-auto">
          <h3 class="text-2xl font-semibold text-blue-900 mb-6">Напишіть нам</h3>
          <input type="text" placeholder="Ваше ім’я" class="w-full mb-4 p-4 border border-blue-200 rounded-xl focus:ring-4 focus:ring-blue-200 outline-none" />
          <input type="email" placeholder="Email" class="w-full mb-4 p-4 border border-blue-200 rounded-xl focus:ring-4 focus:ring-blue-200 outline-none" />
          <textarea placeholder="Ваше повідомлення..." class="w-full mb-4 p-4 border border-blue-200 rounded-xl focus:ring-4 focus:ring-blue-200 outline-none h-32"></textarea>
          <button class="w-full bg-blue-700 text-white py-3 rounded-xl font-semibold hover:bg-blue-800 transition">
            Надіслати
          </button>
        </form>
      </section>
    </main>

    <Footer />
  </div>
</template>

<script setup>
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
</script>

