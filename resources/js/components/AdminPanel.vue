<script setup>
import { Link, usePage} from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { computed } from 'vue';

// Создаем объект с данными страницы, которые пришли с контроллера
const page = usePage();

// Кладем нужную часть данных об авторизованном пользователе в user
const user = computed(() => page.props.auth.user);

// Проверяем статус user на предмет того, является ли он Админом
const isAdmin = computed(() => user.value?.is_admin)
</script>

<template>
    <div v-if="isAdmin" class="admin">
        <Link :href="route('announcement.moderation')">Модерация</Link>
        <Link :href="route('users')">Пользователи</Link>
    </div>
</template>

<style lang="sass" scoped>

.admin
    background-color: black
    color: white
    width: 100%
    a
        padding: 0 10px

</style>