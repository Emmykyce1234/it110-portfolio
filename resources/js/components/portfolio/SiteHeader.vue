<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const links = [
    { href: '#home', label: 'Home' },
    { href: '#about', label: 'About' },
    { href: '#skills', label: 'Skills' },
    { href: '#projects', label: 'Projects' },
    { href: '#experience', label: 'Experience' },
    { href: '#contact', label: 'Contact' },
];
</script>

<template>
    <header class="site-header">
        <a class="brand" href="#home">JT</a>
        <nav class="navigation">
            <a v-for="link in links" :key="link.href" :href="link.href">
                {{ link.label }}
            </a>
            <Link v-if="user" href="/dashboard" class="nav-cta">Dashboard</Link>
            <Link v-else href="/login" class="nav-cta">Sign in</Link>
        </nav>
    </header>
</template>
