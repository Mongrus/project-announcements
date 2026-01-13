<script setup>
import { Link } from '@inertiajs/vue3';
import baseLayout from '@/Layouts/baseLayout.vue';

defineProps({
    categories: Array
});

</script>

<template>
    <baseLayout>
        <h2>Категории:</h2>
            <ul>
                <li v-for="el in categories" :key="el['id']">
                    <Link :href="route('subcategory', el.id)">
                    <h3>{{ el.title }}</h3>
                </Link>
                </li>
            </ul>
    </baseLayout>
</template>

<style lang="sass" scoped>

</style>