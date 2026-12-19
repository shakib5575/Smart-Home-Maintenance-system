function validationForm(){

    let service = document.getElementById("service").value;
    let description = document.getElementById("description").value.trim();
    let date = document.getElementById("date").value;
    let time = document.getElementById("time").value;
    let address = document.getElementById("address").value.trim();

    let valid=true;

    if(service=="")
    {
        const serviceErr=document.getElementById("serviceErr");
        serviceErr.innerHTML="Please select a service";
        valid=false;
    }
    else
    {
        const serviceErr=document.getElementById("serviceErr");
        serviceErr.innerHTML="";
    }


    if(description=="")
    {
        const descriptionErr=document.getElementById("descriptionErr");
        descriptionErr.innerHTML="Description cannot be empty";
        valid=false;
    }
    else
    {
        const descriptionErr=document.getElementById("descriptionErr");
        descriptionErr.innerHTML="";

        if(description.length<10)
        {
            descriptionErr.innerHTML="Description must contain minimum 10 characters";
            valid=false;
        }
    }


    if(date=="")
    {
        const dateErr=document.getElementById("dateErr");
        dateErr.innerHTML="Please select a date";
        valid=false;
    }
    else
    {
        const dateErr=document.getElementById("dateErr");
        dateErr.innerHTML="";

        let today=new Date();
        today.setHours(0,0,0,0);

        let selectedDate=new Date(date+"T00:00:00");

        if(selectedDate<today)
        {
            dateErr.innerHTML="Past date is not allowed";
            valid=false;
        }
    }


    if(time=="")
    {
        const timeErr=document.getElementById("timeErr");
        timeErr.innerHTML="Please select a time";
        valid=false;
    }
    else
    {
        const timeErr=document.getElementById("timeErr");
        timeErr.innerHTML="";

        let selectedTime=new Date(date+"T"+time);

        if(date!="" && selectedTime<new Date())
        {
            timeErr.innerHTML="Past time is not allowed";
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
            addressErr.innerHTML="Address must contain minimum 20 characters";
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