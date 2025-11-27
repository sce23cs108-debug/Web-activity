// app.js - small client-side checks and UX
$(function(){
  var $form = $('#regForm');
  var $submit = $('#submitBtn');

  function validateEmail(email){
    // simple regex for quick client-side validation
    return /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email);
  }

  $form.on('submit', function(e){
    var first = $('#first_name').val().trim();
    var last = $('#last_name').val().trim();
    var email = $('#email').val().trim();
    var program = $('#program').val();

    if(!first || !last || !email || !program){
      e.preventDefault();
      alert('Please fill the required fields: First name, Last name, Email, Program.');
      return false;
    }
    if(!validateEmail(email)){
      e.preventDefault();
      alert('Please enter a valid email address.');
      return false;
    }

    // disable button to avoid double submits
    $submit.prop('disabled', true).text('Submitting...');
  });
});
