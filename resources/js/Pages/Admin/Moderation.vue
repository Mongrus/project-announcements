<script setup>
import { defineProps } from 'vue';
import baseLayout from '@/Layouts/baseLayout.vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    announcements: Array
});

// Одобрение статьи
function confirmed(id) {
    router.post(
        route('announcement.confirmed', { announcement: id }),
        {},
        { preserveScroll: true }
    )
}

// Отклонение статьи и соответственно ее удаление
function destroy(id) {
    router.delete(
        route('announcement.delete', {announcement: id}),
        {},
        {preserveScroll: true}
    )
}

</script>

<template>
    <baseLayout>
        <div class="announcement">
            <h2>Всего статей на модерации - {{ announcements.length }}</h2>
            <ul>
                <!-- Перебор статей через for in -->
                <li v-for="(el, index) in announcements" :key="el['id']">
                    <h4>{{ el['category']['title'] }} → {{ el['subcategory']['title'] }}</h4>
                    <h3>{{ el['title'] }}</h3>
                    <p>{{ el['body'] }}</p>
                    <h4 class="announcement__author">{{ el['author']['name'] }}</h4>
                    <h4 v-if="el['confirmed']" style="color: green">Одобрено администрацией сайта!</h4>
                    <h4 v-else style="color: red">Статья еще не прошла проверку!</h4>
                    <button @click="confirmed(el.id)">Одобрить</button>
                    <button @click="destroy(el.id)">Отклонить</button>
                </li>
            </ul>
        </div>
    </baseLayout>
</template>

<style lang="sass" scoped>

.announcement
    width: 80vw
    h2
        text-align: center
    li
        border: 2px inset gray
        padding: 1rem
        margin-bottom: .5rem
    &__author
        display: inline-block
        background-color: black
        color: white
    button
        border: 2px inset black
        border-radius: .5rem
        padding: 1px 5px
        transition: .3s
        &:hover
            background-color: coral
            color: white
            transition: .3s
</style>