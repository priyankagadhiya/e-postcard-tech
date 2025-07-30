<script setup lang="ts">
import {useRouter} from "vue-router";

defineProps({
    to: String,
    disabled: Boolean
})

const router = useRouter();
const redirectToUrl = (link) => {
    router.push(link);
}
</script>

<template>
    <button
        type="button"
        @click="to && redirectToUrl(to)"
        :disabled="disabled"
        :class="[
            'uppercase rounded-md px-8 py-1.5 text-sm/6 font-semibold shadow-xs focus-visible:outline-2 focus-visible:outline-offset-2',
             disabled ? 'cursor-not-allowed' : 'cursor-pointer'
             ]"
    >
        <slot></slot>
    </button>
</template>

<style scoped>

</style>
