$(document).ready(function () {

    $("#trainingForm").submit(function (e) {

        e.preventDefault();

        $.ajax({

            url: "api/add_training.php",

            type: "POST",

            data: $("#trainingForm").serialize(),

            dataType: "json",

            success: function (response) {

                alert(response.message);

            },

            error: function (xhr) {

                alert(xhr.responseText);

            }

        });

    });

});