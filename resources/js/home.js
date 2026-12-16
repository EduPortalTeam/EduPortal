
document.addEventListener('alpine:init', () => {

    Alpine.data('schoolCompare', () => ({

        selectedSchools: [],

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
        }

    }));

});
