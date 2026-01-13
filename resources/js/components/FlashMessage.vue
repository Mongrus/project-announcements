<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

// Кладем в flash данные о флеш сообщениях из контроллера
const flash = computed(() => usePage().props.flash);
</script>

<template>
    <div class="flash">
        <!-- Если с контроллера пришло флеш сообщение с ключем success -->
        <div v-if="flash?.success" class="flash__success">
            {{ flash.success }}
        </div>
        <!-- Если с контроллера пришло флеш сообщение с ключем error -->
        <div v-if="flash?.error" class="flash__error">
            {{ flash.error }}
        </div>
    </div>
</template>

<style lang="sass" scoped>

.flash
    &__success
        color: green
    &__error
        color: red

</style>