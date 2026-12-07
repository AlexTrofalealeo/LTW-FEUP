const yh = document.querySelectorAll(".sidebar nav ul li");
const painel = document.querySelectorAll("#painel ul li");
const menu = document.querySelectorAll("#menu ul li");
var path = window.location.pathname;
var parts = path.split('/');
var filename = parts[parts.length - 1];
if(filename=="profile.php"){
    yh[0].style.borderLeft = "crimson solid 5px";
}
else if(filename=="tickets.php"){
    yh[1].style.borderLeft = "crimson solid 5px";
    painel[0].style.borderBottom = "0.2em solid crimson";
}
else if(filename=="createdTickets.php"){
    yh[1].style.borderLeft = "crimson solid 5px";
    painel[1].style.borderBottom = "0.2em solid crimson";
}
else if(filename=="assignedTickets.php"){
    yh[1].style.borderLeft = "crimson solid 5px";
    painel[2].style.borderBottom = "0.2em solid crimson";
}
else if(filename=="assignTickets.php"){
    yh[1].style.borderLeft = "crimson solid 5px";
    painel[3].style.borderBottom = "0.2em solid crimson";
}
else if(filename=="reply.php"){
    yh[1].style.borderLeft = "crimson solid 5px";
}
else if(filename=="ticket.php"){
    yh[1].style.borderLeft = "crimson solid 5px";
}
else if(filename=="editTicket.php"){
    yh[1].style.borderLeft = "crimson solid 5px";
}
else if(filename=="departments.php"){
    yh[2].style.borderLeft = "crimson solid 5px";
}
else if(filename=="users.php"){
    yh[3].style.borderLeft = "crimson solid 5px";
}
else if(filename=="user.php"){
    yh[3].style.borderLeft = "crimson solid 5px";
}
else if(filename=="editUser.php"){
    yh[3].style.borderLeft = "crimson solid 5px";
}
else if(filename=="notifications.php"){
    yh[4].style.borderLeft = "crimson solid 5px";
}
else if(filename=="statistics.php"){
    yh[5].style.borderLeft = "crimson solid 5px";
}
else if(filename=="settings.php"){
    yh[6].style.borderLeft = "crimson solid 5px";
}
else if(filename=="logout.php"){
    yh[7].style.borderLeft = "crimson solid 5px";
}
else if(filename=="information.php"){
    menu[0].style.borderBottom = "crimson solid 0.2em";
}
else if(filename=="FAQs.php"){
    menu[1].style.borderBottom = "crimson solid 0.2em";
}

var showMoreButtons = document.getElementsByClassName("plus");
if(showMoreButtons.length>0){
    showMoreButtons[0].addEventListener('click', function() {
var description = document.getElementsByClassName("create");
description[0].style.display = 'block';
});
}



const buttonDelete = document.querySelectorAll(".button_header #delete");
if(buttonDelete.length>0){
    buttonDelete[0].addEventListener('click', function() {
    var deleteElement = document.getElementsByClassName("confirm_delete");
    deleteElement[0].style.display = 'block';
    var blur = document.getElementsByClassName("blur");
    blur[0].style.display = 'block';
    });
}
const buttonDrop = document.querySelectorAll(".button_header #drop");
if(buttonDrop.length>0){
    buttonDrop[0].addEventListener('click', function() {
        var dropElement = document.getElementsByClassName("confirm_drop");
        dropElement[0].style.display = 'block';
        var blur = document.getElementsByClassName("blur");
        blur[0].style.display = 'block';
        });
}
const logoutButton = document.querySelectorAll(".sidebar #logout");
if(logoutButton.length>0){
    logoutButton[0].addEventListener('click', function() {
    var logout = document.getElementsByClassName("confirm_logout");
    logout[0].style.display = 'block';
    var blur = document.getElementsByClassName("blur");
    blur[0].style.display = 'block';
    });
}
