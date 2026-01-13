<script setup>
import { Link } from '@inertiajs/vue3';
import baseLayout from '@/Layouts/baseLayout.vue';

// Получаем параметры из представления
defineProps({
    category: Array,
    subcategories: Array
})

</script>

<template>
    <baseLayout>
        <h2>Подкатегории:</h2>
        <div class="subcategory">
            <ul>
                <li v-for="el in subcategories" :key="el['id']">
                    <!-- Именованный маршрут + передаем параметры в виде объекта  -->
                    <Link :href="route('announcement', {
                        category: category.id,
                        subcategory: el.id
                    })">
                        <h3>{{ el['title'] }}</h3>
                        <p>{{ el['description'] }}</p>
                    </Link>
                </li>
            </ul>
        </div>
    </baseLayout>
</template>

<style lang="sass" scoped>

.subcategory
    width: 80vw
    li
        border: 2px inset gray
        padding: 1rem
        margin-bottom: .5rem

</style>