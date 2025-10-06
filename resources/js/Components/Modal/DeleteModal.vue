<script setup>
import Modal from "@/Components/Modal.vue";
import {useForm} from "@inertiajs/vue3";
import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";
import {faTriangleExclamation} from "@fortawesome/free-solid-svg-icons";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";

const props = defineProps({
    deleteModalShow: {
        type: Boolean,
        default: false,
    },
    data: {
        type: Object,
    }
});

const form = useForm({});
const emits = defineEmits(['close']);

const deleteSensor = () => {
    form.delete(route('sensor.delete', {id: props.data.id}), {
        onSuccess: () => emits('close'),
        onError: (err) => { alert(err.message) },
    });
}
</script>

<template>
    <Modal :show="deleteModalShow" max-width="sm">
        <div class="px-5 py-5">
            <form @submit.prevent="deleteSensor" class="text-center">
                <div class="bg-red-200 py-3 rounded-md">
                    <FontAwesomeIcon :icon="faTriangleExclamation" size="2xl" class="text-red-800"/>
                </div>
                <p class="mt-4">You're going to delete <span class="font-bold">{{ props.data.header }}</span>. Are you sure?</p>
                <div class="mt-5 flex justify-between">
                    <SecondaryButton @click="$emit('close')">Cancel</SecondaryButton>
                    <PrimaryButton>Delete</PrimaryButton>
                </div>
            </form>
        </div>
    </Modal>
</template>
