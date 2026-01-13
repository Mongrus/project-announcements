<script setup>
import baseLayout from '@/Layouts/baseLayout.vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
})

// form = новые значения (по умолчанию заполнены текущими)
const form = useForm({
  name: props.user.name ?? '',
  email: props.user.email ?? '',
  is_admin: !!props.user.is_admin, 
})


function submit() {
  form.patch(route('user.update', props.user.id), {
    preserveScroll: true,
  })
}
</script>

<template>
  <baseLayout>
    <h2>Редактирование пользователя #{{ props.user.id }}</h2>

    <form class="grid" @submit.prevent="submit">
      <!-- NAME -->
      <div class="row">
        <div class="old">
          <div class="label">Текущее имя</div>
          <div class="value">{{ props.user.name }}</div>
        </div>

        <div class="new">
          <label class="label" for="name">Новое имя</label>
          <input id="name" type="text" v-model="form.name" />
          <div v-if="form.errors.name" class="error">{{ form.errors.name }}</div>
        </div>
      </div>

      <!-- EMAIL -->
      <div class="row">
        <div class="old">
          <div class="label">Текущий email</div>
          <div class="value">{{ props.user.email }}</div>
        </div>

        <div class="new">
          <label class="label" for="email">Новый email</label>
          <input id="email" type="email" v-model="form.email" />
          <div v-if="form.errors.email" class="error">{{ form.errors.email }}</div>
        </div>
      </div>

      <!-- IS_ADMIN -->
        <div class="row">
        <div class="old">
            <div class="label">Текущая роль</div>
            <div class="value">{{ props.user.is_admin ? 'Админ' : 'Пользователь' }}</div>
        </div>

        <div class="new">
            <label class="label" for="is_admin">Сделать админом</label>

            <div class="toggle">
            <input id="is_admin" type="checkbox" v-model="form.is_admin" />
            <span>{{ form.is_admin ? 'Админ' : 'Пользователь' }}</span>
            </div>

            <div v-if="form.errors.is_admin" class="error">{{ form.errors.is_admin }}</div>
        </div>
        </div>


      <div class="actions">
        <button type="submit" :disabled="form.processing">
          {{ form.processing ? 'Сохраняю…' : 'Сохранить' }}
        </button>

        <button type="button" @click="form.reset()" :disabled="form.processing">
          Сбросить
        </button>
      </div>
    </form>
  </baseLayout>
</template>

<style lang="sass" scoped>
.grid
  display: flex
  flex-direction: column
  gap: 16px
  max-width: 900px

.row
  display: grid
  grid-template-columns: 1fr 1fr
  gap: 16px
  padding: 12px
  border: 1px solid #ddd
  border-radius: 8px

.label
  font-size: 12px
  opacity: .7
  margin-bottom: 6px

.value
  font-weight: 600

input
  width: 100%
  border: 1px solid #ccc
  border-radius: 6px
  padding: 8px 10px

.error
  margin-top: 6px
  font-size: 12px
  color: #b00020

.actions
  display: flex
  gap: 10px

button
  border: 1px solid #222
  border-radius: 6px
  padding: 8px 12px

.toggle
  display: flex
  align-items: center
  width: 1rem
  gap: 10px

</style>

