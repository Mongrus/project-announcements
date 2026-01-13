<script setup>
import baseLayout from '@/Layouts/baseLayout.vue'

// Деструктуризация данных переданых из контроллера
const { announcements} = defineProps({
    announcements: Array,
})

</script>


<template>
    <baseLayout>
        <h2>Все объявления:</h2>
        <div class="announcement">
            <ul>
                <li v-for="(el, index) in announcements" :key="el['id']">
                    <h3>{{ el['title'] }}</h3>
                    <p>{{ el['body'] }}</p>
                    <h4 class="announcement__author">{{ el['author']['name'] }}</h4>
                    <h4 v-if="el['confirmed']" style="color: green">Одобрено администрацией сайта!</h4>
                    <h4 v-else style="color: red">Статья еще не прошла проверку!</h4>
                </li>
            </ul>
        </div>
    </baseLayout>
</template>

<style lang="sass" scoped>

.announcement
    width: 80vw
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
            background-color: green
            color: white
            transition: .3s
</style>