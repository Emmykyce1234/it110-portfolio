<script setup lang="ts">
defineProps<{ name: string }>();
const year = new Date().getFullYear();
</script>

<template>
    <footer class="footer">
        <p>&copy; {{ year }} {{ name }}. All rights reserved.</p>
        <a href="#home">Back to top</a>
    </footer>
</template>
