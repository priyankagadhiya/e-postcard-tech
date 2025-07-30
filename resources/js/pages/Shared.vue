<script setup lang="ts">
import Logo from "@/components/ui/Logo.vue";
import Button from "@/components/ui/Button.vue";
import {appUrl} from "@/config";
import {ref, watch, onMounted} from 'vue';
import { useRoute } from 'vue-router';
import {usePostcardStore} from "@/stores/PostcardStore.js";

//get route id
const route = useRoute();
const id = route.params.id;

//populate form data
let postcard = usePostcardStore();
onMounted(() => {
    postcard.loadPostcard(id,'shared_link') // replace with your actual method
});
let form = postcard.form;

//To flip postcard
let isFlipped = ref(false);
let postCardView = ref('front');

watch(isFlipped, () => {
    postCardView.value = (postCardView.value == "front") ? "back" : "front";
});
</script>

<template>
    <div class="bg-sky-400 h-screen">
        <div class="mx-auto max-w-8xl px-10 sm:px-6 lg:px-20">
            <div class="mx-auto max-w-2xl sm:pt-8 lg:max-w-none">

                <header class="flex items-center justify-between p-4 ">
                    <!-- Logo -->
                    <div class="flex items-center space-x-2">
                        <Logo class="text-white font-semibold"></Logo>
                    </div>

                    <!-- Action Button -->
                    <Button
                        to="/front"
                        class="bg-slate-50 text-slate-800"
                    >
                        Create Your Own
                    </Button>
                </header>

                <main>
                    <section>
                        <div class="max-w-[840px] max-h-[292px] mx-auto">
                            <!-- Front Side -->
                            <div class="bg-white mx-5 p-5" v-if="postCardView == 'front'">
                                <div
                                    class="mt-6 space-y-12 min-h-63 lg:grid lg:grid-cols-2 lg:space-y-0 divide-x-2 divide-neutral-500">
                                    <div class="group relative p-5">
                                        <p v-if="form.message" class="pt-10">
                                            <pre>{{ form.message }}</pre>
                                        </p>
                                    </div>
                                    <div class="group relative p-5">
                                        <p>{{ form.recipient_name }}</p>
                                        <p>{{ form.street_1 }}</p>
                                        <p v-if="form.street_2">{{ form.street_2 }}</p>
                                        <p>{{ form.city }}<span v-if="form.city && form.state">,</span>
                                            {{ form.state }}</p>
                                        <p>{{ form.zip_code }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Back Side -->
                            <div class="bg-white mx-5 p-3" v-if="postCardView == 'back'">
                                <div class=" w-full max-w-[840px] max-h-[292px] aspect-[8/3] relative overflow-hidden">
                                    <img
                                        :src="form.file ? appUrl+'/'+form.file : 'https://media.istockphoto.com/id/1409329028/vector/no-picture-available-placeholder-thumbnail-icon-illustration-design.jpg?s=612x612&w=0&k=20&c=_zOuJu755g2eEUioiOUdz_mHKJQJn-tDgIAhQzyeKUQ='"
                                        class="w-full h-full object-cover"/>
                                    <span
                                        class="absolute bottom-5 right-5 text-white font-bold lg:text-4xl sm:text-sm md:text-base"
                                        v-if="form.cover_text">{{ form.cover_text.toUpperCase() }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Flip Button -->
                        <div class="mt-10 text-center">
                            <Button
                                @click="isFlipped = !isFlipped"
                                class="bg-white font-semibold text-black"
                            >
                                Flip
                            </Button>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</template>

<style scoped>
</style>
