<script setup lang="ts">
defineProps<{
    name: string;
    role: string;
    intro: string;
    photo: string;
}>();
</script>

<template>
    <section id="home" class="main-container">
        <img :src="photo" alt="Profile picture" class="main-image" />
        <div class="main-content">
            <h1>{{ name }}</h1>
            <h2>{{ role }}</h2>
            <p>{{ intro }}</p>
            <a href="#about" class="main-btn">Learn More About Me</a>
        </div>
    </section>
</template>
