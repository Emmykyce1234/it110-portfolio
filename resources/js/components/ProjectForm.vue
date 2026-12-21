<script setup lang="ts">
import { reset } from '@formkit/core';
import type { FormKitNode } from '@formkit/core';
import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import type { Project } from '@/types';

const props = defineProps<{
    // When a project is passed in, the form edits it; otherwise it adds a new one.
    project: Project | null;
}>();

const emit = defineEmits<{
    saved: [];
    cancel: [];
}>();

const isEditing = computed(() => props.project !== null);
const saving = ref(false);

const initialValues = computed(() => ({
    title: props.project?.title ?? '',
    description: props.project?.description ?? '',
    category: props.project?.category ?? '',
    project_url: props.project?.project_url ?? '',
    image_url: props.project?.image_url ?? '',
}));

const categories = [
    'Web App',
    'HTML & CSS',
    'JavaScript',
    'Vue',
    'Laravel',
    'Database',
    'Design',
    'Other',
];

function submit(data: Record<string, string>, node: FormKitNode) {
    saving.value = true;

    const options = {
        preserveScroll: true,
        // Show Laravel Form Request errors under the matching FormKit inputs.
        onError: (errors: Record<string, string>) => node.setErrors([], errors),
        onSuccess: () => {
            reset('project-form');
            emit('saved');
        },
        onFinish: () => {
            saving.value = false;
        },
    };

    if (props.project) {
        router.put(`/projects/${props.project.id}`, data, options);
    } else {
        router.post('/projects', data, options);
    }
}
</script>

<template>
    <FormKit
        id="project-form"
        :key="project?.id ?? 'new'"
        type="form"
        :value="initialValues"
        :actions="false"
        :incomplete-message="false"
        @submit="submit"
    >
        <FormKit
            type="text"
            name="title"
            label="Title"
            placeholder="e.g. Quizaro: Quiz Application"
            validation="required|length:0,120"
            :validation-messages="{ required: 'Please enter a project title.' }"
        />
        <FormKit
            type="textarea"
            name="description"
            label="Description"
            placeholder="What does this project do?"
            rows="4"
            validation="length:0,1000"
        />
        <FormKit
            type="select"
            name="category"
            label="Category"
            placeholder="Choose a category"
            :options="categories"
        />
        <FormKit
            type="text"
            name="project_url"
            label="Project URL"
            placeholder="https://github.com/…"
            help="Link to the live site, repository, or a screenshot."
        />
        <FormKit
            type="text"
            name="image_url"
            label="Image URL (optional)"
            placeholder="/images/quiz-app.png"
            help="Shown as the card picture on the public portfolio."
        />

        <div class="flex flex-wrap gap-2 pt-2">
            <button
                type="submit"
                class="inline-flex h-9 items-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:opacity-50"
                :disabled="saving"
            >
                {{
                    saving
                        ? 'Saving…'
                        : isEditing
                          ? 'Update Project'
                          : 'Add Project'
                }}
            </button>
            <button
                v-if="isEditing"
                type="button"
                class="inline-flex h-9 items-center rounded-md border px-4 text-sm font-medium hover:bg-accent"
                @click="emit('cancel')"
            >
                Cancel
            </button>
        </div>
    </FormKit>
</template>
