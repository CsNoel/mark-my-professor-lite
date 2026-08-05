// Componet HTML structure:
// <div class="professor-card-container">
//     <div class="professor-card-image">
//         <img src="images/placeholder/professor_image.png" alt="Professor">
//     </div>
//     <div class="professor-card-name">
//         <span>John Doe</span>
//     </div>
// </div>

const NAME_MAX_LENGTH = 18;

class ProfessorCardComponent {

    constructor(name, image_path = "images/placeholder/professor_image.png") {
        this.name = Name.fromString(name);
        this.image_path = image_path;
    }

    render() {
        const name = this.name.getShortenedFullName(NAME_MAX_LENGTH);

        return `
            <div class="professor-card-container">
                <div class="professor-card-image">
                    <img src="${this.image_path}" alt="${this.name.fullName}">
                </div>
                <div class="professor-card-name">
                    <span>${name}</span>
                </div>
            </div>
        `;
    }

}
