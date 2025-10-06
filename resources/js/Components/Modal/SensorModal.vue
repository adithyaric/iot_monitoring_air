<script setup>
import Modal from "@/Components/Modal.vue";
import SensorLayout from "@/Layouts/ModalLayout/SensorLayout.vue";

defineProps({
    createModalShow: {
        type: Boolean,
        default: false,
    },
    isCreate: {
        type: Boolean,
        default: true,
    },
    data: {
        type: Object,
    }
});

const emits = defineEmits(['close']);
</script>

<template>
    <Modal :show="createModalShow" max-width="md" @close="emits('close')">
        <SensorLayout
            :is-create="isCreate"
            :id="data === undefined ? 0 : data.id"
            :name="data === undefined ? '' : data.header"
            :description="data === undefined ? '' : data.description"
            @close="() => emits('close')"
        />
    </Modal>
</template>
