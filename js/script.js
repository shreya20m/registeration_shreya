$(document).ready(function () {
    $("input, select").focus(function () {
        $(this).css("border-color", "#007bff");
    });

    $("input, select").blur(function () {
        $(this).css("border-color", "#ccc");
    });
});
