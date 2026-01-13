<script setup>
import Navbar from './Navbar.vue';
import AdminPanel from '../AdminPanel.vue';
</script>

<template>
    <header class="header">
            <Navbar />
            <AdminPanel/>
    </header>
</template>

<style lang="sass" scoped>

.header
    display: flex
    flex-direction: column
    justify-content: center
    align-items: center
    background-color: crimson
    min-height: 5rem

</style>