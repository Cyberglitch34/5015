var db_state = 1;  // 1: all shown, 0: none shown
var run61_state = 0; // 0: shown, 1: hidden
var run62_state = 0; // 0: shown, 1: hidden
var report_state = 0; // 0: shown, 1: hidden

$(document).ready(function() {
    $("#showAll").click(function() {
        if (db_state == 1) {
            // Hide all sections
            db_state = 0; // Set to 0 (none shown)
            $("#Lab61").hide();
            $("#Lab62").hide();
            $("#Report").hide();
            // Update the states of individual sections to hidden
            run61_state = 1;
            run62_state = 1;
            report_state = 1;
        } else {
            // Show all sections
            db_state = 1; // Set to 1 (all shown)
            $("#Lab61").show();
            $("#Lab62").show();
            $("#Report").show();
            // Reset individual states
            run61_state = 0;
            run62_state = 0;
            report_state = 0;
        }
        updateDashboardButton();
        updateObjectButtons(); // Update all object buttons based on dashboard state
    });

    $("#run61").click(function() {
        // Toggle Lab61 visibility
        if (run61_state == 0) {
            run61_state = 1; // Hide Lab61
            $("#Lab61").hide();
        } else {
            run61_state = 0; // Show Lab61
            $("#Lab61").show();
        }
        updateDashboardButton();
        updateObjectButtons(); // Update all object buttons based on their current state
    });

    $("#run62").click(function() {
        // Toggle Lab62 visibility
        if (run62_state == 0) {
            run62_state = 1; // Hide Lab62
            $("#Lab62").hide();
        } else {
            run62_state = 0; // Show Lab62
            $("#Lab62").show();
        }
        updateDashboardButton();
        updateObjectButtons(); // Update all object buttons based on their current state
    });

    $("#report").click(function() {
        // Toggle Report visibility
        if (report_state == 0) {
            report_state = 1; // Hide Report
            $("#Report").hide();
        } else {
            report_state = 0; // Show Report
            $("#Report").show();
        }
        updateDashboardButton();
        updateObjectButtons(); // Update all object buttons based on their current state
    });
});

// Function to update the dashboard button based on the current state
function updateDashboardButton() {
    if (db_state == 0 || run61_state == 1 || run62_state == 1 || report_state == 1) {
        $("#showAll a").html("<i class='fas fa-tv'></i> Show Dashboard"); // TV monitor icon for show
    } else {
        $("#showAll a").html("<i class='fas fa-house'></i> Hide Dashboard"); // Home icon for hide
    }
}

// Function to update object buttons based on their current state
function updateObjectButtons() {
    $("#run61 a").html(run61_state == 0 ? "<i class='fa-solid fa-circle-dot'></i> Hide Lab61" : "<i class='fa-regular fa-circle-dot'></i> Show Lab61");
    $("#run62 a").html(run62_state == 0 ? "<i class='fa-solid fa-circle-dot'></i> Hide Lab62" : "<i class='fa-regular fa-circle-dot'></i> Show Lab62");
    $("#report a").html(report_state == 0 ? "<i class='fa-solid fa-layer-group'></i> Hide Report" : "<i class='fa-solid fa-lock'></i> Show Report");
}
