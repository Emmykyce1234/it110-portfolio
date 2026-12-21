<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { FolderKanban, Inbox, ShieldAlert } from '@lucide/vue';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

defineProps<{
    stats: { projects: number; messages: number; unread: number };
    latestProjects: { id: number; title: string; category: string | null }[];
}>();

const page = usePage();
const isOwner = computed(() => Boolean(page.props.auth?.isOwner));
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <Heading
            :title="`Welcome, ${page.props.auth.user.name}`"
            description="Your portfolio at a glance."
        />

        <div
            v-if="!isOwner"
            class="flex items-start gap-3 rounded-xl border border-destructive/40 p-5"
        >
            <ShieldAlert class="mt-0.5 size-5 shrink-0 text-destructive" />
            <div>
                <p class="font-medium">You are signed in as a visitor.</p>
                <p class="text-sm text-muted-foreground">
                    Only the portfolio owner can manage projects and read
                    messages.
                    <a href="/" class="underline">Back to the portfolio</a>
                </p>
            </div>
        </div>

        <template v-else>
            <div class="grid gap-4 sm:grid-cols-3">
                <Link
                    href="/projects"
                    class="rounded-xl border p-5 transition hover:bg-accent"
                >
                    <FolderKanban class="mb-3 size-5" />
                    <p class="text-3xl font-semibold">{{ stats.projects }}</p>
                    <p class="text-sm text-muted-foreground">Projects</p>
                </Link>
                <Link
                    href="/inbox"
                    class="rounded-xl border p-5 transition hover:bg-accent"
                >
                    <Inbox class="mb-3 size-5" />
                    <p class="text-3xl font-semibold">{{ stats.unread }}</p>
                    <p class="text-sm text-muted-foreground">Unread messages</p>
                </Link>
                <a
                    href="/"
                    target="_blank"
                    class="rounded-xl border p-5 transition hover:bg-accent"
                >
                    <p class="mb-3 text-sm text-muted-foreground">
                        Public site
                    </p>
                    <p class="font-semibold">View my portfolio →</p>
                </a>
            </div>

            <section class="rounded-xl border">
                <h2 class="border-b px-5 py-3 font-semibold">
                    Latest projects
                </h2>
                <ul class="divide-y">
                    <li
                        v-for="project in latestProjects"
                        :key="project.id"
                        class="flex items-center justify-between gap-3 px-5 py-3 text-sm"
                    >
                        <span class="truncate">{{ project.title }}</span>
                        <span class="shrink-0 text-muted-foreground">{{
                            project.category
                        }}</span>
                    </li>
                    <li
                        v-if="latestProjects.length === 0"
                        class="px-5 py-3 text-sm text-muted-foreground"
                    >
                        No projects yet.
                    </li>
                </ul>
            </section>
        </template>
    </div>
</template>
