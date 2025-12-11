<template>
  <div class="min-h-screen flex flex-col bg-gradient-to-b from-blue-50 to-white text-gray-900">
    <Header />

    <main class="px-8 md:px-20 py-24">
      <section class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-bold text-blue-900 mb-6">Про Shinpachi</h2>
        <p class="text-gray-700 leading-relaxed text-lg mb-8">
          Shinpachi Shop — це український бренд, натхненний класикою японського дизайну та сучасними технологіями.
          Ми створюємо окуляри, які поєднують точність, стиль і комфорт.
        </p>
        <p class="text-gray-700 leading-relaxed text-lg mb-8">
          Наша мета — дати кожному можливість знайти свою унікальну форму бачення.  
          Ми віримо, що стиль — це не лише про вигляд, а про спосіб сприйняття світу.
        </p>
        <img src="images/about-us.jpg" alt="Про нас" class="w-full md:w-3/4 mx-auto rounded-2xl shadow-lg mt-10" />
      </section>
    </main>

    <Footer />
  </div>
</template>
<script setup>
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
</script>

