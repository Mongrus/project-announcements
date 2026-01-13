// Достаем функцию
import { defineStore } from 'pinia'

// Создаем хранилище
export const useMainStore = defineStore('test', {
    // Стейты
    state: () => ({
        counter: 0,
        message: 'Hello from Pinia'
    }),
    // Гетеры (для чтения)
    getters: {
        doubleCounter: (state) => state.counter * 2
    },
    // Действия (для изменения)
    actions: {
        increment() {
            this.counter++
        },

        setMessage(text) {
            this.message = text
        }
    }
})

// P.S. - Pinia в приложении не задействованно, т.к. в нем нет необходимости