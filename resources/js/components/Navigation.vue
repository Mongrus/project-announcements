<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

// Приходит ли из провайдера массив с навигацией
const breadcrumbs = usePage().props.breadcrumbs || []
</script>

<template>
  <!-- Проверяем есть ли элементы и если есть - отрисовываем -->
  <nav v-if="breadcrumbs.length">
    <span v-for="(item, index) in breadcrumbs" :key="index">
      <template v-if="item.route">
        <Link :href="route(item.route, item.params)">
          {{ item.label }}
        </Link>
        <span> → </span>
      </template>
      <template v-else>
        <span>{{ item.label }}</span>
      </template>
    </span>
  </nav>
</template>

<style lang="sass" scoped>
    
</style>