<template>
  <AppLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Editar Categoría
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
          <div class="p-6">
            <!-- Botón volver -->
            <div class="mb-6">
              <Link 
                href="/categories" 
                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
              >
                ← Volver al Listado
              </Link>
            </div>

            <!-- Formulario de edición -->
            <form @submit.prevent="submitForm">
              <!-- Campo Nombre -->
              <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                  Nombre de la Categoría *
                </label>
                <input
                  v-model="form.name"
                  type="text"
                  id="name"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': errors.name }"
                  placeholder="Ingrese el nombre de la categoría"
                  @blur="validateField('name')"
                />
                <div v-if="errors.name" class="text-red-500 text-sm mt-1">
                  {{ errors.name }}
                </div>
                <div v-if="serverErrors.name" class="text-red-500 text-sm mt-1">
                  {{ serverErrors.name[0] }}
                </div>
              </div>

              <!-- Campo Descripción -->
              <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                  Descripción
                </label>
                <textarea
                  v-model="form.description"
                  id="description"
                  rows="4"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': errors.description }"
                  placeholder="Ingrese una descripción para la categoría"
                  @blur="validateField('description')"
                ></textarea>
                <div v-if="errors.description" class="text-red-500 text-sm mt-1">
                  {{ errors.description }}
                </div>
                <div v-if="serverErrors.description" class="text-red-500 text-sm mt-1">
                  {{ serverErrors.description[0] }}
                </div>
              </div>

              <!-- Campo Estado -->
              <div class="mb-6">
                <label class="flex items-center">
                  <input
                    v-model="form.status"
                    type="checkbox"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                  >
                  <span class="ml-2 text-sm text-gray-700">Categoría activa</span>
                </label>
              </div>

              <!-- Botones -->
              <div class="flex justify-end space-x-4">
                <Link 
                  href="/categories" 
                  class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded"
                >
                  Cancelar
                </Link>
                <button
                  type="submit"
                  :disabled="loading"
                  class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <span v-if="loading">Actualizando...</span>
                  <span v-else>Actualizar Categoría</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';

const props = defineProps({
  category: Object
});

const form = reactive({
  name: props.category.name,
  description: props.category.description,
  status: props.category.status
});

const errors = reactive({});
const serverErrors = ref({});
const loading = ref(false);

const validateField = (field) => {
  delete errors[field];
  
  switch (field) {
    case 'name':
      if (!form.name.trim()) {
        errors.name = 'El nombre es requerido';
      } else if (form.name.length < 2) {
        errors.name = 'El nombre debe tener al menos 2 caracteres';
      } else if (form.name.length > 255) {
        errors.name = 'El nombre no puede exceder 255 caracteres';
      }
      break;
      
    case 'description':
      if (form.description.length > 500) {
        errors.description = 'La descripción no puede exceder 500 caracteres';
      }
      break;
  }
};

const validateForm = () => {
  validateField('name');
  validateField('description');
  return Object.keys(errors).length === 0;
};

const submitForm = async () => {
  serverErrors.value = {};
  
  if (!validateForm()) {
    return;
  }

  loading.value = true;

  try {
    await router.put(`/categories/${props.category.id}`, form, {
      onSuccess: () => {
        alert('Categoría actualizada exitosamente!');
      },
      onError: (errors) => {
        serverErrors.value = errors;
      },
      onFinish: () => {
        loading.value = false;
      }
    });
  } catch (error) {
    loading.value = false;
    console.error('Error updating category:', error);
  }
};
</script>