<script setup lang="ts">
export type PortfolioProject = {
    id: number;
    title: string;
    description: string | null;
    category: string | null;
    project_url: string | null;
    image_url: string | null;
};

defineProps<{
    projects: PortfolioProject[];
}>();
</script>

<template>
    <section id="projects" class="projects-container">
        <div class="projects-intro">
            <h1>My Projects</h1>
            <p>
                A few concepts and practice projects from my learning journey.
            </p>
        </div>

        <p v-if="projects.length === 0" class="empty-note">
            No projects yet. Check back soon!
        </p>

        <div v-else class="project-grid">
            <article
                v-for="project in projects"
                :key="project.id"
                class="project-cards"
            >
                <img
                    v-if="project.image_url"
                    class="project-image"
                    :src="project.image_url"
                    :alt="project.title"
                />
                <div v-else class="project-image project-image--blank">
                    <span>{{ project.title.charAt(0) }}</span>
                </div>
                <div class="pcard-info">
                    <h3>{{ project.title }}</h3>
                    <p v-if="project.description" class="pcard-desc">
                        {{ project.description }}
                    </p>
                    <ul v-if="project.category" class="tech-list">
                        <li>{{ project.category }}</li>
                    </ul>
                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        class="view-project-btn"
                        target="_blank"
                        rel="noopener"
                    >
                        View Project
                    </a>
                </div>
            </article>
        </div>
    </section>
</template>
