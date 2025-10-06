<script setup>
import Modal from "@/Components/Modal.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import {useForm} from "@inertiajs/vue3";
import DateInput from "@/Components/DateInput.vue";

defineProps({
    reportModalShow: {
        type: Boolean,
    }
});

const emits = defineEmits(['close']);
const form = useForm({
    start: '',
    end: ''
});

const generate = () => {
    if (form.start !== '') form.start = ((new Date(form.start + ' 00:00:00')).getTime()/1000).toString();
    if (form.end !== '') form.end = ((new Date(form.end + ' 23:59:59')).getTime()/1000).toString();
    let url = route('sensor.report') + '?start=' + form.start + '&end=' + form.end;
    window.open(url, '_top');
};
</script>

<template>
    <Modal :show="reportModalShow" max-width="md" @close="emits('close')">
        <div class="px-5 py-3">
            <form @submit.prevent="generate">
                <div class="border-b-2">
                    <p class="font-bold text-lg">Generate Report</p>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <InputLabel>Start Date</InputLabel>
                        <DateInput
                            :model-value="form.start"
                            @update:modelValue="(v) => { form.start = v }"
                            class="w-full"
                            :is-required="true"
                        />
                    </div>
                    <div>
                        <InputLabel>End Date</InputLabel>
                        <DateInput
                            :model-value="form.end"
                            @update:modelValue="(v) => { form.end = v }"
                            class="w-full"
                            :is-required="true"
                        />
                    </div>
                </div>
                <div class="border-t-2 mt-4 text-end pt-2">
                    <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Generate
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </Modal>
</template>
