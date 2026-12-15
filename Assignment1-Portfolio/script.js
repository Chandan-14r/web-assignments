$(document).ready(function () {
    $(".card, .resume-wrapper").hide().fadeIn(500);

    $(".filter-btn").click(function () {
        $(".filter-btn").removeClass("active");
        $(this).addClass("active");

        const category = $(this).data("filter");
        if (category === "all") {
            $(".skill-tag").fadeIn(250);
        } else {
            $(".skill-tag").hide();
            $("." + category).fadeIn(250);
        }
    });

    $("#printBtn").click(function () {
        window.print();
    });

    $("#toggleTheme").click(function () {
        $("body").toggleClass("high-contrast");
    });
});
