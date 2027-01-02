import Alpine from 'alpinejs';

window.Alpine = Alpine;

const demoListings = [
    {
        id: 'demo-listing-01', code: '01', name: 'Demo listing 01', categorySlug: 'schools',
        category: 'Schools', subcategory: 'Demo subcategory A', course: 'Demo course A',
        locality: 'Indiranagar', pinCode: '000000', board: 'Demo board A', feeRange: 'Sample fee band A',
        distance: 'Sample radius A', rating: 'Sample rating band A', facility: 'Sample facility A',
    },
    {
        id: 'demo-listing-02', code: '02', name: 'Demo listing 02', categorySlug: 'degree-colleges',
        category: 'Degree Colleges', subcategory: 'Demo subcategory B', course: 'Demo course B',
        locality: 'Whitefield', pinCode: '000000', board: 'Demo board B', feeRange: 'Sample fee band B',
        distance: 'Sample radius B', rating: 'Sample rating band B', facility: 'Sample facility B',
    },
    {
        id: 'demo-listing-03', code: '03', name: 'Demo listing 03', categorySlug: 'engineering-technology',
        category: 'Engineering and Technology', subcategory: 'Demo subcategory C', course: 'Demo course C',
        locality: 'Jayanagar', pinCode: '000000', board: 'Demo board A', feeRange: 'Sample fee band A',
        distance: 'Sample radius B', rating: 'Sample rating band A', facility: 'Sample facility B',
    },
];

const demoAccounts = {
    'student-parent': { email: 'student.demo@bangaloreeducation.com', password: 'Student@123', dashboard: '/dashboard/student', role: 'Student / Parent' },
    'institution-owner': { email: 'owner.demo@bangaloreeducation.com', password: 'Owner@123', dashboard: '/dashboard/institution', role: 'Institution Owner' },
    admin: { email: 'admin.demo@bangaloreeducation.com', password: 'Admin@123', dashboard: '/dashboard/admin', role: 'Admin' },
};

Alpine.data('demoLogin', (initialRole = 'student-parent') => ({
    role: initialRole,
    email: '',
    password: '',
    error: '',
    init() {
        this.fillCredentials();
    },
    fillCredentials() {
        const account = demoAccounts[this.role];
        this.email = account.email;
        this.password = account.password;
        this.error = '';
    },
    selectRole(role) {
        this.role = role;
        this.fillCredentials();
    },
    loginAs(role) {
        this.selectRole(role);
        this.login();
    },
    login() {
        const account = demoAccounts[this.role];
        if (this.email !== account.email || this.password !== account.password) {
            this.error = 'Those demo credentials do not match this role. Use the provided demo values.';
            return;
        }
        window.sessionStorage.setItem('bangaloreeducation.demoSession', JSON.stringify({ role: this.role, label: account.role }));
        window.location.assign(account.dashboard);
    },
}));

Alpine.data('demoSession', () => ({
    active: false,
    role: '',
    init() {
        try {
            const session = JSON.parse(window.sessionStorage.getItem('bangaloreeducation.demoSession') || 'null');
            if (session && demoAccounts[session.role]) {
                this.active = true;
                this.role = session.label;
            }
        } catch {
            this.active = false;
        }
    },
    logout() {
        window.sessionStorage.removeItem('bangaloreeducation.demoSession');
        window.location.assign('/login');
    },
}));

Alpine.data('eduAssist', () => ({
    open: false,
    draft: '',
    loading: false,
    error: '',

    messages: [
        {
            role: 'assistant',
            content: 'Hello! I’m EduAssist. I can help you explore educational institutions. What are you looking for?'
        }
    ],

    suggestions: [
        'Find a CBSE school in Bengaluru',
        'I am looking for engineering colleges',
        'Find colleges near Whitefield',
        'Help me shortlist institutions'
    ],

    async send(text = this.draft) {
        const question = text.trim();

        if (!question || this.loading) return;

        this.error = '';
        this.draft = '';

        this.messages.push({
            role: 'user',
            content: question
        });

        this.loading = true;
        this.scrollToBottom();

        try {
            const conversation = this.messages
                .slice(-10)
                .map(message => ({
                    role: message.role,
                    content: message.content
                }));

            const response = await fetch('/chatbot/message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    )?.content ?? ''
                },
                body: JSON.stringify({
                    messages: conversation
                })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || 'Unable to get an AI response. Please try again.'
                );
            }

            this.messages.push({
                role: 'assistant',
                content: data.reply
            });

        } catch (error) {
            this.error = error.message ||
                'The AI assistant is temporarily unavailable. Please try again.';
        } finally {
            this.loading = false;
            this.scrollToBottom();
        }
    },

    chooseSuggestion(question) {
        this.send(question);
    },

    scrollToBottom() {
        this.$nextTick(() => {
            const messagesBox = this.$refs.messages;

            if (messagesBox) {
                messagesBox.scrollTop = messagesBox.scrollHeight;
            }
        });
    }
}));
const readBrowserIds = (key) => {
    try {
        const value = JSON.parse(window.localStorage.getItem(key) || '[]');

        return Array.isArray(value) ? value : [];
    } catch {
        return [];
    }
};

const writeBrowserIds = (key, ids) => {
    try {
        window.localStorage.setItem(key, JSON.stringify(ids));
    } catch {
        return false;
    }

    return true;
};

Alpine.data('searchForm', () => ({
    rememberSearch() {
        const query = document.querySelector('#hero-query')?.value?.trim();

        if (query) {
            window.sessionStorage.setItem('bangaloreeducation.lastSearch', query);
        }
    },
}));

Alpine.data('directoryFilter', () => ({
    query: new URLSearchParams(window.location.search).get('q') ?? '',
    category: new URLSearchParams(window.location.search).get('category') ?? '',
    locality: new URLSearchParams(window.location.search).get('locality') ?? '',
    subcategory: '',
    course: '',
    pinCode: '',
    board: '',
    feeRange: '',
    distance: '',
    rating: '',
    facility: '',
    sort: 'relevance',
    advancedOpen: false,
    listings: demoListings,
    compareIds: [],
    favouriteIds: [],
    init() {
        this.compareIds = readBrowserIds('bangaloreeducation.compare');
        this.favouriteIds = readBrowserIds('bangaloreeducation.favourites');
    },
    get filteredListings() {
        const query = this.query.trim().toLowerCase();
        const matchesText = (value, filter) => !filter || value.toLowerCase().includes(filter.trim().toLowerCase());
        const matchesExact = (value, filter) => !filter || value === filter;

        const matches = this.listings.filter((listing) => {
            const matchesQuery = matchesText(`${listing.name} ${listing.category} ${listing.course} ${listing.locality}`, query);
            const matchesCategory = matchesExact(listing.categorySlug, this.category);
            const matchesLocality = !this.locality || listing.locality === this.locality;
            const matchesSubcategory = matchesText(listing.subcategory, this.subcategory);
            const matchesCourse = matchesText(listing.course, this.course);
            const matchesPinCode = matchesText(listing.pinCode, this.pinCode);
            const matchesBoard = matchesExact(listing.board, this.board);
            const matchesFee = matchesExact(listing.feeRange, this.feeRange);
            const matchesDistance = matchesExact(listing.distance, this.distance);
            const matchesRating = matchesExact(listing.rating, this.rating);
            const matchesFacility = matchesExact(listing.facility, this.facility);

            return matchesQuery && matchesCategory && matchesLocality && matchesSubcategory
                && matchesCourse && matchesPinCode && matchesBoard && matchesFee
                && matchesDistance && matchesRating && matchesFacility;
        });

        if (this.sort === 'category') {
            return matches.sort((first, second) => first.category.localeCompare(second.category));
        }

        if (this.sort === 'locality') {
            return matches.sort((first, second) => first.locality.localeCompare(second.locality));
        }

        return matches;
    },
    toggleCompare(id) {
        if (this.compareIds.includes(id)) {
            this.compareIds = this.compareIds.filter((item) => item !== id);
        } else if (this.compareIds.length < 3) {
            this.compareIds = [...this.compareIds, id];
        }
        writeBrowserIds('bangaloreeducation.compare', this.compareIds);
    },
    toggleFavourite(id) {
        this.favouriteIds = this.favouriteIds.includes(id)
            ? this.favouriteIds.filter((item) => item !== id)
            : [...this.favouriteIds, id];
        writeBrowserIds('bangaloreeducation.favourites', this.favouriteIds);
    },
    isCompared(id) {
        return this.compareIds.includes(id);
    },
    isFavourite(id) {
        return this.favouriteIds.includes(id);
    },
    reset() {
        this.query = '';
        this.category = '';
        this.locality = '';
        this.subcategory = '';
        this.course = '';
        this.pinCode = '';
        this.board = '';
        this.feeRange = '';
        this.distance = '';
        this.rating = '';
        this.facility = '';
        this.sort = 'relevance';
    },
}));

Alpine.data('serviceNotice', () => ({
    message: '',
    announce(message) {
        this.message = message;
    },
}));

Alpine.data('dashboardTabs', (items) => ({
    items,
    active: items[0] ?? '',
}));

Alpine.data('profileTabs', () => ({
    active: 'overview',
}));

Alpine.data('profileActions', (id) => ({
    compared: false,
    favourite: false,
    notice: '',
    init() {
        this.compared = readBrowserIds('bangaloreeducation.compare').includes(id);
        this.favourite = readBrowserIds('bangaloreeducation.favourites').includes(id);
    },
    toggleFavourite() {
        const key = 'bangaloreeducation.favourites';
        const ids = readBrowserIds(key);
        const nextIds = ids.includes(id) ? ids.filter((item) => item !== id) : [...ids, id];
        this.favourite = nextIds.includes(id);
        this.notice = writeBrowserIds(key, nextIds)
            ? 'This browser saved your illustrative sample selection.'
            : 'Browser storage is unavailable. This selection was not saved.';
    },
    toggleCompare() {
        const key = 'bangaloreeducation.compare';
        const ids = readBrowserIds(key);

        if (!ids.includes(id) && ids.length >= 3) {
            this.notice = 'Choose up to three illustrative samples to compare.';
            return;
        }

        const nextIds = ids.includes(id) ? ids.filter((item) => item !== id) : [...ids, id];
        this.compared = nextIds.includes(id);
        this.notice = writeBrowserIds(key, nextIds)
            ? 'This browser saved your illustrative sample selection.'
            : 'Browser storage is unavailable. This selection was not saved.';
    },
}));

Alpine.data('compareView', () => ({
    listings: demoListings,
    selectedIds: readBrowserIds('bangaloreeducation.compare'),
    get selected() {
        return this.selectedIds;
    },
    get selectedListings() {
        return this.listings.filter((listing) => this.selectedIds.includes(listing.id));
    },
    remove(id) {
        this.selectedIds = this.selectedIds.filter((item) => item !== id);
        writeBrowserIds('bangaloreeducation.compare', this.selectedIds);
    },
}));

Alpine.data('savedListings', () => ({
    savedIds: [],
    init() {
        this.savedIds = readBrowserIds('bangaloreeducation.favourites');
    },
    get listings() {
        return this.items.filter((listing) => this.savedIds.includes(listing.id));
    },
    items: demoListings,
    remove(id) {
        this.savedIds = this.savedIds.filter((item) => item !== id);
        writeBrowserIds('bangaloreeducation.favourites', this.savedIds);
    },
    clear() {
        this.savedIds = [];
        writeBrowserIds('bangaloreeducation.favourites', []);
    },
}));

// AI Conversational Chatbot
Alpine.data('chatbot', () => ({

    input: '',
    loading: false,
    error: '',

    messages: [
        {
            role: 'assistant',
            content: 'Hello! Welcome to EduPortal. I can help you discover educational institutions. What are you looking for?'
        }
    ],

    async sendMessage() {

        const message = this.input.trim();

        if (!message || this.loading) {
            return;
        }

        this.error = '';
        this.input = '';

        this.messages.push({
            role: 'user',
            content: message
        });

        this.loading = true;
        this.scrollToBottom();

        try {

            const conversation = this.messages
                .slice(-10)
                .map(item => ({
                    role: item.role,
                    content: item.content
                }));

            const response = await fetch('/chatbot/message', {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content
                },

                body: JSON.stringify({
                    messages: conversation
                })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || 'Unable to get an AI response.'
                );
            }

            this.messages.push({
                role: 'assistant',
                content: data.reply
            });

        } catch (error) {

            this.error = error.message ||
                'Something went wrong. Please try again.';

        } finally {

            this.loading = false;
            this.scrollToBottom();

        }
    },

    scrollToBottom() {

        this.$nextTick(() => {
            this.$refs.messages.scrollTop =
                this.$refs.messages.scrollHeight;
        });

    }

}));

Alpine.data('contactForm', () => ({
    loading: false,
    errors: {},
    status: { type: '', message: '', reference: '' },

    async submit(form) {
        if (this.loading) {
            return;
        }

        if (!form.reportValidity()) {
            return;
        }

        this.loading = true;
        this.errors = {};
        this.status = { type: '', message: '', reference: '' };

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });
            const data = await response.json().catch(() => ({}));

            if (response.ok && data.success) {
                this.status = {
                    type: 'success',
                    message: data.message,
                    reference: data.reference || '',
                };
                ['name', 'email', 'phone', 'subject', 'message', 'category'].forEach((field) => {
                    if (form.elements[field]) {
                        form.elements[field].value = '';
                    }
                });
                return;
            }

            if (response.status === 422) {
                Object.entries(data.errors || {}).forEach(([field, messages]) => {
                    this.errors[field] = messages[0];
                });
                this.status = { type: 'error', message: 'Please correct the highlighted fields.', reference: '' };
            } else {
                const message = response.status === 419
                    ? 'Your session has expired. Please refresh and try again.'
                    : response.status === 429
                        ? (data.message || 'Please wait a moment before sending another message.')
                        : (data.message || 'We could not send your message. Please try again.');
                this.status = { type: 'error', message, reference: '' };
            }
        } catch {
            this.status = {
                type: 'error',
                message: 'Network error. Check your connection and try again.',
                reference: '',
            };
        } finally {
            this.loading = false;
        }
    },
}));

Alpine.start();
