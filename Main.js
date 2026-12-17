// set the form variable to the contact form element
var form = document.getElementById('contact-form');
//  add an event listener to the form for the submit event
if (form) {
    form.addEventListener('submit', function (event) {
        // get the name value from the form and trim any whitespace
        var name = form.name.value.trim();
        // get the email value from the form and trim any whitespace
        var email = form.email.value.trim();
        // get the message value from the form and trim any whitespace
        var message = form.message.value.trim();
        // check if any of the fields are empty
        if (name === '' || email === '' || message === '') {
            // prevent the default form submission behavior
            event.preventDefault();
            // if anythng was empty let the user know to leave no blanks
            document.getElementById('error').textContent = 'Please fill in every field.';
        }
    });
}
