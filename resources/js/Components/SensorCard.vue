<script setup>
import {faPen, faTrash} from "@fortawesome/free-solid-svg-icons";
import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";
import DangerButton from "@/Components/DangerButton.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
    header: {
        type: String,
    },
    apiKey: {
        type: String,
    },
    description: {
        type: String,
    },
    id: {
        type: Number,
    },
    withAction: {
        type: Boolean,
        default: true,
    },
    selectable: {
        type: Boolean,
        default: false,
    },
    isSelected: {
        type: Boolean,
        default: false,
    }
});

const emits = defineEmits(['update:sensorValue', 'delete', 'click']);

const update = () => {
    emits('update:sensorValue', props);
};
const deleteSensor = () => {
    emits('delete', props);
}
</script>

<template>
    <div :class="isSelected ? 'border-green-700' : ''" class="group w-full px-4 py-3 bg-white rounded-md shadow-md hover:cursor-pointer" @click="() => {
        if (selectable) {
            isSelected = !isSelected;
        }
        emits('click');
    }">
        <div class="border-b-2">
            <p class="font-bold">{{ props.header }}</p>
        </div>
        <small v-if="props.apiKey !== undefined" class="text-xs text-gray-600">API Key: <span class="font-bold">{{ props.apiKey }}</span></small>
        <p class="text-sm mt-3">{{ props.description }}</p>
        <div v-if="withAction" class="border-t-2 mt-2 flex flex-row-reverse pt-2">
            <DangerButton @click="deleteSensor">
                <FontAwesomeIcon :icon="faTrash"/>
            </DangerButton>
            <PrimaryButton class="mr-3" @click="update">
                <FontAwesomeIcon :icon="faPen"/>
            </PrimaryButton>
        </div>
    </div>
</template>
