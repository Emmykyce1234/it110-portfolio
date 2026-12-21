<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});

function submit() {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <section id="contact" class="contact-container">
        <div class="contact-intro">
            <h2>Contact Me</h2>
            <p>Have a question or an idea? Send me a message.</p>
        </div>
        <form class="contact-form" novalidate @submit.prevent="submit">
            <p v-if="form.recentlySuccessful" class="form-success">
                Thanks! Your message was sent.
            </p>
            <div class="form-row">
                <div class="form-field">
                    <label for="contact-name">Name</label>
                    <input
                        id="contact-name"
                        v-model="form.name"
                        type="text"
                        autocomplete="name"
                    />
                    <small v-if="form.errors.name" class="form-error">
                        {{ form.errors.name }}
                    </small>
                </div>
                <div class="form-field">
                    <label for="contact-email">Email</label>
                    <input
                        id="contact-email"
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                    />
                    <small v-if="form.errors.email" class="form-error">
                        {{ form.errors.email }}
                    </small>
                </div>
            </div>
            <div class="form-field">
                <label for="contact-subject">Subject</label>
                <input
                    id="contact-subject"
                    v-model="form.subject"
                    type="text"
                />
                <small v-if="form.errors.subject" class="form-error">
                    {{ form.errors.subject }}
                </small>
            </div>
            <div class="form-field">
                <label for="contact-message">Message</label>
                <textarea
                    id="contact-message"
                    v-model="form.message"
                    rows="6"
                ></textarea>
                <small v-if="form.errors.message" class="form-error">
                    {{ form.errors.message }}
                </small>
            </div>
            <button class="main-btn" type="submit" :disabled="form.processing">
                {{ form.processing ? 'Sending…' : 'Send Message' }}
            </button>
        </form>
    </section>
</template>
