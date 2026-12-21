<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Mail, MailOpen } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import type { ContactMessage } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Inbox', href: '/inbox' }],
    },
});

defineProps<{
    messages: ContactMessage[];
    unreadCount: number;
}>();

function markAsRead(message: ContactMessage) {
    router.patch(`/inbox/${message.id}/read`, {}, { preserveScroll: true });
}

function formatDate(value: string) {
    return new Date(value).toLocaleString();
}
</script>

<template>
    <Head title="Inbox" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <Heading
            title="Inbox"
            :description="`Messages from your portfolio's contact form — ${unreadCount} unread.`"
        />

        <p
            v-if="messages.length === 0"
            class="rounded-xl border px-5 py-10 text-center text-sm text-muted-foreground"
        >
            No messages yet.
        </p>

        <ul v-else class="flex flex-col gap-3">
            <li
                v-for="message in messages"
                :key="message.id"
                class="rounded-xl border p-5"
                :class="
                    message.read_at
                        ? 'opacity-70'
                        : 'border-primary/40 bg-accent/40'
                "
            >
                <div
                    class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between"
                >
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <component
                                :is="message.read_at ? MailOpen : Mail"
                                class="size-4 shrink-0"
                            />
                            <span class="font-medium">{{ message.name }}</span>
                            <a
                                :href="`mailto:${message.email}`"
                                class="truncate text-sm text-muted-foreground underline"
                            >
                                {{ message.email }}
                            </a>
                            <span
                                v-if="!message.read_at"
                                class="rounded-full bg-primary px-2 py-0.5 text-xs text-primary-foreground"
                            >
                                New
                            </span>
                        </div>
                        <p v-if="message.subject" class="mt-1 font-medium">
                            {{ message.subject }}
                        </p>
                        <p class="mt-1 text-xs text-muted-foreground">
                            {{ formatDate(message.created_at) }}
                        </p>
                    </div>
                    <button
                        v-if="!message.read_at"
                        type="button"
                        class="inline-flex h-8 shrink-0 items-center rounded-md border px-3 text-sm hover:bg-accent"
                        @click="markAsRead(message)"
                    >
                        Mark as read
                    </button>
                </div>
                <p class="mt-3 text-sm whitespace-pre-line">
                    {{ message.message }}
                </p>
            </li>
        </ul>
    </div>
</template>
