<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';

import { Link, router } from '@inertiajs/vue3';
import { Table } from '@/components/ui/table';
import { ref, watch, PropType, onMounted } from 'vue';
import type { ProfileResponse } from '@/types/profile';
import moment from 'moment';
import { debounce } from 'lodash';
import { getParams } from '@/lib/utils';
import { PencilIcon, TrashIcon } from 'lucide-vue-next';
import { MoreMenu } from '@/components/ui/more-menu';
import * as profileroutes from '@/routes/profiles';
import { dashboard } from '@/routes';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';

const props = defineProps({
    profiles: {
        type: Object as PropType<ProfileResponse>,
        required: true,
    },
});

const deleteProfile = (id: number) => {
    if (confirm('Are you sure you want to delete this profile?')) {
        router.delete(profileroutes.destroy({ profile: id }).url);
    }
};
const filters = ref<{
    page: number;
    search: string | number;
    filters: {
        status: string | number | null;
    };
}>({
    page: props.profiles.current_page,
    search: '',
    filters: {
        status: "null",
    },
});

watch(
    filters,
    debounce(() => {
        const params = getParams(filters.value);
        router.get(profileroutes.index(), params, {
            preserveState: true,
            replace: true,
        });
    }, 350),
    { deep: true }
)

const onClearFilters = () => {
    filters.value.search = '';
    filters.value.page = 1;
    filters.value.filters.status = 'null';
}
//on mount
onMounted(() => {
    const params = getParams(filters.value);
    router.get(profileroutes.index(), params, {
        preserveState: true,
        replace: true,
    });
})
const editProfile = (id: number) => {
    router.get(profileroutes.edit({ profile: id }).url);
}
</script>
<template>
    <AppLayout
        :breadcrumbs="[{ title: 'Dashboard', href: dashboard().url }, { title: 'Profiles', href: profileroutes.index().url }]">
        <div class="py-12">
            <div class="sm:px-6 lg:px-8">
                <Table title="Profiles" :items="profiles.data as any[]" :columns="[
                    { key: 'index', label: '#' },
                    { key: 'name', label: 'Name' },
                    { key: 'profile_path', label: 'Profile Path' },
                    { key: 'status', label: 'Status' },
                    { key: 'created_at', label: 'Created At' },
                    { key: 'actions', label: '' },
                ]" :total="profiles.total" :items-per-page="profiles.per_page" v-model:page="filters.page"
                    :default-page="profiles.current_page" @clear-filters="onClearFilters">
                    <template #filters>
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                            <div class="md:col-span-3">
                                <Input v-model="filters.search" placeholder="Search..." />
                            </div>
                            <div class="md:col-span-1">
                                <Select v-model="filters.filters.status">
                                    <SelectTrigger class="w-[180px]">
                                        <SelectValue placeholder="Select Status" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="null">
                                            All
                                        </SelectItem>
                                        <SelectItem value="1">
                                            Active
                                        </SelectItem>
                                        <SelectItem value="0">
                                            Inactive
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>
                    </template>
                    <template #headerAction>
                        <Link :href="profileroutes.create().url" class="px-4 py-2 bg-blue-500 text-white rounded-md">
                        Create
                        Profile</Link>
                    </template>

                    <template #cell-created_at="{ value }">
                        {{ moment(value as string).format('DD/MM/YYYY HH:mm:ss') }}
                    </template>

                    <template #cell-actions="{ row }">
                        <MoreMenu :items="[
                            { label: 'Edit', icon: PencilIcon, action: () => editProfile(row.id) },
                            { label: 'Delete', icon: TrashIcon, separator: true, variant: 'destructive', action: () => deleteProfile(row.id) },
                        ]" />
                    </template>
                </Table>
            </div>
        </div>
    </AppLayout>
</template>
