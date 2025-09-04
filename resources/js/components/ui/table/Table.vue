<script setup lang="ts">
import { Card, CardAction, CardContent, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Pagination, PaginationContent, PaginationFirst, PaginationLast, PaginationNext, PaginationPrevious, PaginationItem, PaginationEllipsis } from '@/components/ui/pagination';
import { computed, PropType, ref } from 'vue';
import { Input } from '@/components/ui/input';

export interface ColumnDefinition {
    key: string;
    label: string;
}

const props = defineProps({
    title: {
        type: String,
        required: false,
        default: '',
    },
    items: {
        type: Array as PropType<any[]>,
        required: true,
    },
    columns: {
        type: Array as PropType<ColumnDefinition[]>,
        required: true,
    },
    total: {
        type: Number,
        required: true,
    },
    itemsPerPage: {
        type: Number,
        required: true,
    },
    page: {
        type: Number,
        required: true,
    },
    defaultPage: {
        type: Number,
        required: false,
        default: 1,
    },
    rowKey: {
        type: String,
        required: false,
        default: 'id',
    },
});
const filters = ref<any>({
    search: '',
    status: null,
    date: null,
});

const emit = defineEmits<{
    (e: 'update:page', value: number): void;
    (e: 'search', value: string): void;
    (e: 'clearFilters'): void;
}>();

const currentPage = computed({
    get: () => props.page,
    set: (value: number) => emit('update:page', value),
});
</script>

<template>
    <div>
        <div class="flex items-center justify-between gap-4 mb-4 px-2">
            <h3 class="text-lg font-medium">{{ title }}</h3>
            <slot name="headerAction" />
        </div>
        <Card class="mb-4" v-if="$slots.filters && $slots.filters().length > 0">
            <CardHeader class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <CardTitle>Filters</CardTitle>
                    <div>
                        <slot name="filtersAction">
                            <button class="px-3 py-2 text-sm rounded-md border hover:bg-gray-50 dark:hover:bg-gray-800"
                                @click="emit('clearFilters')">
                                Clear Filters
                            </button>
                        </slot>
                    </div>
                </div>
                <div>
                    <slot name="filters">
                    </slot>
                </div>
            </CardHeader>
        </Card>
        <Card class="p-0">
            <CardContent class="p-0">
                <div class="overflow-x-auto rounded-md">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-800">
                            <tr>
                                <th v-for="column in columns" :key="column.key" scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ column.label }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="(row, index) in items" :key="(row as any)[rowKey] ?? index">
                                <td v-for="column in columns" :key="column.key"
                                    class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                    <slot :name="`cell-${column.key}`" :value="(row as any)[column.key]" :row="row"
                                        :index="index">
                                        {{ column.key === 'index' ? (index + 1 + (page - 1) * itemsPerPage) : (row as
                                            any)[column.key] }}
                                    </slot>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </CardContent>

            <CardFooter class="border-t pb-4 px-6">
                <Pagination :total="total" :sibling-count="2" v-model:page="currentPage" :items-per-page="itemsPerPage"
                    :default-page="defaultPage">
                    <PaginationContent v-slot="{ items }">
                        <PaginationFirst />
                        <PaginationPrevious />
                        <template v-for="(item, index) in items">
                            <PaginationItem v-if="item.type === 'page'" :key="index" :value="item.value"
                                :is-active="item.value === page">
                                {{ item.value }}
                            </PaginationItem>
                            <PaginationEllipsis v-else :key="item.type" :index="index" />
                        </template>
                        <PaginationNext />
                        <PaginationLast />
                    </PaginationContent>
                </Pagination>
            </CardFooter>
        </Card>
    </div>
</template>
