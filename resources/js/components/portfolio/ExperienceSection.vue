<script setup lang="ts">
const rows = [
    {
        period: 'Current',
        title: 'Bachelor of Science in Information Systems',
        details: 'Building a foundation in technology and problem-solving.',
    },
    {
        period: 'Ongoing',
        title: 'Web Development Practice',
        details: 'Learning HTML, CSS, Vue, Laravel, and responsive layouts.',
    },
    {
        period: '2026',
        title: 'Portfolio Website',
        details: 'Applying core skills through a personal portfolio project.',
    },
];
</script>

<template>
    <section id="experience" class="experience-container">
        <div class="exp-intro">
            <h1>Education &amp; Experience</h1>
            <p>My current studies and independent practice.</p>
        </div>
        <article class="exp-table">
            <table>
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Education or Experience</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in rows" :key="row.title">
                        <td>{{ row.period }}</td>
                        <td>{{ row.title }}</td>
                        <td>{{ row.details }}</td>
                    </tr>
                </tbody>
            </table>
        </article>
    </section>
</template>
