<script setup>
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SensorCard from "@/Components/SensorCard.vue";
import Modal from "@/Components/Modal.vue";
import SensorModal from "@/Components/Modal/SensorModal.vue";
import DeleteModal from "@/Components/Modal/DeleteModal.vue";
import ReportModal from "@/Components/Modal/ReportModal.vue";
import TextInput from "@/Components/TextInput.vue";
import {Link, useForm} from "@inertiajs/vue3";
import AssignSensorModal from "@/Components/Modal/AssignSensorModal.vue";

defineProps({
    sensors: {
        type: Array,
    },
    createModalShow: {
        type: Boolean,
        default: false
    },
    deleteModalShow: {
        type: Boolean,
        default: false,
    },
    assignModalShow: {
        type: Boolean,
        default: false,
    },
    reportModalShow: {
        type: Boolean,
        default: false,
    },
    isCreateModal: {
        type: Boolean,
    },
    data: {
        type: Object,
    },
    unassign: {
        type: Object,
    },
    users: {
        type: Object,
    }
});

const searchForm = useForm({
    search: ''
});

</script>

<template>
    <div class="flex justify-between">
        <div>
            <PrimaryButton
                @click="() => {
                    isCreateModal = true;
                    data = undefined;
                    createModalShow = true;
                }"
                class="mr-3"
            >Add Sensor</PrimaryButton>

            <PrimaryButton
                @click="() => {
                    assignModalShow = true;
                }"
                class="mr-3"
            >Assign Sensor</PrimaryButton>

            <PrimaryButton
                @click="reportModalShow = true"
            >Generate Report</PrimaryButton>
        </div>
        <!--<div class="inline-flex">
            <TextInput
                class="px-4 py-0 mr-3"
                :model-value="searchForm.search"
                @update:modelValue="(v) => searchForm.search = v"
            />
            <Link :href="route('dashboard') + '?search=' + searchForm.search">
                <PrimaryButton>Search</PrimaryButton>
            </Link>
        </div>-->
    </div>

    <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-5 mt-5">
        <SensorCard
            v-for="sensor in sensors"
            :key="sensor.id"
            :header="sensor.name"
            :api-key="sensor.api_key"
            :description="sensor.description"
            :id="sensor.id"
            @update:sensorValue="(e) => {
                isCreateModal = false;
                data = e;
                createModalShow = true;
            }"
            @delete="(e) => {
                data = e;
                deleteModalShow = true;
            }"
        />
    </div>

    <SensorModal
        :is-create="isCreateModal"
        :create-modal-show="createModalShow"
        :data="data"
        @close="createModalShow = false"
    />
    <DeleteModal
        :delete-modal-show="deleteModalShow"
        :data="data"
        @close="deleteModalShow = false"
    />

    <AssignSensorModal
        :users="users"
        :unassign="unassign"
        :assign-modal-show="assignModalShow"
        @close="assignModalShow = false"
    />

    <ReportModal
        :report-modal-show="reportModalShow"
        @close="reportModalShow = false"
    />
</template>
