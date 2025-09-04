<script setup lang="ts">
import { SidebarMenu, SidebarMenuButton, SidebarMenuItem, SidebarMenuSub, SidebarMenuSubButton, SidebarMenuSubItem } from '@/components/ui/sidebar';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import { Link } from '@inertiajs/vue3';
import { ChevronRight } from 'lucide-vue-next';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { getBasePath } from '@/lib/utils';

const page = usePage();

interface SubMenuItem {
    title: string;
    href: string;
}

interface Props {
    title: string;
    icon?: any;
    subItems: SubMenuItem[];
    defaultOpen?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    defaultOpen: false
});

// Check if any of the subitems is active
const isAnySubItemActive = computed(() => {
    if (!props.subItems || props.subItems.length === 0) return false;

    const currentUrl = page.url;
    return props.subItems.some(item => currentUrl.startsWith(item.href));
});

// If any subitem is active, the menu should be open by default
const effectiveDefaultOpen = computed(() => {
    return props.defaultOpen || isAnySubItemActive.value;
});


</script>

<template>
    <SidebarMenu>
        <Collapsible :defaultOpen="effectiveDefaultOpen" class="group/collapsible px-2" v-slot="{ open }">
            <SidebarMenuItem>
                <CollapsibleTrigger asChild>
                    <SidebarMenuButton>
                        <component :is="icon" v-if="icon" />
                        <span>{{ title }}</span>
                        <ChevronRight class="ml-auto h-4 w-4 transition-transform duration-200"
                            :class="{ 'rotate-90': open }" />
                    </SidebarMenuButton>
                </CollapsibleTrigger>
                <CollapsibleContent>
                    <SidebarMenuSub>
                        <SidebarMenuSubItem v-for="item in subItems" :key="item.href">
                            <SidebarMenuSubButton as-child
                                :is-active="getBasePath(page.url) === getBasePath(item.href)">
                                <Link :href="item.href">
                                <span>{{ item.title }}</span>
                                </Link>
                            </SidebarMenuSubButton>
                        </SidebarMenuSubItem>
                    </SidebarMenuSub>
                </CollapsibleContent>
            </SidebarMenuItem>
        </Collapsible>
    </SidebarMenu>
</template>
