<script setup>
// Формируем ссылки импортируя Link
import { Link, usePage } from '@inertiajs/vue3';
// И используем ziggy для именованных маршрутов
import { route } from 'ziggy-js';
import { computed } from 'vue'

// Создаем объект с данными об авторизованном user
const user = computed(() => usePage().props.auth.user)
</script>

<template>
    <nav class="nav">
        <div class="nav__link">
            <Link :href="route('welcome')">Главная</Link>
            <Link :href="route('category')">Категории</Link>
            <Link :href="route('announcement.create')">Создать объявление</Link>
        </div>
        <!-- Проверяем авторизован user или нет, если нет то другая отрисовка -->
        <div v-if="!user">
            <Link :href="route('login')">Войти</Link>
            <Link :href="route('register')">Регистрация</Link>
        </div>
        <div v-else class="nav__login">
            <h4>{{ user.name }}</h4>
            <Link :href="route('logout')" method="post">Выйти</Link>
        </div>
    </nav>
</template>

<style lang="sass" scoped>

.nav
    display: flex
    justify-content: space-evenly
    align-items: center
    width: 100%
    height: 100%
    a,
    button
        font-size: 1.2rem
        border: 2px solid black
        padding: 1px 10px
        border-radius: .3rem
        transition: .3s
        cursor: pointer
        &:hover
            transform: translateY(.2rem)
            transition: .3s
    &__link
        display: flex
        justify-content: space-evenly
        width: 40vw
    &__login
        display: flex
        justify-content: center
        align-items: center

</style>