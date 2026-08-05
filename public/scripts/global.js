$(document).ready(function () {
    console.log("Global JS loaded");

    if (localStorage.getItem("color-theme") !== null) {
        set_color_theme(localStorage.getItem("color-theme"));
    }

    $(".textarea-auto-height").each(function () {
        $(this).on("input", function () {
            this.style.height = "";
            this.style.height = this.scrollHeight + "px";
        });
    })

    $("#color-theme-button").click(function () {
        const theme = get_switched_theme();
        set_color_theme(theme);
    });
    $("#data-view-button-list").click(function () {
        $("#pclc").attr("data-view", "list");
        $("#data-view-button-list").attr("data-state", "active");
        $("#data-view-button-grid").attr("data-state", "inactive");
    });
    $("#data-view-button-grid").click(function () {
        $("#pclc").attr("data-view", "grid");
        $("#data-view-button-grid").attr("data-state", "active");
        $("#data-view-button-list").attr("data-state", "inactive");
    });

    $("#overflow").click(function () {
        $(".userdata-content").show();
        $(".modified-content").hide();
        $(".vel-content").hide();
    });
    $("#modified").click(function () {
        $(".userdata-content").hide();
        $(".modified-content").show();
        $(".vel-content").hide();
    });
    $("#vel").click(function () {
        $(".userdata-content").hide();
        $(".modified-content").hide();
        $(".vel-content").show();
    });
});

function set_color_theme(theme) {
    localStorage.setItem("color-theme", theme);

    if (theme === "dark") {
        $("#color-theme-image-dark").show();
        $("#color-theme-image-light").hide();
    } else if (theme === "light") {
        $("#color-theme-image-dark").hide();
        $("#color-theme-image-light").show();
    } else {
        console.warn("Invalid theme: " + theme);
        return;
    }

    $("html").attr("data-theme", theme);
}

function get_switched_theme() {
    var currentTheme = $("html").attr("data-theme");

    var newTheme = currentTheme === "dark" ? "light" : "dark";

    localStorage.setItem("color-theme", newTheme);

    return newTheme;
}
