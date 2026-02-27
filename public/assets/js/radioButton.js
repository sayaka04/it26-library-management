function hideShowDiv(val){
    if (val == 1){
        document.getElementById('HideShowDiv').style.display='none';
    }
    else if (val == 2){
        document.getElementById('HideShowDiv').style.display='block';
    }
}



function hideShowDiv_v2(val){
    if (val == 1){
        document.getElementById('HideShowDiv1').style.display='block';
        document.getElementById('HideShowDiv2').style.display='none';
        document.getElementById('HideShowDiv3').style.display='none';
    }
    else if (val == 2){
        document.getElementById('HideShowDiv1').style.display='none';
        document.getElementById('HideShowDiv2').style.display='block';
        document.getElementById('HideShowDiv3').style.display='none';
    }
    else if (val == 3){
        document.getElementById('HideShowDiv1').style.display='none';
        document.getElementById('HideShowDiv2').style.display='none';
        document.getElementById('HideShowDiv3').style.display='block';
    }
}