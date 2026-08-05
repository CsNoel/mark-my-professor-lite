class Name {
    constructor(familyName, firstName, secondName = null) {
        this.familyName = familyName;
        this.firstName = firstName;
        this.secondName = secondName;
    }

    get hasSecondName() {
        return this.secondName !== null;
    }

    get fullName() {
        if (this.hasSecondName) {
            return `${this.familyName} ${this.firstName} ${this.secondName}`;
        }

        return `${this.familyName} ${this.firstName}`;
    }

    static fromString(name) {
        const nameSegments = name.split(" ");
        const familyName = nameSegments[0];
        const firstName = nameSegments[1];
        const secondName = nameSegments[2] || null;

        return new Name(familyName, firstName, secondName);
    }

    getShortenedFullName(maxLength) {
        let name = "";

        if (this.hasSecondName) {
            name = `${this.familyName} ${this.firstName[0]}. ${this.secondName}`;

            if (name.length > maxLength) {
                name = `${this.familyName} ${this.firstName[0]}. ${this.secondName[0]}.`;
            }
        } else {
            name = `${this.familyName} ${this.firstName}`;

            if (name.length > maxLength) {
                name = `${this.familyName} ${this.firstName[0]}.`;
            }
        }

        return name;
    }
}