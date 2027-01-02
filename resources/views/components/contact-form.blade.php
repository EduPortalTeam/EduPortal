<div class="contact-card" x-data="contactForm">
    @if (session('contact_success'))<div class="alert alert-success" role="status">{{ session('contact_success') }} @if (session('contact_reference'))Reference: {{ session('contact_reference') }}@endif</div>@endif
    @if (session('contact_error'))<div class="alert alert-danger" role="alert">{{ session('contact_error') }}</div>@endif
    <form action="{{ route('contact.store') }}" method="POST" novalidate @submit.prevent="submit($el)">
        @csrf
        <div class="honeypot" aria-hidden="true"><label for="contact-website">Leave this field empty</label><input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
        <input type="hidden" name="form_token" value="{{ \App\Services\Contact\SpamGuard::issueToken() }}">
        <div x-cloak x-show="status.message" class="alert" :class="status.type === 'success' ? 'alert-success' : 'alert-danger'" role="status" aria-live="polite"><span x-text="status.message"></span><template x-if="status.reference"><span><br>Reference: <strong x-text="status.reference"></strong></span></template></div>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="contact-name">Your name</label><input class="form-control" id="contact-name" name="name" required maxlength="100" autocomplete="name" value="{{ old('name') }}" x-bind:class="{'is-invalid': errors.name}"><div class="invalid-feedback" x-show="errors.name" x-text="errors.name"></div></div>
            <div class="col-md-6"><label class="form-label" for="contact-email">Email address</label><input class="form-control" id="contact-email" name="email" type="email" required maxlength="255" autocomplete="email" value="{{ old('email') }}" x-bind:class="{'is-invalid': errors.email}"><div class="invalid-feedback" x-show="errors.email" x-text="errors.email"></div></div>
            <div class="col-md-6"><label class="form-label" for="contact-phone">Phone (optional)</label><input class="form-control" id="contact-phone" name="phone" type="tel" maxlength="20" autocomplete="tel" value="{{ old('phone') }}"></div>
            <div class="col-md-6"><label class="form-label" for="contact-category">Topic</label><select class="form-select" id="contact-category" name="category" required><option value="">Choose a topic</option>@foreach (\App\Enums\EnquiryCategory::options() as $value => $label)<option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-12"><label class="form-label" for="contact-subject">Subject</label><input class="form-control" id="contact-subject" name="subject" required maxlength="150" value="{{ old('subject') }}"></div>
            <div class="col-12"><label class="form-label" for="contact-message">Message</label><textarea class="form-control" id="contact-message" name="message" rows="5" required maxlength="5000">{{ old('message') }}</textarea></div>
            <div class="col-12"><button type="submit" class="btn btn-dark" :disabled="loading"><span x-show="!loading">Send message ↗</span><span x-cloak x-show="loading">Sending…</span></button></div>
        </div>
    </form>
</div>
