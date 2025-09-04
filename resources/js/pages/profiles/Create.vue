<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { CreateBox } from '@/components/ui/createbox';
import type { FieldDefinition } from '@/components/ui/createbox'
import * as profileroutes from '@/routes/profiles';
import { dashboard } from '@/routes';

const form = useForm({
    name: '',
    profile_path: '',
    status: 'active',
    additional_data: '',
});

const fields: FieldDefinition[] = [
    { key: 'name', label: 'Name', type: 'text' }, // col 1
    { key: 'profile_path', label: 'Profile Path', type: 'text' },
    {
        key: 'status', label: 'Status', type: 'select', options: [
            { label: 'Active', value: 'active' },
            { label: 'Inactive', value: 'inactive' },
        ]
    },
]

const submit = () => {
    form.post(profileroutes.store().url);
};
</script>
<template>
    <AppLayout
        :breadcrumbs="[{ title: 'Dashboard', href: dashboard().url }, { title: 'Profiles', href: profileroutes.index().url }, { title: 'Create', href: profileroutes.create().url }]">
        <div class="py-12">

            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <CreateBox title="Create Profile" submit-label="Create" :fields="fields" :form="form"
                    grid-class="grid grid-cols-2 gap-6" @submit="submit" />
            </div>
        </div>
    </AppLayout>
</template>
