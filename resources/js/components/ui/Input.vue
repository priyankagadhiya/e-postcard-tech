<script setup lang="ts">
defineProps({
    id: String,
    label: String,
    placeholder: String,
    type: String,
    modelValue: String,
    error: String
});

let emit = defineEmits(['update:modelValue']);

</script>

<template>
    <div>
        <label :for="label"
               class="block text-sm/6 font-medium text-gray-900" v-if="label">{{
                label.split('_')
                    .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                    .join(' ')
            }}</label>

        <input
            :id="id"
            :type="type"
            :value="modelValue"
            @input="emit('update:modelValue', $event.target.value)"
            :placeholder="placeholder"
            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
        />
        <span class="mt-3 text-sm/6 text-red-600" v-if="error">{{ error }}</span>

    </div>
</template>

<style scoped>

</style>
