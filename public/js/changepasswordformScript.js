
var changepasswordForm = document.getElementById('changePasswordForm');

changepasswordForm.addEventListener("submit", validateChangepasswordForm);

function validateChangepasswordForm (event) {
    event.preventDefault();

    var myForm = document.forms['changepasswordform'];

    var currentpassword = myForm[0].value;
    var newpassword = myForm[1].value;
    var confirmpassword = myForm[2].value;

    var errormessageCont = document.getElementById('errorMessageCont');
    var errorText = document.getElementById('errorText');
    var symb = document.getElementById('symb');

    symb.classList.add('fas', 'fa-exclamation-circle');
    symb.style.color='#c62828';
    errormessageCont.style.background='#ffebee';
    errormessageCont.style.borderLeft='4px solid #c62828';
    errorText.style.color='#c62828';

    // checking 'currentPassword' is not empty
    if (currentpassword == "") {
        errorText.innerHTML = "Current Password must not be empty!";
        errormessageCont.style.display = 'block';
        return;
    }

    // checking 'newPassword' is not empty
    if (newpassword == "") {
        errorText.innerHTML = "New Password must not be empty!";
        errormessageCont.style.display = 'block';
        return;
    }

    // checking 'confirmPassword' is not empty
    if (confirmpassword == "") {
        errorText.innerHTML = "Confirm Password must not be empty!";
        errormessageCont.style.display = 'block';
        return;
    }

    // checking 'newPassword' is not the same as 'currentPassword'
    if (newpassword === currentpassword) {
        errorText.innerHTML = "New Password must be different from Current Password!";
        errormessageCont.style.display = 'block';
        return;
    }

    // checking newPassword equals confirmPassword
    if (confirmpassword != newpassword) {
        errorText.innerHTML = "New Password & Confirm Password does't match!";
        errormessageCont.style.display = 'block';
        return;
    }

    errormessageCont.style.display = 'none';

    changepasswordForm.submit();

}

var updateBtn = document.getElementById('update-password-btn');

updateBtn.addEventListener("click", validateChangepasswordForm);