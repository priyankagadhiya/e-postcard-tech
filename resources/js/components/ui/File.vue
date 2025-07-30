<script setup lang="ts">
import Button from "@/components/ui/Button.vue";

defineProps({
    accept: {
        type: String,
        default: '*/*'
    }
})

import {ref} from 'vue'

const emit = defineEmits(['update:file', 'update:preview'])

const fileInput = ref(null)
const fileName = ref('')

const handleFileChange = (e) => {
    const file = e.target.files[0]
    fileName.value = file?.name || ''

    if (file) {
        const previewUrl = URL.createObjectURL(file)
        emit('update:file', file)
        emit('update:preview', previewUrl)
    }
}
</script>

<template>
    <div class="flex items-center space-x-4">
        <input
            ref="fileInput"
            type="file"
            class="hidden"
            @change="handleFileChange"
            :accept="accept"
        />

        <Button
            @click="fileInput.click()"
            class="bg-slate-100 text-slate-700 border border-slate-500"
        >Browse
        </Button>

        <span v-if="fileName" class="text-sm text-gray-700 truncate max-w-xs">
            {{ fileName }}
        </span>
    </div>
</template>

<style scoped>

</style>
