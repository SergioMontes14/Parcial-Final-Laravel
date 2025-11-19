<template>
  <AppLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Categorías
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
          <div class="p-6">
            <div class="flex justify-between items-center mb-6">
              <h1 class="text-2xl font-bold">Listado de Categorías</h1>
              <Link href="/categories/create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Crear Categoría
              </Link>
            </div>

            <!-- Buscador -->
            <div class="mb-6">
              <div class="flex items-center">
                <input
                  v-model="search"
                  type="text"
                  placeholder="Buscar categorías por nombre..."
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                  @keyup.enter="performSearch"
                />
                <button
                  @click="performSearch"
                  class="ml-2 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                >
                  Buscar
                </button>
                <button
                  v-if="search"
                  @click="clearSearch"
                  class="ml-2 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                >
                  Limpiar
                </button>
              </div>
              <p class="text-sm text-gray-500 mt-2">
                Filtrado desde el backend: la búsqueda se realiza directamente en la base de datos para mejor rendimiento
              </p>
            </div>
            
            <!-- Tabla de categorías -->
            <div v-if="categories.data.length > 0" class="overflow-x-auto">
              <table class="min-w-full table-auto">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-16">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Nombre</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-48 max-w-md">Descripción</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-20">Estado</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Productos</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-64">Acciones</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="category in categories.data" :key="category.id">
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ category.id }}</td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ category.name }}</td>
                    <td class="px-4 py-4 text-sm text-gray-900 max-w-md break-words">
                      <div class="line-clamp-2">{{ category.description }}</div>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm">
                      <span :class="category.status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                        {{ category.status ? 'Activo' : 'Inactivo' }}
                      </span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 text-center">
                      <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">
                        {{ category.products_count }}
                      </span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                      <div class="flex space-x-1">
                        <Link 
                          :href="`/categories/${category.id}`" 
                          class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded text-xs border border-green-600 transition-colors whitespace-nowrap"
                          title="Ver detalle"
                        >
                          Ver
                        </Link>
                        <Link 
                          :href="`/categories/${category.id}/edit`" 
                          class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded text-xs border border-blue-600 transition-colors whitespace-nowrap"
                          title="Editar"
                        >
                          Editar
                        </Link>
                        <button 
                          @click="deleteCategory(category.id)" 
                          class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs border border-red-600 transition-colors whitespace-nowrap"
                          title="Eliminar"
                        >
                          Eliminar
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div v-else class="text-center py-4">
              <p class="text-gray-500">No hay categorías registradas.</p>
            </div>

            <!-- Paginación -->
            <div class="mt-6" v-if="categories.links">
              <nav class="flex items-center justify-between">
                <div class="flex justify-between flex-1">
                  <div v-for="(link, index) in categories.links" :key="index">
                    <Link 
                      :href="link.url || '#'" 
                      class="px-4 py-2 mx-1 text-sm font-medium rounded-md"
                      :class="link.active ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'"
                      v-html="link.label"
                    />
                  </div>
                </div>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
  categories: Object,
  filters: Object
});

const search = ref(props.filters.search || '');

const performSearch = () => {
  router.get('/categories', { search: search.value }, {
    preserveState: true,
    replace: true
  });
};

const clearSearch = () => {
  search.value = '';
  router.get('/categories');
};

const deleteCategory = (id) => {
  if (confirm('¿Estás seguro de eliminar esta categoría? Esta acción no se puede deshacer.')) {
    router.delete(`/categories/${id}`, {
      onSuccess: () => {
      },
      onError: (error) => {
        console.error('Error eliminando categoría:', error);
        alert('Error al eliminar la categoría');
      }
    });
  }
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>