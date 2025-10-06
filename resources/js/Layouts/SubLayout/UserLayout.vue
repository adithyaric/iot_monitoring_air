<script setup>
import PrimaryButton from "@/Components/PrimaryButton.vue";
import AssignSensorModal from "@/Components/Modal/AssignSensorModal.vue";
import ChartCard from "@/Components/ChartCard.vue";
import ReportModal from "@/Components/Modal/ReportModal.vue";
import TextInput from "@/Components/TextInput.vue";
import {Link, useForm} from '@inertiajs/vue3'

const props = defineProps({
    unassign: {
        type: Object,
    },
    // assignModalShow: {
    //     type: Boolean,
    //     default: false,
    // },
    reportModalShow: {
        type: Boolean,
        default: false,
    },
    data: {
        type: Object,
    },
});

const searchForm = useForm({
    search: ''
});

</script>

<template>
    <div class="flex justify-between">
        <div>
<!--            <PrimaryButton class="mr-3" @click="() => {-->
<!--                assignModalShow = true;-->
<!--            }">Select Sensor</PrimaryButton>-->
            <PrimaryButton @click="reportModalShow = true">Generate Report</PrimaryButton>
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

    <div class="grid xl:grid-cols-3 grid-cols-1 gap-5 mt-5">
        <ChartCard v-for="d in data" :key="d.id" :chart-data="d.data" :title="d.name" :id="d.id"/>
    </div>

<!--    <AssignSensorModal-->
<!--        :unassign="unassign"-->
<!--        :assign-modal-show="assignModalShow"-->
<!--        @close="assignModalShow = false"-->
<!--    />-->

    <ReportModal
        :report-modal-show="reportModalShow"
        @close="reportModalShow = false"
    />
</template>
