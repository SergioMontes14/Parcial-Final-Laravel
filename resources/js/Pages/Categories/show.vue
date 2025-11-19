<template>
  <AppLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Detalle de Categoría
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
          <div class="p-6">
            <!-- Botones de acción -->
            <div class="flex justify-between items-center mb-6">
              <Link 
                href="/categories" 
                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
              >
                ← Volver al Listado
              </Link>
              <div class="space-x-2">
                <Link 
                  :href="`/categories/${category.id}/edit`" 
                  class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                >
                  Editar
                </Link>
              </div>
            </div>

            <!-- Información de la categoría -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
              <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                  Información de la Categoría
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                  Detalles completos de la categoría y sus productos asociados.
                </p>
              </div>
              <div class="border-t border-gray-200">
                <dl>
                  <!-- ID -->
                  <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ category.id }}</dd>
                  </div>
                  
                  <!-- Nombre -->
                  <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Nombre</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ category.name }}</dd>
                  </div>
                  
                  <!-- Descripción -->
                  <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Descripción</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ category.description || 'Sin descripción' }}</dd>
                  </div>
                  
                  <!-- Estado -->
                  <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Estado</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                      <span :class="category.status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                        {{ category.status ? 'Activo' : 'Inactivo' }}
                      </span>
                    </dd>
                  </div>
                  
                  <!-- Fechas -->
                  <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Creado</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ formatDate(category.created_at) }}</dd>
                  </div>
                  
                  <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Actualizado</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ formatDate(category.updated_at) }}</dd>
                  </div>
                </dl>
              </div>
            </div>

            <!-- Listado de productos asociados -->
            <div class="mt-8">
              <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                Productos Asociados ({{ category.products ? category.products.length : 0 }})
              </h3>
              
              <div v-if="category.products && category.products.length > 0" class="overflow-x-auto">
                <table class="min-w-full table-auto">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                    </tr>
                  </thead>
                  <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="product in category.products" :key="product.id">
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ product.id }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ product.name }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ product.price }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <span :class="product.status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                              class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                          {{ product.status ? 'Activo' : 'Inactivo' }}
                        </span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              
              <div v-else class="text-center py-8 bg-gray-50 rounded-lg">
                <p class="text-gray-500">No hay productos asociados a esta categoría.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  category: Object
});

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};
</script>