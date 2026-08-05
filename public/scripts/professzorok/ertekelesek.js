$(document).ready(function () {
    console.log("Ertekelesek JS loaded");

    $(".rating-range-container").each(function () {
        let range = $(this).find(".rating-range");
        let value = $(this).find(".range-value");
        let rangeValue = range.val();
        value.text(rangeValue);
        range.on("input", function () {
            let curValue = (rangeValue - range.attr("min")) / (range.attr("max") - range.attr("min")) * 100;

            console.log(curValue);

            range.css("background",
                `linear-gradient(to right, var(--secondary-color) 0%, var(--secondary-color) ${curValue}%, var(--tertiary-background-color) ${curValue}%, var(--tertiary-background-color) 100%)`);


            rangeValue = range.val();
            value.text(rangeValue);
        });
    });

});
