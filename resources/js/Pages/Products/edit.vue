<template>
  <AppLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Editar Producto
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
          <div class="p-6">
            <!-- Botón volver -->
            <div class="mb-6">
              <Link 
                href="/products" 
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
                  Nombre del Producto *
                </label>
                <input
                  v-model="form.name"
                  type="text"
                  id="name"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': errors.name }"
                  placeholder="Ingrese el nombre del producto"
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
                  placeholder="Ingrese una descripción para el producto"
                  @blur="validateField('description')"
                ></textarea>
                <div v-if="errors.description" class="text-red-500 text-sm mt-1">
                  {{ errors.description }}
                </div>
                <div v-if="serverErrors.description" class="text-red-500 text-sm mt-1">
                  {{ serverErrors.description[0] }}
                </div>
              </div>

              <!-- Campo Precio -->
              <div class="mb-4">
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                  Precio *
                </label>
                <input
                  v-model="form.price"
                  type="number"
                  step="0.01"
                  id="price"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': errors.price }"
                  placeholder="0.00"
                  @blur="validateField('price')"
                />
                <div v-if="errors.price" class="text-red-500 text-sm mt-1">
                  {{ errors.price }}
                </div>
                <div v-if="serverErrors.price" class="text-red-500 text-sm mt-1">
                  {{ serverErrors.price[0] }}
                </div>
              </div>

              <!-- Campo Stock -->
              <div class="mb-4">
                <label for="stock" class="block text-sm font-medium text-gray-700 mb-2">
                  Stock *
                </label>
                <input
                  v-model="form.stock"
                  type="number"
                  id="stock"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': errors.stock }"
                  placeholder="0"
                  min="0"
                  @blur="validateField('stock')"
                />
                <div v-if="errors.stock" class="text-red-500 text-sm mt-1">
                  {{ errors.stock }}
                </div>
                <div v-if="serverErrors.stock" class="text-red-500 text-sm mt-1">
                  {{ serverErrors.stock[0] }}
                </div>
              </div>

              <!-- Campo Categoría -->
              <div class="mb-4">
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                  Categoría *
                </label>
                <select
                  v-model="form.category_id"
                  id="category_id"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': errors.category_id }"
                  @blur="validateField('category_id')"
                >
                  <option value="">Seleccione una categoría</option>
                  <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
                <div v-if="errors.category_id" class="text-red-500 text-sm mt-1">
                  {{ errors.category_id }}
                </div>
                <div v-if="serverErrors.category_id" class="text-red-500 text-sm mt-1">
                  {{ serverErrors.category_id[0] }}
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
                  <span class="ml-2 text-sm text-gray-700">Producto activo</span>
                </label>
              </div>

              <!-- Botones -->
              <div class="flex justify-end space-x-4">
                <Link 
                  href="/products" 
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
                  <span v-else>Actualizar Producto</span>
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
  product: Object,
  categories: Array
});

const form = reactive({
  name: props.product.name,
  description: props.product.description,
  price: props.product.price,
  stock: props.product.stock,
  category_id: props.product.category_id,
  status: props.product.status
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
      
    case 'price':
      if (!form.price) {
        errors.price = 'El precio es requerido';
      } else if (form.price < 0) {
        errors.price = 'El precio no puede ser negativo';
      }
      break;
      
    case 'stock':
      if (form.stock === '' || form.stock === null) {
        errors.stock = 'El stock es requerido';
      } else if (form.stock < 0) {
        errors.stock = 'El stock no puede ser negativo';
      }
      break;
      
    case 'category_id':
      if (!form.category_id) {
        errors.category_id = 'La categoría es requerida';
      }
      break;
  }
};

const validateForm = () => {
  validateField('name');
  validateField('description');
  validateField('price');
  validateField('stock');
  validateField('category_id');
  return Object.keys(errors).length === 0;
};

const submitForm = async () => {
  serverErrors.value = {};
  
  if (!validateForm()) {
    return;
  }

  loading.value = true;

  try {
    await router.put(`/products/${props.product.id}`, form, {
      onSuccess: () => {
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
    console.error('Error updating product:', error);
  }
};
</script>