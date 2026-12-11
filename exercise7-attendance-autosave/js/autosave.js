// Hiba Djellab
$(document).ready(function () {

    $("#attendance-table").on("change", "input[type=checkbox]", function () {
        var row = $(this).closest("tr");
        var present = row.find(".chk-present").prop("checked");
        var participated = row.find(".chk-participated").prop("checked");

        if (participated && !present) {
            present = true;
            row.find(".chk-present").prop("checked", true);
        }

        $("#save-status").text("Saving...");

        $.post("save_attendance.php", {
            session_id: $("#attendance-table").data("session-id"),
            student_id: row.data("student-id"),
            present: present ? 1 : 0,
            participated: participated ? 1 : 0
        }, function (response) {
            $("#save-status").html(response);
        }).fail(function () {
            $("#save-status").text("Error: the change was not saved.");
        });
    });

});
