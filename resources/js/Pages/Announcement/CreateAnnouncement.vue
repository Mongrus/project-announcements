<script setup>
import baseLayout from '@/Layouts/baseLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

// Деструктуризация данных
const {categories} = defineProps({
    categories: Array
})

// subcategories вычисляемое computed ref, которое реагирует на изменение categories или form.category_id
const subcategories = computed(() => {
    const category = categories.find(
        cat => cat.id === form.category_id
    )
    return category ? category.subcategories : []
})

// Начальное состояние формы
const form = useForm({
    title: '',
    body: '',
    category_id: null,
    subcategory_id: null
})

// UI-state формы, вычисляемый из данных form
const state = computed(() => {
    if (!form.category_id) return 'start'
    if (!form.subcategory_id) return 'category'
    return 'subcategory'
})

// Отправляет форму на backend через Inertia (POST)
function submit () {
    form.post(route('announcement.store'))
}

</script>

<template>
    <baseLayout>
        <!-- Это предварительноя отображение формы в виде объекта с данными -->
        <!-- <pre>{{ form }}</pre> --> 
        <div>
            <!-- Это встроенный компонент Vue, который позволяет делать анимации при появлении и исчезании--> 
            <Transition name="slide-fade">
                <div v-if="state === 'start'">
                    <h3>1. Выберите категорию:</h3>
                    <select v-model.number="form.category_id">
                        <option disabled value="">Выберите</option>
                        <option v-for="el in categories" :value="el.id" :key="el.id">
                            {{ el.title }}
                        </option>
                    </select>
                </div>
                <div v-else-if="state === 'category'">
                    <h3>2. Выберите подкатегорию:</h3>
                    <select v-model.number="form.subcategory_id">
                        <option disabled value="">Выберите</option>
                        <option v-for="el in subcategories" :value="el.id" :key="el.id">
                            {{ el.title }}
                        </option>
                    </select>
                </div>  
                <div v-else-if="state === 'subcategory'">
                    <h3>3. Заполните форму:</h3>
                    <form class="create" @submit.prevent="submit">
                        <label for="title">Заголовок:</label>
                        <input type="text" v-model="form.title">
                        <p v-if="form.errors.title" class="error">
                            {{ form.errors.title }}
                        </p>
                        <label for="body">Объявление:</label>
                        <input type="text" v-model="form.body">
                        <p v-if="form.errors.body" class="error">
                            {{ form.errors.body }}
                        </p>
                        <button type="submit" :disabled="form.processing">Опубликовать</button>
                    </form>
                </div>
            </Transition>
        </div>
    </baseLayout>
</template>

<style lang="sass" scoped>

.create
    display: flex
    flex-direction: column

// Анимации по времени жизненного цикла компонента Transition
.slide-fade-enter-active 
  transition: all 0.3s ease-out

.slide-fade-leave-active 
  transition: all 0.8s cubic-bezier(1, 0.5, 0.8, 1)

.slide-fade-enter-from,
.slide-fade-leave-to 
  transform: translateX(20px)
  opacity: 0

.error
    text-align: center
    font-size: .9rem
    color: red
    border: 1px solid red
    padding: 3px
    margin: 3px
    border-radius: .5rem

</style>