<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
  <Head title="Профіль" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-2xl font-extrabold text-blue-900 leading-tight">
        Мій профіль
      </h2>
    </template>

    <div class="py-12 bg-gradient-to-b from-blue-50 to-white min-h-screen">
      <div class="mx-auto max-w-4xl space-y-6 sm:px-6 lg:px-8">

        <!-- Інформація профілю -->
        <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8 border border-blue-100 transition hover:shadow-2xl">
          <h3 class="text-xl font-semibold text-blue-900 mb-4">Редагувати профіль</h3>
          <UpdateProfileInformationForm
            :must-verify-email="mustVerifyEmail"
            :status="status"
          />
        </div>

        <!-- Змінити пароль -->
        <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8 border border-blue-100 transition hover:shadow-2xl">
          <h3 class="text-xl font-semibold text-blue-900 mb-4">Змінити пароль</h3>
          <UpdatePasswordForm />
        </div>

        <!-- Видалити акаунт -->
        <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8 border border-red-200 transition hover:shadow-2xl">
          <h3 class="text-xl font-semibold text-red-600 mb-4">Видалити акаунт</h3>
          <DeleteUserForm />
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
/* Можна додати невеликі анімації або ефект наведення */
</style>
