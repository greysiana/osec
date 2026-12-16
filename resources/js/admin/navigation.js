document.addEventListener('DOMContentLoaded', function(){
    const navbarAdminToggle = document.getElementById('navbarAdminToggle');
    const menuPopup = document.getElementById('menuPopup');
    navbarAdminToggle.addEventListener('click', function(){
        menuPopup.classList.toggle('active');
    });
})