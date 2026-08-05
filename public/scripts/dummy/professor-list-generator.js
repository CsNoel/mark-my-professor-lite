window.onload = function () {
    $("#professor-card-list-container").html(
        getDummyProfessorListItems().map((professor) => professor.render())
    );
};

function getDummyProfessorListItems() {
    return [
        new ProfessorCardComponent("Kolláth István", "images/dummy/professor_images/kollath_istvan.jpg"),
        new ProfessorCardComponent("Balog Katinka", "images/dummy/professor_images/balog_katinka.jpg"),
        new ProfessorCardComponent("Bognár Katalin", "images/dummy/professor_images/bognar_katalin.jpg"),
        new ProfessorCardComponent("Gál Kornél", "images/dummy/professor_images/gal_kornel.jpg"),
        new ProfessorCardComponent("Kerek Emma", "images/dummy/professor_images/kerek_emma.jpg"),
        new ProfessorCardComponent("Szilágyi Atilla", "images/dummy/professor_images/szilagyi_attila.jpg"),
    ];
}
