<script setup lang="ts">
import { ref, computed } from 'vue';

interface PreviewFile extends File {
    preview?: string;
}

interface Props {
    multiple?: boolean;
    accept?: string;
    existingImages?: [];
}

const props = withDefaults(defineProps<Props>(), {
    multiple: true,
    accept: 'image/*',
    existingImages: () => [],
});

const emit = defineEmits<{
    filesChanged: [files: File[]];
    existingImageRemoved: [index: number];
}>();

const previewFiles = ref<PreviewFile[]>([]);

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const files = Array.from(target.files || []);

    files.forEach(file => {
        const previewFile = file as PreviewFile;

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewFile.preview = e.target?.result as string;
            };
            reader.readAsDataURL(file);
        }

        previewFiles.value.push(previewFile);
    });

    emit('filesChanged', previewFiles.value);
};

const removeFile = (index: number) => {
    previewFiles.value.splice(index, 1);
    emit('filesChanged', previewFiles.value);
};

const removeExistingImage = (index: number) => {
    emit('existingImageRemoved', index);
};

const formatFileSize = (bytes: number): string => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-center w-full">
            <label for="file-upload"
                class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50  dark:bg-black hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-400 dark:hover:bg-gray-900">
                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                    <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-300" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                    </svg>
                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-300">
                        <span class="font-semibold">Click to upload</span> or drag and drop
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-300">
                        PNG, JPG, GIF up to 2MB ({{ multiple ? 'Multiple files allowed' : 'Single file only' }})
                    </p>
                </div>
                <input id="file-upload" type="file" class="hidden" :multiple="multiple" :accept="accept"
                    @change="handleFileSelect" />
            </label>
        </div>

        <!-- Preview uploaded files -->
        <div v-if="previewFiles.length > 0" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <div v-for="(file, index) in previewFiles" :key="index" class="relative group">
                <div class="aspect-square rounded-lg overflow-hidden bg-gray-100 dark:bg-black">
                    <img v-if="file.type?.startsWith('image/')" :src="file.preview" :alt="file.name"
                        class="w-full h-full object-cover" />
                    <div v-else class="flex items-center justify-center h-full">
                        <svg class="w-12 h-12 text-gray-400 dark:text-gray-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
                <button @click="removeFile(index)"
                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                    ×
                </button>
                <p class="text-xs text-gray-600 dark:text-gray-300 mt-1 truncate">{{ file.name }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-300">{{ formatFileSize(file.size) }}</p>
            </div>
        </div>

        <!-- Display existing images if provided -->
        <div v-if="existingImages && existingImages.length > 0" class="space-y-2">
            <h4 class="text-sm font-medium text-gray-700 dark:text-white">Existing Images</h4>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <div v-for="(image, index) in existingImages" :key="index" class="relative group">
                    <div class="aspect-square rounded-lg overflow-hidden bg-gray-100 dark:bg-black">
                        <img :src="image.url" :alt="image.original_name" class="w-full h-full object-cover" />
                    </div>
                    <button @click="removeExistingImage(index)"
                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                        ×
                    </button>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-1 truncate">{{ image.original_name }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-300">{{ formatFileSize(image.size) }}</p>
                </div>
            </div>
        </div>
    </div>
</template>
