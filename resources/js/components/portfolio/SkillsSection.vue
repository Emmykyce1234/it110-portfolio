<script setup lang="ts">
defineProps<{
    skills: { name: string; description: string }[];
}>();
</script>

<template>
    <section id="skills" class="skills-container">
        <div class="skill-intro">
            <h1>My Skills</h1>
            <p>Here are some skills I am learning and practicing.</p>
        </div>
        <div class="skill-card">
            <div v-for="skill in skills" :key="skill.name" class="card-item">
                <h3>{{ skill.name }}</h3>
                <p>{{ skill.description }}</p>
            </div>
        </div>
    </section>
</template>
