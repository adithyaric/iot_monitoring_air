<script setup>
import PrimaryButton from "@/Components/PrimaryButton.vue";
import ChartCard from "@/Components/ChartCard.vue";
import ReportModal from "@/Components/Modal/ReportModal.vue";
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const props = defineProps({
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

const showingNavigationDropdown = ref(false);
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white border-b border-gray-100">
            <!-- Primary Navigation Menu -->
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-center h-16 items-center">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <Link :href="route('welcome')">
                            <ApplicationLogo
                                class="block h-9 w-auto fill-current text-gray-800"
                            />
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content (Welcome View) -->
        <main class="container mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div class="flex justify-between mb-6">
                <!--<div>-->
                <!--    <PrimaryButton @click="reportModalShow = true">Generate Report</PrimaryButton>-->
                <!--</div>-->
                <!-- Search bar bisa diaktifkan jika diperlukan -->
                <!--<div class="inline-flex">
                    <TextInput
                        class="px-4 py-0 mr-3"
                        :model-value="searchForm.search"
                        @update:modelValue="(v) => searchForm.search = v"
                    />
                    <Link :href="route('welcome') + '?search=' + searchForm.search">
                        <PrimaryButton>Search</PrimaryButton>
                    </Link>
                </div>-->
            </div>

            <div class="grid xl:grid-cols-3 grid-cols-1 gap-5">
                <ChartCard v-for="d in data" :key="d.id" :chart-data="d.data" :title="d.name" :id="d.id"/>
            </div>

            <ReportModal
                :report-modal-show="reportModalShow"
                @close="reportModalShow = false"
            />
        </main>
    </div>
</template>
