<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { CreateBox, FieldDefinition } from '@/components/ui/createbox';

const props = defineProps({
    level: Object,
});

const form = useForm({
    name: props?.level?.name,
    level: props?.level?.level,
    min_points: props?.level?.min_points,
    max_points: props?.level?.max_points,
    reward_range_min: props?.level?.reward_range_min,
    reward_range_max: props?.level?.reward_range_max,
    referral_point: props?.level?.referral_point,
});
const fields: FieldDefinition[] = [
    { key: 'name', label: 'Name', type: 'text' }, // col 1
    { key: 'level', label: 'Level', type: 'number' }, // col 2
    { key: 'min_points', label: 'Min Points', type: 'number' },
    { key: 'max_points', label: 'Max Points', type: 'number' },
    { key: 'reward_range_min', label: 'Reward Range Min', type: 'number' },
    { key: 'reward_range_max', label: 'Reward Range Max', type: 'number' },
    { key: 'referral_point', label: 'Referral Point', type: 'number', colSpan: 2 },
]

const submit = () => {
    form.put(route('levels.update', props?.level?.id));
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[{ title: 'Home', href: route('home') }, { title: 'Levels', href: route('levels.index') }, { title: 'Edit', href: route('levels.edit', props?.level?.id) }]">

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <CreateBox title="Edit Level" submit-label="Update" :fields="fields" :form="form"
                    grid-class="grid grid-cols-2 gap-6" @submit="submit" />
            </div>
        </div>
    </AppLayout>
</template>
