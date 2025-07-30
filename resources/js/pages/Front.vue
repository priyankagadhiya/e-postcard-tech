<script setup lang="ts">
import Postcard from "@/pages/Postcard.vue";
import Input from "@/components/ui/Input.vue";
import TextArea from "@/components/ui/TextArea.vue";

import {usePostcardStore} from "@/stores/PostcardStore.js";
let postcard = usePostcardStore();
let form = postcard.form;
</script>

<template>
    <Postcard>
        <template #form>
            <form class="pt-10 space-y-6" action="#" method="POST">
                <!-- Recipient name field -->
                <Input
                    label="recipient_name"
                    id="recipient_name"
                    type="text"
                    v-model="form.recipient_name"
                    :error="postcard.errors.recipient_name ? postcard.errors.recipient_name[0] : ''"
                />

                <!-- Street 1 field -->
                <Input
                    label="street_1"
                    id="street_1"
                    type="text"
                    v-model="form.street_1"
                    :error="postcard.errors.street_1 ? postcard.errors.street_1[0] : ''"
                />

                <!-- Street 2 && City field -->
                <div class="mt-6 space-y-12 lg:grid lg:grid-cols-2 lg:space-y-0 lg:gap-x-6">
                    <div class="group relative">
                        <Input
                            label="street_2"
                            id="street_2"
                            type="text"
                            v-model="form.street_2"
                            :error="postcard.errors.street_2 ? postcard.errors.street_2[0] : ''"
                        />
                    </div>
                    <div class="group relative">
                        <Input
                            label="city"
                            id="city"
                            type="text"
                            v-model="form.city"
                            :error="postcard.errors.city ? postcard.errors.city[0] : ''"
                        />
                    </div>
                </div>

                <!-- State && Zip code field -->
                <div class="mt-6 space-y-12 lg:grid lg:grid-cols-2 lg:space-y-0 lg:gap-x-6">
                    <div class="group relative">
                        <Input
                            label="state"
                            id="state"
                            type="text"
                            v-model="form.state"
                            :error="postcard.errors.state ? postcard.errors.state[0] : ''"
                        />
                    </div>
                    <div class="group relative">
                        <Input
                            label="zip_code"
                            id="zip_code"
                            type="text"
                            v-model="form.zip_code"
                            :error="postcard.errors.zip_code ? postcard.errors.zip_code[0] : ''"
                        />
                    </div>
                </div>

                <!-- Message field -->
                <TextArea
                    label="message"
                    id="message"
                    v-model="form.message"
                    :error="postcard.errors.message ? postcard.errors.message[0] : ''"
                ></TextArea>
            </form>
        </template>

        <template #preview>
            <!-- Preview field data -->
            <div class="bg-white mx-5 p-5">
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
                        <p>{{ form.city }}<span v-if="form.city && form.state">,</span> {{ form.state }}</p>
                        <p>{{ form.zip_code }}</p>
                    </div>
                </div>
            </div>
        </template>
    </Postcard>
</template>

<style scoped>

</style>
