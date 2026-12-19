function validationForm(){

    let fname=document.getElementById("fname").value;
    let lname=document.getElementById("lname").value;
    let email=document.getElementById("email").value;
    let phone=document.getElementById("phone").value;
    let address=document.getElementById("address").value;

    let valid=true;

    if(fname=="")
    {
        const fnameErr=document.getElementById("fnameErr");
        fnameErr.innerHTML="First name cannot be empty";
        valid=false;
    }
    else
    {
        const fnameErr=document.getElementById("fnameErr");
        fnameErr.innerHTML="";

        if(fname[0]!=fname[0].toUpperCase())
        {
            const fnameErr=document.getElementById("fnameErr");
            fnameErr.innerHTML="First letter must be uppercase";
            valid=false;
        }
    }


    if(lname=="")
    {
        const lnameErr=document.getElementById("lnameErr");
        lnameErr.innerHTML="Last name cannot be empty";
        valid=false;
    }
    else
    {
        const lnameErr=document.getElementById("lnameErr");
        lnameErr.innerHTML="";

        if(lname[0]!=lname[0].toUpperCase())
        {
            const lnameErr=document.getElementById("lnameErr");
            lnameErr.innerHTML="First letter must be uppercase";
            valid=false;
        }
    }


    if(email=="")
    {
        const emailErr=document.getElementById("emailErr");
        emailErr.innerHTML="Email cannot be empty";
        valid=false;
    }
    else
    {
        const emailErr=document.getElementById("emailErr");
        emailErr.innerHTML="";

        const emailPattern=/@gmail\.com/;

        if(!emailPattern.test(email))
        {
            const emailErr=document.getElementById("emailErr");
            emailErr.innerHTML="Please enter a valid email address";
            valid=false;
        }
    }


    if(phone=="")
    {
        const phoneErr=document.getElementById("phoneErr");
        phoneErr.innerHTML="Number cannot be empty";
        valid=false;
    }
    else
    {
        const phoneErr=document.getElementById("phoneErr");
        phoneErr.innerHTML="";

        if(isNaN(phone)||phone.length!=11)
        {
            const phoneErr=document.getElementById("phoneErr");
            phoneErr.innerHTML="Phone number must be 11 digit";
            valid=false;
        }
    }


    if(address=="")
    {
        const addressErr=document.getElementById("addressErr");
        addressErr.innerHTML="Address cannot be empty";
        valid=false;
    }
    else
    {
        const addressErr=document.getElementById("addressErr");
        addressErr.innerHTML="";

        if(address.length<20)
        {
            const addressErr=document.getElementById("addressErr");
            addressErr.innerHTML="Address must contain minimum 20 character";
            valid=false;
        }
    }


    if(valid==true)
    {
        return true;
    }
    else
    {
        return false;
    }

}