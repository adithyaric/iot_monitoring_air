<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/SubLayout/AdminLayout.vue";
import UserLayout from "@/Layouts/SubLayout/UserLayout.vue";

const props = defineProps({
    role: {
        type: String,
    },
    sensors: {
        type: Array,
    },
    unassign: {
        type: Object,
    },
    data: {
        type: Object,
    },
    users: {
        type: Object,
    }
});

</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="py-8">
            <div class="mx-auto px-4 sm:px-4 lg:px-8">
                <div v-if="role === 'admin'">
                    <AdminLayout :users="users" :unassign="unassign" :sensors="sensors"/>
                </div>
                <div v-else>
                    <UserLayout :data="data"/>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
