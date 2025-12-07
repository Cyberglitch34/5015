var dashboard_state = 0;  
var run61_state = 0;      
var run62_state = 0;      
var report_state = 0;     

// Function to open the sidebar
function openNav() {
    document.getElementById("mySidebar").style.width = "250px";
    document.getElementById("main").style.marginLeft = "250px";
}

// Function to close the sidebar
function closeNav() {
    document.getElementById("mySidebar").style.width = "0";
    document.getElementById("main").style.marginLeft = "0";
}

// jQuery document ready function
$(document).ready(function() {

    // Show/Hide All Sections
    $("#showAll").click(function() {
        if (dashboard_state == 0) {
            // Hide all sections and update their states
            $("#Lab61").hide();
            $("#Lab62").hide();
            $("#Report").hide();
            run61_state = 1; 
            $("#run61").html("<div class='nav-link'><i class='fas fa-crosshair'></i> Show Lab61 </div>");
            run62_state = 1; 
            $("#run62").html("<div class='nav-link'><i class='fas fa-crosshair'></i> Show Lab62 </div>");            
            report_state = 1; 
            $("#report").html("<div class='nav-link'><i class='fas fa-layer-group'></i> Show Report </div>");
            $("#showAll").html("<i class='fas fa-tv'></i> Show Dashboard");
            dashboard_state = 1; 
        } else {
            // Show all sections and update their states
            $("#Lab61").show();
            $("#Lab62").show();
            $("#Report").show();
            run61_state = 0; 
            $("#run61").html("<div class='nav-link'><i class='fas fa-dot-circle'></i> Hide Lab61 </div>");
            run62_state = 0; 
            $("#run62").html("<div class='nav-link'><i class='fas fa-dot-circle'></i> Hide Lab62 </div>");
            report_state = 0; 
            $("#report").html("<div class='nav-link'><i class='fas fa-lock'></i> Hide Report </div>");
            $("#showAll").html("<i class='fas fa-home'></i> Hide Dashboard");
            dashboard_state = 0; 
        }
    });

    // Show/Hide Lab61
    $("#run61").click(function() {
        if (run61_state == 0) {
            $("#Lab61").hide();
            $("#run61").html("<div class='nav-link'><i class='fas fa-bullseye'></i> Show Lab61 </div>");
            run61_state = 1; 
            // Check if all are hidden
            if ((run62_state == 1) && (report_state == 1)) {
                dashboard_state = 1;
                $("#showAll").html("<i class='fas fa-tv'></i> Show Dashboard");
            }
        } else {
            $("#Lab61").show();
            $("#run61").html("<div class='nav-link'><i class='fas fa-dot-circle'></i> Hide Lab61 </div>");
            run61_state = 0; // Set to visible state
            // Check if any are visible
            if ((run62_state == 0) && (report_state == 0)) {
                dashboard_state = 0;
                $("#showAll").html("<i class='fas fa-home'></i> Hide Dashboard");
            }
        }
    });

    // Show/Hide Lab62
    $("#run62").click(function() {
        if (run62_state == 0) {
            $("#Lab62").hide();
            $("#run62").html("<div class='nav-link'><i class='fas fa-bullseye'></i> Show Lab62 </div>");
            run62_state = 1; 
            // Check if all are hidden
            if ((run61_state == 1) && (report_state == 1)) {
                dashboard_state = 1;
                $("#showAll").html("<i class='fas fa-tv'></i> Show Dashboard");
            }
        } else {
            $("#Lab62").show();
            $("#run62").html("<div class='nav-link'><i class='fas fa-dot-circle'></i> Hide Lab62 </div>");
            run62_state = 0; 
            // Check if any are visible
            if ((run61_state == 0) && (report_state == 0)) {
                dashboard_state = 0;
                $("#showAll").html("<i class='fas fa-home'></i> Hide Dashboard");
            }
        }
    });

    // Show/Hide Report
    $("#report").click(function() {
        if (report_state == 0) {
            $("#Report").hide();
            $("#report").html("<div class='nav-link'><i class='fas fa-layer-group'></i> Show Report </div>");
            report_state = 1; 
            // Check if all are hidden
            if ((run62_state == 1) && (run61_state == 1)) { 
                dashboard_state = 1;
                $("#showAll").html("<i class='fas fa-tv'></i> Show Dashboard");
            }
        } else {
            $("#Report").show();
            $("#report").html("<div class='nav-link'><i class='fas fa-lock'></i> Hide Report </div>");
            report_state = 0; 
            // Check if any are visible
            if ((run61_state == 0) && (run62_state == 0)) {
                dashboard_state = 0;
                $("#showAll").html("<i class='fas fa-home'></i> Hide Dashboard");                
            }
        }
    });
});
