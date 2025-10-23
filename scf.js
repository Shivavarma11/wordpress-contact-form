jQuery(document).ready(function ($) {
  $("#scf-form").on("submit", function (e) {
    e.preventDefault();

    const data = {
      action: "scf_submit",
      name: $("input[name=scf_name]").val(),
      email: $("input[name=scf_email]").val(),
      message: $("textarea[name=scf_message]").val(),
    };

    $("#scf-response").text("Sending...");

    $.post(scf_ajax_obj.ajaxurl, data, function (response) {
      if (response.success) {
        $("#scf-response").text(response.data);
        $("#scf-form")[0].reset();
      } else {
        $("#scf-response").text(response.data);
      }
    });
  });
});
