<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ExternalLink, Pencil, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import ProjectForm from '@/components/ProjectForm.vue';
import type { Project } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Manage Projects', href: '/projects' }],
    },
});

defineProps<{
    projects: Project[];
}>();

const editing = ref<Project | null>(null);
const confirmingDeleteId = ref<number | null>(null);

function edit(project: Project) {
    editing.value = project;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function destroy(project: Project) {
    confirmingDeleteId.value = null;

    router.delete(`/projects/${project.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (editing.value?.id === project.id) {
                editing.value = null;
            }
        },
    });
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <Heading
            title="Manage Projects"
            description="Add, edit, and delete the projects shown on your public portfolio."
        />

        <div class="grid gap-6 lg:grid-cols-[minmax(0,380px)_minmax(0,1fr)]">
            <!-- Form -->
            <section class="h-fit rounded-xl border p-5">
                <h2 class="mb-4 text-base font-semibold">
                    {{
                        editing ? `Edit: ${editing.title}` : 'Add a new project'
                    }}
                </h2>
                <ProjectForm
                    :project="editing"
                    @saved="editing = null"
                    @cancel="editing = null"
                />
            </section>

            <!-- List -->
            <section class="min-w-0 rounded-xl border">
                <div
                    class="flex items-center justify-between border-b px-5 py-3"
                >
                    <h2 class="text-base font-semibold">
                        Saved projects ({{ projects.length }})
                    </h2>
                    <a
                        href="/#projects"
                        target="_blank"
                        class="inline-flex items-center gap-1 text-sm text-muted-foreground hover:underline"
                    >
                        View portfolio <ExternalLink class="size-3.5" />
                    </a>
                </div>

                <p
                    v-if="projects.length === 0"
                    class="px-5 py-10 text-center text-sm text-muted-foreground"
                >
                    No projects yet. Add your first one with the form.
                </p>

                <ul v-else class="divide-y">
                    <li
                        v-for="project in projects"
                        :key="project.id"
                        class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-start"
                        :class="{ 'bg-accent/50': editing?.id === project.id }"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-medium">{{ project.title }}</h3>
                                <span
                                    v-if="project.category"
                                    class="rounded-full border px-2 py-0.5 text-xs text-muted-foreground"
                                >
                                    {{ project.category }}
                                </span>
                            </div>
                            <p
                                v-if="project.description"
                                class="mt-1 line-clamp-2 text-sm text-muted-foreground"
                            >
                                {{ project.description }}
                            </p>
                            <a
                                v-if="project.project_url"
                                :href="project.project_url"
                                target="_blank"
                                rel="noopener"
                                class="mt-1 block truncate text-xs text-muted-foreground underline"
                            >
                                {{ project.project_url }}
                            </a>
                        </div>
                        <div
                            v-if="confirmingDeleteId === project.id"
                            class="flex shrink-0 flex-wrap items-center gap-2"
                        >
                            <span class="text-sm text-destructive">Delete this project?</span>
                            <button
                                type="button"
                                class="inline-flex h-8 items-center rounded-md bg-destructive px-3 text-sm text-white hover:bg-destructive/90"
                                @click="destroy(project)"
                            >
                                Yes, delete
                            </button>
                            <button
                                type="button"
                                class="inline-flex h-8 items-center rounded-md border px-3 text-sm hover:bg-accent"
                                @click="confirmingDeleteId = null"
                            >
                                Cancel
                            </button>
                        </div>
                        <div v-else class="flex shrink-0 gap-2">
                            <button
                                type="button"
                                class="inline-flex h-8 items-center gap-1.5 rounded-md border px-3 text-sm hover:bg-accent"
                                @click="edit(project)"
                            >
                                <Pencil class="size-3.5" /> Edit
                            </button>
                            <button
                                type="button"
                                class="inline-flex h-8 items-center gap-1.5 rounded-md border border-destructive/40 px-3 text-sm text-destructive hover:bg-destructive/10"
                                @click="confirmingDeleteId = project.id"
                            >
                                <Trash2 class="size-3.5" /> Delete
                            </button>
                        </div>
                    </li>
                </ul>
            </section>
        </div>
    </div>
</template>
