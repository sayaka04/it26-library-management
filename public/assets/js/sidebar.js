

//For Side Bar Toggle
function show(){

    document.getElementById('sidebar-wrapper').classList.toggle('active');
    
    var mainContentOuterElements = document.getElementsByClassName('main-content-outer');
    for(var i = 0; i < mainContentOuterElements.length; i++){
        mainContentOuterElements[i].classList.toggle('active');
    }

    var mainContentImageElements = document.getElementsByClassName('main-content-img');
    for(var i = 0; i < mainContentOuterElements.length; i++){
        mainContentImageElements[i].classList.toggle('active');
    }

    var mainContentLogoElements = document.getElementsByClassName('main-content-logo');
    for(var i = 0; i < mainContentLogoElements.length; i++){
        mainContentLogoElements[i].classList.toggle('active');
    }
    
}


