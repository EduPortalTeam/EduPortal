import Alpine from 'alpinejs';

window.Alpine = Alpine;
document.addEventListener('alpine:init', () => {
    // Shared School Search Filter
Alpine.store('schoolFilter', {

    schoolName: '',
    location: '',
    board: '',

    matches(school) {

        const nameMatch = school.name.toLowerCase()
            .includes(this.schoolName.toLowerCase());

        const locationMatch = school.location.toLowerCase()
            .includes(this.location.toLowerCase());

        const boardMatch = school.board.toLowerCase()
            .includes(this.board.toLowerCase());

        return nameMatch && locationMatch && boardMatch;
    }

});

// School Search Component
Alpine.data('schoolSearch', () => ({

    schoolName: '',
    location: '',
    schoolType: '',
    board: '',

    searchSchools() {

        Alpine.store('schoolFilter').schoolName = this.schoolName;
        Alpine.store('schoolFilter').location = this.location;
        Alpine.store('schoolFilter').board = this.board;

    }

}));

    Alpine.data('schoolCompare', () => ({

        selectedSchools: [],
        showComparison: false,

        toggleSchool(name) {

            if (this.selectedSchools.includes(name)) {
                this.selectedSchools =
                    this.selectedSchools.filter(
                        school => school !== name
                    );
            } 
            else {

                if (this.selectedSchools.length >= 3) {
                    alert('You can compare a maximum of 3 schools.');
                    return;
                }

                this.selectedSchools.push(name);
            }
        },

        isSelected(name) {
    return this.selectedSchools.includes(name);
},

getSchoolDetails(name) {

    const schools = {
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
    };

    return schools[name];
}

    }));

});
Alpine.start();