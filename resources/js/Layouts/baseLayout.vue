<script setup>
import Header from '@/components/navigation/Header.vue';
import Footer from '@/components/navigation/Footer.vue';
import Navigation from '@/components/Navigation.vue';
import FlashMessage from '@/components/FlashMessage.vue';
</script>

<template>
    <Header />
    <Navigation />
    <FlashMessage />
        <main class="main">
            <slot />
        </main>
    <Footer />
</template>

<style lang="sass" scoped>

.main
    display: flex
    flex-direction: column
    justify-content: center
    align-items: center
    min-height: 78vh

</style>