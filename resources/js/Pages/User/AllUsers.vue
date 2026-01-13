<script setup>
import baseLayout from '@/Layouts/baseLayout.vue';
import { router } from '@inertiajs/vue3';

defineProps({
    users: Array
})

// useForm тут будет излишним, просто через роутинг передаем айди user для бана или разбана
function toggleBan(userId) {
    router.patch(route('user.banned', userId), {}, {
        preserveScroll: true,
    })
}

// тоже самое и для подгрузки представления с обновлением информации по user
function updateUser(userId) {
    router.get(route('user.edit', { user: userId }))
}
</script>

<template>
    <baseLayout>
        <div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="el in users" :key="el.id">
                        <th>{{ el.id }}</th>
                        <td>{{ el.name }}</td>
                        <td>{{ el.email }}</td>
                        <td   :style="{ backgroundColor: el.is_admin ? 'DarkViolet' : 'blue', color: 'white'}">{{ el.is_admin ? 'Админ' : 'Пользователь' }}</td>
                        <td>
                            <button class="ban" v-if="!el.is_banned" @click="toggleBan(el.id)">Забанить</button>
                            <button class="notBan" v-else @click="toggleBan(el.id)">Разбанить</button>
                            <button class="update" @click="updateUser(el.id)">Редактировать</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </baseLayout>
</template>

<style lang="sass" scoped>
table
    width: 100%
    border-collapse: collapse

th, td
    border: 1px solid #ccc
    padding: 8px 12px
    text-align: left

thead
    background-color: #f5f5f5

button
    padding: 1px 6px
.ban
    color: white
    background-color: red

.notBan
    color: white
    background-color: green

.update
    color: white
    background-color: coral

</style>