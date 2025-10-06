<script setup>
import Modal from "@/Components/Modal.vue";
import SensorCard from "@/Components/SensorCard.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import {useForm} from "@inertiajs/vue3";
import { router } from '@inertiajs/vue3'
import {computed, onMounted, ref, watch} from "vue";
import TextInput from "@/Components/TextInput.vue";
import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";
import {faSearch} from "@fortawesome/free-solid-svg-icons";
import axios from "axios";

const props = defineProps({
    unassign: {
        type: Object
    },
    assignModalShow: {
        type: Boolean,
    },
    users: {
        type: Object,
    },
    selectedUser: {
        type: Number,
        default: 0
    }
});

const form = useForm({
    assign: [],
    user: 0
});

const emits = defineEmits(['close']);

let unassignProp = ref(props.unassign);
// let searchText = ref('');

// watch(searchText, (searchText, prev) => {
//     unassignSrc = props.unassign.filter((i) => {
//         return i.name.toLowerCase().includes(searchText.toLowerCase()) || i.description.toLowerCase().includes(searchText.toLowerCase())
//     });
// });

const assignUnassign = (id) => {
    const idx = form.assign.indexOf(id);
    if (idx === -1) {
        form.assign.push(id);
    } else {
        form.assign.splice(idx, 1);
    }
}

const assignAct = () => {
    form.post(route('sensor.assign'), {
        onSuccess: () => {
            form.reset();
            emits('close');

        }
    });
};

const getUnassignUser = async (userId) => {
    form.user = userId;
    await axios.get(`/api/user/${userId}/unassign`)
        .then((res) => unassignProp.value = res.data.data)
        .catch((err) => console.log(err))
}
</script>

<template>
    <Modal :show="assignModalShow" max-width="5xl" @close="emits('close')">
        <div class="p-5">
            <div class="border-b-2">
                <p class="font-bold text-lg">Assign Sensor</p>
            </div>

            <div class="mt-3">
                <label for="user-input">User</label>
                <select
                    id="user-input"
                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 shadow"
                    @change="(v) => getUnassignUser(v.target.value)"
                >
                    <option value="0">--Select User--</option>
                    <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name + " (" + user.email + ")" }}</option>
                </select>
            </div>
<!--            <div class="inline-flex mt-3">-->
<!--                <TextInput-->
<!--                    class="px-4 py-1 rounded-br-none rounded-tr-none"-->
<!--                    :model-value="searchText"-->
<!--                    @update:modelValue="(v) => searchText = v"-->
<!--                />-->
<!--                <div class="border border-gray-300 rounded-br-md rounded-tr-md px-2 grid content-center">-->
<!--                    <FontAwesomeIcon :icon="faSearch" :size="'xs'"/>-->
<!--                </div>-->
<!--            </div>-->



            <div class="mt-5">
                <label for="">Sensor</label>
                <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-5 ">
                    <SensorCard
                        v-for="sensor in unassignProp"
                        :key="sensor.id"
                        :header="sensor.name"
                        :description="sensor.description"
                        :id="sensor.id"
                        :with-action="false"
                        :selectable="true"
                        class="border-2"
                        @click="assignUnassign(sensor.id)"
                    />
                </div>
            </div>

            <div class="border-t-2 mt-5 text-end pt-2">
                <form @submit.prevent="assignAct">
                    <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Assign
                    </PrimaryButton>
                </form>
            </div>
        </div>
    </Modal>
</template>
