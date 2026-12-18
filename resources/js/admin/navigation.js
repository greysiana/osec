document.addEventListener('DOMContentLoaded', function(){
    const navbarAdminToggle = document.getElementById('navbarAdminToggle');
    const menuPopup = document.getElementById('menuPopup');
    navbarAdminToggle.addEventListener('click', function(){
        event.stopPropagation();
        menuPopup.classList.toggle('active');
    });
    menuPopup.addEventListener('click', function(event){
        event.stopPropagation();
    });
    document.addEventListener('click', function(){
        menuPopup.classList.remove('active');
    });
})