<script setup>
import PrimaryButton from "@/Components/PrimaryButton.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import TextareaInput from "@/Components/TextareaInput.vue";
import {useForm} from "@inertiajs/vue3";

const props = defineProps({
    isCreate: {
        type: Boolean,
        default: true,
    },
    name: {
        type: String,
    },
    description: {
        type: String,
    },
    id: {
        type: Number,
    }
});

const form = useForm({
    id: props.id,
    name: props.name,
    description: props.description,
});

const emits = defineEmits(['close']);

const create = () => {
    form.post(route('sensor.add'), {
        onSuccess: () => emits('close'),
        onError: (err) => { alert(err.message) },
    });
};

const update = () => {
    form.patch(route('sensor.update', {id: form.id}), {
        onSuccess: () => emits('close'),
        onError: (err) => { alert(err.message) },
        preserveScroll: true
    });
};
</script>

<template>
    <div class="px-5 py-3">
        <form @submit.prevent="(props.isCreate ? create() : update())">
            <div class="border-b-2">
                <p class="font-bold text-lg">Add Sensor</p>
            </div>
            <div class="mt-2">
                <div>
                    <InputLabel>Name</InputLabel>
                    <TextInput
                        :model-value="form.name"
                        class="w-full pt-[5px] pb-[5px]"
                        @update:modelValue="(v) => { form.name = v }"
                        :is-required="true"
                    />
                </div>
                <div class="mt-3">
                    <InputLabel>Description</InputLabel>
                    <TextareaInput
                        :model-value="form.description"
                        class="w-full pt-[5px] pb-[5px]"
                        @update:modelValue="(v) => { form.description = v }"
                        :is-required="true"
                    />
                </div>
            </div>
            <div class="border-t-2 mt-3 text-end pt-2">
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    {{ props.isCreate ? 'Create' : 'Update' }}
                </PrimaryButton>
            </div>
        </form>
    </div>
</template>
