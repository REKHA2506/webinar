// script.js - updated validation for select-based session/attendance/interests
$(function () {
  function markError($el) {
    $el.addClass('error');
  }
  function clearError($el) {
    $el.removeClass('error');
  }

  function validateEmail(email) {
    return /^\S+@\S+\.\S+$/.test(email);
  }

  $("#webinarForm").on("submit", function (e) {
    $("#errors").empty();
    var errors = [];

    // grab values
    var name = $("#fullname").val().trim();
    var email = $("#email").val().trim();
    var phone = $("#phone").val().trim();
    var topic = $("#topic").val();
    var session = $("#session").val();               // select
    var attendance = $("#attendance").val();         // select
    var consent = $("#consent").is(":checked");
    var interests = $("#interests").val();           // single-select -> string or ""

    // clear previous error highlights
    $("input, select, textarea").each(function(){ clearError($(this)); });

    // validations
    if (name.length < 3) {
      errors.push("Full name must be at least 3 characters.");
      markError($("#fullname"));
    }

    if (!validateEmail(email)) {
      errors.push("Please enter a valid email address.");
      markError($("#email"));
    }

    if (phone.length < 6) {
      errors.push("Please enter a valid phone number.");
      markError($("#phone"));
    }

    if (!topic || topic === "") {
      errors.push("Please select a webinar topic.");
      markError($("#topic"));
    }

    if (!session || session === "") {
      errors.push("Please choose a preferred session.");
      markError($("#session"));
    }

    if (!attendance || attendance === "") {
      errors.push("Please choose attendance type.");
      markError($("#attendance"));
    }

    if (!interests || interests === "") {
      errors.push("Please choose an area of interest.");
      markError($("#interests"));
    }

    if (!consent) {
      errors.push("You must agree to the terms.");
      markError($("#consent").closest("label"));
    }

    if (errors.length) {
      e.preventDefault();
      var $err = $("#errors");
      errors.forEach(function(msg){
        $("<div>").text(msg).appendTo($err);
      });
      $("html, body").animate({ scrollTop: $err.offset().top - 20 }, 250);
      return false;
    }

    // all good -> allow submit
    return true;
  });

  // live clear
  $("#fullname").on("blur input", function(){ if($(this).val().trim().length>=3) clearError($(this)); });
  $("#email").on("blur input", function(){ if(validateEmail($(this).val().trim())) clearError($(this)); });
  $("#phone").on("blur input", function(){ if($(this).val().trim().length>=6) clearError($(this)); });
  $("#topic,#session,#attendance,#interests").on("change", function(){ if($(this).val()) clearError($(this)); });
  $("#consent").on("change", function(){ if($(this).is(":checked")) clearError($(this).closest("label")); });
});
