<script setup>
import baseLayout from '@/Layouts/baseLayout.vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

</script>

<template>
    <baseLayout>
        <div class="welcome">
            <h2>
                Добро пожаловать! Здесь вы можете <Link :href="route('category')">ознакомиться</Link> с объявлениями других пользователей или <Link :href="route('announcement.create')">разместить свое</Link>! <span>Внимание</span> - мы не несем ответственность за объявления не прошедшие модерцию, будьте внимательны!
            </h2>
        </div>
    </baseLayout>
</template>

<style lang="sass" scoped>

.welcome
    width: 80vw
    text-align: center
    a
        color: blue
    span
        color: red
    h2
        font-size: 1.6rem

</style>
