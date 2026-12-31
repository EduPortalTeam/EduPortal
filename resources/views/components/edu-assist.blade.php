<aside class="edu-assist" x-data="eduAssist" aria-label="EduAssist comparison conversation">
    <section id="edu-assist-panel" class="edu-assist-panel" x-show="open" x-transition.opacity.scale.origin.bottom.right x-cloak :aria-hidden="!open" @keydown.escape.window="open = false">
        <header class="edu-assist-header"><span class="edu-assist-mark" aria-hidden="true">EA</span><div><strong>EduAssist</strong><small>Education comparison demo</small></div><button type="button" class="edu-assist-close" @click="open = false" aria-label="Close EduAssist">×</button></header>
        <div class="edu-assist-demo-note">Illustrative responses and sample details. No AI service or live institution data is connected.</div>
        <div class="edu-assist-messages" aria-live="polite">
            <template x-for="(message, index) in messages" :key="index"><p class="edu-assist-message" :class="message.from" x-text="message.text"></p></template>
            <div class="edu-assist-comparison" x-show="compareSamples" x-cloak>
                <strong>Illustrative comparison</strong><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Criteria</th><th>Demo A</th><th>Demo B</th></tr></thead><tbody><tr><th>Location</th><td>Indiranagar</td><td>Whitefield</td></tr><tr><th>Board</th><td>Not provided</td><td>Not provided</td></tr><tr><th>Courses</th><td>Demo course A</td><td>Demo course B</td></tr><tr><th>Fees</th><td>Not provided</td><td>Not provided</td></tr><tr><th>Facilities</th><td>Not provided</td><td>Not provided</td></tr><tr><th>Transport</th><td>Not provided</td><td>Not provided</td></tr></tbody></table></div>
                <div class="edu-assist-actions"><a href="/institutions/demo-listing-01">View Profile</a><button type="button" @click="saveSample('demo-listing-01')">Add to Compare</button><a href="/compare">Compare Institutions</a></div>
            </div>
        </div>
        <div class="edu-assist-suggestions"><span>Try asking</span><div><template x-for="question in suggestions" :key="question"><button type="button" @click="chooseSuggestion(question)" x-text="question"></button></template></div></div>
        <form class="edu-assist-compose" @submit.prevent="send()"><label class="visually-hidden" for="edu-assist-input">Ask EduAssist</label><input id="edu-assist-input" x-model="draft" class="form-control" placeholder="Ask about education options" autocomplete="off"><button type="submit" class="btn btn-dark" aria-label="Send message">Send</button></form>
    </section>
    <button type="button" class="edu-assist-launcher" @click="open = !open" :aria-expanded="open" aria-controls="edu-assist-panel"><span aria-hidden="true">EA</span><span x-text="open ? 'Close EduAssist' : 'Ask EduAssist'"></span></button>
</aside>
