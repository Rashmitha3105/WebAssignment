$(document).ready(function() {

    // Page fade-in effect
    $(".container").hide().fadeIn(800);

    // Highlight active menu link
    $("nav a").on("click", function() {
        $("nav a").removeClass("active");
        $(this).addClass("active");
    });

});