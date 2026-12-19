
import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {

    // Shared school search filter
    Alpine.store('schoolFilter', {
        schoolName: '',
        location: '',
        board: '',
        schoolType: '',

        matches(school) {
            const name = String(school.name ?? '').toLowerCase();
            const location = String(school.location ?? '').toLowerCase();
            const board = String(school.board ?? '').toLowerCase();
            const type = String(school.type ?? '').toLowerCase();

            return (
                name.includes(this.schoolName.trim().toLowerCase()) &&
                location.includes(this.location.trim().toLowerCase()) &&
                board.includes(this.board.trim().toLowerCase()) &&
                (!this.schoolType ||
                    type === this.schoolType.trim().toLowerCase())
            );
        }
    });

    // School search component
    Alpine.data('schoolSearch', () => ({
        schoolName: '',
        location: '',
        schoolType: '',
        board: '',

        searchSchools() {
            const filter = Alpine.store('schoolFilter');

            filter.schoolName = this.schoolName;
            filter.location = this.location;
            filter.board = this.board;
            filter.schoolType = this.schoolType;
        },

        resetSearch() {
            this.schoolName = '';
            this.location = '';
            this.schoolType = '';
            this.board = '';

            this.searchSchools();
        }
    }));

    // School comparison component
    Alpine.data('schoolCompare', () => ({

        selectedSchools: [],
        showComparison: false,

        schools: {
            'Example International School': {
                board: 'CBSE',
                location: 'Bengaluru, Karnataka',
                facilities: 'Smart Classrooms, Sports, Library'
            },

            'Green Valley Public School': {
                board: 'ICSE',
                location: 'Mysuru, Karnataka',
                facilities: 'Science Lab, Transport, Library'
            },

            'Bright Future Academy': {
                board: 'State Board',
                location: 'Bengaluru, Karnataka',
                facilities: 'Playground, Activities, Labs'
            }
        },

        toggleSchool(name) {
            if (this.selectedSchools.includes(name)) {
                this.selectedSchools = this.selectedSchools.filter(
                    school => school !== name
                );
                return;
            }

            if (this.selectedSchools.length >= 3) {
                alert('You can compare a maximum of 3 schools.');
                return;
            }

            this.selectedSchools.push(name);
        },

        isSelected(name) {
            return this.selectedSchools.includes(name);
        },

        getSchoolDetails(name) {
            return this.schools[name] ?? {
                board: 'Not available',
                location: 'Not available',
                facilities: 'Not available'
            };
        }

    }));

    // Contact form (AJAX submit with server-side validation errors)
    Alpine.data('contactForm', () => ({

        loading: false,
        errors: {},
        status: { type: '', message: '', reference: '' },

        async submit(form) {

            if (this.loading) {
                return;
            }

            this.loading = true;
            this.errors = {};
            this.status = { type: '', message: '', reference: '' };

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(form)
                });

                let data = {};
                try {
                    data = await response.json();
                } catch (e) {
                    data = {};
                }

                if (response.ok && data.success) {
                    this.status = {
                        type: 'success',
                        message: data.message,
                        reference: data.reference || ''
                    };

                    // Keep the signed token and CSRF token, clear the rest.
                    ['name', 'email', 'phone', 'subject', 'message', 'category']
                        .forEach(field => {
                            if (form.elements[field]) {
                                form.elements[field].value = '';
                            }
                        });
                } else if (response.status === 422) {
                    Object.entries(data.errors || {}).forEach(([field, messages]) => {
                        this.errors[field] = messages[0];
                    });
                    this.status = {
                        type: 'error',
                        message: 'Please correct the highlighted fields.',
                        reference: ''
                    };
                } else if (response.status === 419) {
                    this.status = {
                        type: 'error',
                        message: 'Your session has expired. Please refresh the page and try again.',
                        reference: ''
                    };
                } else if (response.status === 429) {
                    this.status = {
                        type: 'error',
                        message: data.message || 'Too many messages sent. Please try again later.',
                        reference: ''
                    };
                } else {
                    this.status = {
                        type: 'error',
                        message: data.message || 'Something went wrong. Please try again.',
                        reference: ''
                    };
                }
            } catch (error) {
                this.status = {
                    type: 'error',
                    message: 'Network error. Please check your connection and try again.',
                    reference: ''
                };
            } finally {
                this.loading = false;
            }
        }

    }));

});

Alpine.start();
