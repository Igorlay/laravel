<template>
  <footer
    class="mt-auto bg-gray-900 text-gray-300 text-center py-6 text-sm cursor-pointer"
    @click="changeMessage"
  >
    <p>© {{ currentYear }} Shinpachi Shop — {{ message }}</p>
    <small class="block mt-1 text-gray-400">Натисніть, щоб змінити повідомлення</small>
  </footer>
</template>

<script setup>
import { ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'

const currentYear = ref(new Date().getFullYear())
const page = usePage() // не props!

const messages = ref([])
const message = ref("створено з любов'ю для тих, хто бачить інакше.")

// Стежимо за page.props.footerMessages
watch(
  () => page.props.footerMessages,
  (newVal) => {
    if (newVal && newVal.length) {
      messages.value = newVal
      const randomIndex = Math.floor(Math.random() * messages.value.length)
      message.value = messages.value[randomIndex].message
    }
  },
  { immediate: true }
)

// Зміна повідомлення по кліку
const changeMessage = () => {
  if (!messages.value.length) return
  const randomIndex = Math.floor(Math.random() * messages.value.length)
  message.value = messages.value[randomIndex].message
}
</script>


<style scoped>
footer {
  transition: background 0.3s ease, color 0.3s ease;
}
footer:hover {
  color: #fbbf24;
}
</style>
