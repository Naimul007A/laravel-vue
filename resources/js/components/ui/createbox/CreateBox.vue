<script setup lang="ts">
import { computed, useSlots } from 'vue'
import { Card, CardContent, CardHeader, CardTitle, CardAction } from '@/components/ui/card'
import Button from '@/components/ui/button/Button.vue'
import { Input } from '@/components/ui/input'
import { Textarea } from '@/components/ui/textarea'
import { FileUpload } from '@/components/ui/file-upload'
import type { CreateBoxProps } from '@/components/ui/createbox'
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"
import {
    FormControl,
    FormDescription,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from "@/components/ui/form"

const props = withDefaults(defineProps<CreateBoxProps>(), {
    title: '',
    submitLabel: 'Submit',
    cardClass: 'shadow-xl',
    gridClass: 'grid grid-cols-1 gap-6',
    fullWidth: false, // if true, the form will be full width
})

const emit = defineEmits<{
    (e: 'submit'): void
    (e: 'files-changed', file: File[]): void
}>()

const slots = useSlots()
const hasDefaultSlot = computed(() => !!slots.default)
const onSubmit = () => emit('submit')

const getError = (key: string) => {
    const formErrors = (props.form as any)?.errors ?? {}
    return (props.errors ?? formErrors)?.[key]
}
</script>

<template>
    <Card :class="cardClass">
        <CardHeader v-if="title || slots.headerAction" class="border-b">
            <CardTitle>{{ title }}</CardTitle>
            <CardAction>
                <slot name="headerAction" />
            </CardAction>
        </CardHeader>
        <CardContent>
            <form @submit.prevent="onSubmit">
                <template v-if="hasDefaultSlot">
                    <slot />
                </template>
                <template v-else>
                    <div :class="gridClass">
                        <div v-for="field in (fields || [])" :key="field.key" :class="field.wrapperClass"
                            :style="field.colSpan ? { gridColumn: `span ${field.colSpan} / span ${field.colSpan}` } : undefined">
                            <FormField v-slot="{ field: componentField }" :name="field.key">
                                <FormItem>
                                    <FormLabel v-if="field.label">{{ field.label }}</FormLabel>

                                    <slot :name="`field-${field.key}`" :field="field" :form="form"
                                        :component-field="componentField">
                                        <template v-if="(field.type ?? 'text') === 'textarea'">
                                            <FormControl>
                                                <Textarea :id="field.key" class="mt-1 block w-full"
                                                    v-bind="{ ...(field.props || {}), modelValue: (form as any)?.[field.key], 'onUpdate:modelValue': (value: any) => ((form as any)[field.key] = value) }"
                                                    :required="field.required" />
                                            </FormControl>
                                        </template>

                                        <template v-else-if="field.type === 'select'">
                                            <Select
                                                v-bind="{ ...(field.props || {}), modelValue: (form as any)?.[field.key], 'onUpdate:modelValue': (value: any) => ((form as any)[field.key] = value) }"
                                                :id="field.key" class="mt-1 block w-full" :required="field.required">
                                                <FormControl>
                                                    <SelectTrigger class="w-full">
                                                        <SelectValue :placeholder="field.label" class="mt-2" />
                                                    </SelectTrigger>
                                                </FormControl>
                                                <SelectContent class="mt-2">
                                                    <SelectGroup>
                                                        <SelectItem v-for="opt in (field.options || [])"
                                                            :key="String(opt.value)" :value="opt.value as any">
                                                            {{ opt.label }}
                                                        </SelectItem>
                                                    </SelectGroup>
                                                </SelectContent>
                                            </Select>
                                        </template>

                                        <template v-else-if="field.type === 'checkbox'">
                                            <FormControl>
                                                <input type="checkbox" :id="field.key" class="mt-1"
                                                    :checked="(form as any)?.[field.key]"
                                                    @change="(e: any) => ((form as any)[field.key] = !!e?.target?.checked)"
                                                    v-bind="{ ...(field.props || {}) }" :required="field.required" />
                                            </FormControl>
                                        </template>
                                        <template v-else-if="field.type === 'file'">
                                            <FormControl>
                                                <FileUpload :id="field.key" :multiple="field.multiple"
                                                    :required="field.required"
                                                    @filesChanged="$emit('files-changed', $event)" />
                                            </FormControl>
                                        </template>

                                        <template v-else>
                                            <FormControl>
                                                <Input :id="field.key" :type="field.type ?? 'text'"
                                                    class="mt-1 block w-full"
                                                    v-bind="{ ...(field.props || {}), modelValue: (form as any)?.[field.key], 'onUpdate:modelValue': (value: any) => ((form as any)[field.key] = value) }"
                                                    :required="field.required" />
                                            </FormControl>
                                        </template>
                                    </slot>

                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <p v-if="getError(field.key)" class="mt-1 text-sm text-red-600 dark:text-red-400">
                                {{ getError(field.key) }}
                            </p>
                        </div>
                    </div>
                </template>

                <div class="mt-6">
                    <slot name="footer">
                        <Button type="submit" :disabled="(form as any)?.processing" class="cursor-pointer"
                            variant="default">{{
                                submitLabel }}</Button>
                    </slot>
                </div>
            </form>
        </CardContent>
    </Card>

</template>
