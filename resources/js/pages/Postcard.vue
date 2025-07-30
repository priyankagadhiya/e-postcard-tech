<script setup lang="ts">
import Logo from "@/components/ui/Logo.vue";
import Button from "@/components/ui/Button.vue";
import {appUrl} from "@/config"

import {useRoute} from "vue-router";
const route = useRoute();

import {useFlash} from "@/composables/useFlash";
const {flash} = useFlash();

import {usePostcardStore} from "@/stores/PostcardStore.js";
let postcard = usePostcardStore();

const submit = async () => {
    let message = await postcard.store();
    if(!postcard.errors.length){
        flash('Success!', message);
    }
};

const copyToClipboard = async (text) => {
    try {
        await navigator.clipboard.writeText(text)
        flash('Done!', 'Link copied to clipboard!');
    } catch (err) {
        flash('Failed', 'Failed to copy link', 'error');
    }
}
</script>

<template>
    <div class="bg-gray-100">
        <div class="mx-auto max-w-8xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl sm:pt-5 lg:max-w-none">
                <div class="mt-6 space-y-12 lg:grid lg:grid-cols-2 lg:space-y-0">
                    <div class="group relative px-20">
                        <div class="flex items-center">
                            <Logo></Logo>
                        </div>

                        <slot name="form"></slot>
                    </div>
                    <div class="group relative px-5 bg-sky-400">
                        <h2 class="text-center text-sky-200 font-semibold text-2xl mt-25 mb-5">Preview</h2>
                        <slot name="preview"></slot>
                        <div class="flex justify-center">
                            <div class="flex bg-white p-2 mt-8 m-15 rounded-md">
                                <Button
                                    to="/front"
                                    :class="[
                                        route.path == '/front' ? 'bg-slate-500 text-white' : 'bg-white text-slate-800'
                                        ]">
                                    Front
                                </Button>

                                <Button
                                    to="/back"
                                    :class="[
                                        route.path == '/back' ? 'bg-slate-500 text-white' : 'bg-white text-slate-800'
                                        ]">
                                    Back
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full py-5 bg-slate-200 text-right pr-5">
                <Button
                    @click.prevent="submit()"
                    class="mr-3 bg-sky-400 text-white">
                    Save
                </Button>
                <Button
                    @click="copyToClipboard(appUrl +'/shared/'+ postcard.form.shared_link)"
                    class="bg-white text-black"
                    :disabled="!postcard.form.shared_link"
                >
                    Copy Link
                </Button>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
