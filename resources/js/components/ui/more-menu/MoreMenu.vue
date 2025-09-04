<script setup lang="ts">
import { defineProps } from 'vue'
import { DropdownMenu, DropdownMenuTrigger, DropdownMenuContent, DropdownMenuItem, DropdownMenuSeparator } from '@/components/ui/dropdown-menu';
import { MoreVertical } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';

type MenuItem = {
    label: string;
    icon?: any;
    disabled?: boolean;
    separator?: boolean;
    variant?: 'default' | 'destructive';
    action: () => void;
}

interface Props {
    items: MenuItem[];
    align?: 'start' | 'center' | 'end';
    side?: 'top' | 'right' | 'bottom' | 'left';
    size?: 'sm' | 'md' | 'lg';
    triggerVariant?: 'ghost' | 'outline' | 'secondary';
}

const props = withDefaults(defineProps<Props>(), {
    align: 'end',
    side: 'bottom',
    size: 'md',
    triggerVariant: 'ghost'
})
</script>

<template>
    <div class="text-right text-sm font-medium">
        <DropdownMenu>
            <DropdownMenuTrigger as-child>
                <Button :variant="triggerVariant" :size="size === 'md' ? 'default' : size"
                    class="h-auto p-2 rounded-full transition-all duration-200 hover:bg-muted/80 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 cursor-pointer"
                    aria-label="More options">
                    <MoreVertical :class="{
                        'w-4 h-4': size === 'sm',
                        'w-5 h-5': size === 'md',
                        'w-6 h-6': size === 'lg'
                    }" />
                </Button>
            </DropdownMenuTrigger>

            <DropdownMenuContent :align="align" :side="side"
                class="w-40 p-1 bg-popover border border-border shadow-lg rounded-lg animate-in fade-in-0 zoom-in-95"
                :sideOffset="8">
                <template v-for="(item, index) in items" :key="`${item.label}-${index}`">
                    <DropdownMenuSeparator v-if="item.separator && index > 0" class="my-1 bg-border" />

                    <DropdownMenuItem :disabled="item.disabled" @click="item.action" :class="[
                        'flex items-center gap-3 px-3 py-2.5 text-sm rounded-md cursor-pointer transition-all duration-150',
                        'hover:bg-accent hover:text-accent-foreground',
                        'focus:bg-accent focus:text-accent-foreground focus:outline-none',
                        'active:scale-95',
                        {
                            'text-destructive hover:bg-destructive/10 hover:text-destructive focus:bg-destructive/10 focus:text-destructive': item.variant === 'destructive',
                            'opacity-50 cursor-not-allowed hover:bg-transparent': item.disabled
                        }
                    ]">
                        <component :is="item.icon" v-if="item.icon" class="w-4 h-4 shrink-0" :class="{
                            'text-destructive': item.variant === 'destructive' && !item.disabled
                        }" />
                        <span class="truncate">{{ item.label }}</span>
                    </DropdownMenuItem>
                </template>
            </DropdownMenuContent>
        </DropdownMenu>
    </div>
</template>
