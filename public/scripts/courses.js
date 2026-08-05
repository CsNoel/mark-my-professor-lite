$(document).ready(function () {
    console.log("Courses JS loaded");

    $(".course-category-title").each(function () {
        let listWidth = null;
        $(this).on("click", function () {
            const list = $(this).siblings(".course-category-list");

            console.log(listWidth);
            if (listWidth == null) {
                listWidth = list.height();
            }

            const isClosed = list.get(0).hasAttribute("data-closed");

            const height = isClosed ? listWidth : 0;
            const padding = isClosed ? 1 : 0;

            list.animate(
                {
                    height: `${height}px`,
                    "padding-bottom": `${padding}rem`,
                    "padding-top": `${padding}rem`,
                },
                1000,
                function () {
                    if (isClosed) $(this).removeAttr("data-closed");
                    else $(this).attr("data-closed", "");
                }
            );
        });
    });
});
