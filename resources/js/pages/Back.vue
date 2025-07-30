<script setup lang="ts">
import Postcard from "@/pages/Postcard.vue";
import Input from "@/components/ui/Input.vue";
import {appUrl} from "@/config";
import {usePostcardStore} from "@/stores/PostcardStore.js";
import {ref, watch, onMounted} from "vue";
import File from "@/components/ui/File.vue";

let postcard = usePostcardStore();
let form = postcard.form;

const previewUrl = ref(null)
// watch(previewUrl, (updatedUrl) => {
//     if(updatedUrl){
//         localStorage.setItem('previewUrl', updatedUrl);
//     }
// })
// onMounted(() => {
//     const storedPreview = localStorage.getItem('previewUrl')
//     if (storedPreview) {
//         previewUrl.value = storedPreview
//     }
// })
</script>

<template>
    <Postcard>
        <template #form>
            <form class="space-y-6 h-full max-h-[569px] flex flex-col justify-center" action="#" method="POST">
                <Input
                    label="cover_text"
                    id="cover_text"
                    type="text"
                    v-model="form.cover_text"
                    :error="postcard.errors.cover_text ? postcard.errors.cover_text[0] : ''"
                />
                <div class="col-span-full">
                    <label for="photo" class="block text-sm/6 font-medium text-gray-900">Postcard Photo</label>
                    <div class="mt-2 flex items-center gap-x-3">
                        <File
                            @update:file="form.file = $event"
                            @update:preview="previewUrl = $event"
                            accept=".jpg, .jpeg, .png"
                        />
                    </div>
                </div>
            </form>
        </template>
        <template #preview>
            <div class="bg-white mx-5 p-3">
                <div class=" w-full max-w-[840px] max-h-[292px] aspect-[8/3] relative overflow-hidden">
                    <img
                        :src="previewUrl ? previewUrl : (form.file ? appUrl+'/'+form.file : 'https://media.istockphoto.com/id/1409329028/vector/no-picture-available-placeholder-thumbnail-icon-illustration-design.jpg?s=612x612&w=0&k=20&c=_zOuJu755g2eEUioiOUdz_mHKJQJn-tDgIAhQzyeKUQ=')"
                        class="w-full h-full object-cover"/>
                    <span class="absolute bottom-5 right-5 text-white font-bold lg:text-4xl sm:text-sm md:text-base"
                          v-if="form.cover_text">{{ form.cover_text.toUpperCase() }}</span>
                </div>
            </div>
        </template>
    </Postcard>
</template>

<style scoped>

</style>
