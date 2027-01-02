<aside class="edu-assist" x-data="eduAssist" aria-label="EduAssist AI conversation">

    <section
        id="edu-assist-panel"
        class="edu-assist-panel"
        x-show="open"
        x-transition.opacity.scale.origin.bottom.right
        x-cloak
        :aria-hidden="!open"
        @keydown.escape.window="open = false"
    >
        <header class="edu-assist-header">
            <span class="edu-assist-mark" aria-hidden="true">EA</span>

            <div>
                <strong>EduAssist</strong>
                <small>AI education assistant</small>
            </div>

            <button
                type="button"
                class="edu-assist-close"
                @click="open = false"
                aria-label="Close EduAssist"
            >×</button>
        </header>

        <div class="edu-assist-messages" aria-live="polite" x-ref="messages">
            <template x-for="(message, index) in messages" :key="index">
                <p
                    class="edu-assist-message"
                    :class="message.role"
                    x-text="message.content"
                ></p>
            </template>

            <p
                class="edu-assist-message assistant"
                x-show="loading"
                x-cloak
            >EduAssist is thinking...</p>
        </div>

        <div
            class="text-danger small px-3"
            x-show="error"
            x-text="error"
            x-cloak
            role="alert"
        ></div>

        <div class="edu-assist-suggestions">
            <span>Try asking</span>

            <div>
                <template x-for="question in suggestions" :key="question">
                    <button
                        type="button"
                        @click="chooseSuggestion(question)"
                        :disabled="loading"
                        x-text="question"
                    ></button>
                </template>
            </div>
        </div>

        <form class="edu-assist-compose" @submit.prevent="send()">
            <label class="visually-hidden" for="edu-assist-input">
                Ask EduAssist
            </label>

            <input
                id="edu-assist-input"
                x-model="draft"
                class="form-control"
                placeholder="Ask about education options..."
                autocomplete="off"
                maxlength="2000"
                :disabled="loading"
            >

            <button
                type="submit"
                class="btn btn-dark"
                :disabled="loading || !draft.trim()"
            >Send</button>
        </form>
    </section>

    <button
        type="button"
        class="edu-assist-launcher"
        @click="open = !open"
        :aria-expanded="open"
        aria-controls="edu-assist-panel"
    >
        <span aria-hidden="true">EA</span>
        <span x-text="open ? 'Close EduAssist' : 'Ask EduAssist'"></span>
    </button>

</aside>