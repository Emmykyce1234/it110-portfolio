<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AboutSection from '@/components/portfolio/AboutSection.vue';
import ContactSection from '@/components/portfolio/ContactSection.vue';
import ExperienceSection from '@/components/portfolio/ExperienceSection.vue';
import HeroSection from '@/components/portfolio/HeroSection.vue';
import ProjectsSection from '@/components/portfolio/ProjectsSection.vue';
import type { PortfolioProject } from '@/components/portfolio/ProjectsSection.vue';
import SiteFooter from '@/components/portfolio/SiteFooter.vue';
import SiteHeader from '@/components/portfolio/SiteHeader.vue';
import SkillsSection from '@/components/portfolio/SkillsSection.vue';
import '../../css/portfolio.css';

defineProps<{
    projects: PortfolioProject[];
}>();

// Profile and skills live directly in Vue (allowed by the project guide).
const profile = {
    name: 'Jade Ruby L. Tito',
    role: 'Aspiring Web Developer',
    intro: 'I am a curiosity-driven learner passionate about understanding how websites are built from scratch and turning ideas into useful digital experiences.',
    photo: '/images/profile.jpg',
};

const skills = [
    { name: 'HTML', description: 'Creating the structure of webpages.' },
    { name: 'CSS', description: 'Adding colors, spacing, and styles.' },
    { name: 'Vue', description: 'Building interactive, reusable components.' },
    { name: 'Laravel', description: 'Routes, controllers, and databases.' },
    {
        name: 'Web Design',
        description: 'Planning clear and user-friendly layouts.',
    },
    {
        name: 'Problem-Solving',
        description: 'Finding practical solutions to challenges.',
    },
];
</script>

<template>
    <Head title="Portfolio" />
    <div class="portfolio">
        <SiteHeader />
        <main>
            <HeroSection v-bind="profile" />
            <AboutSection />
            <SkillsSection :skills="skills" />
            <ProjectsSection :projects="projects" />
            <ExperienceSection />
            <ContactSection />
        </main>
        <SiteFooter :name="profile.name" />
    </div>
</template>
