
//for admin
function a_getTableValues(x){

    //for getting the ID# to the textbox
        var textbox1 = document.getElementById("transaction-id");
        var textbox2 = document.getElementById("user-id");
        var textbox3 = document.getElementById("book-id");
        var textbox4 = document.getElementById("borrow-date");
        var textbox5 = document.getElementById("return-date");
        var textbox6 = document.getElementById("approved");
        var textbox7 = document.getElementById("returned");

        var label1 = document.getElementById("transaction-label");
        var label2 = document.getElementById("user-label");
        label1.textContent  = "Transaction ID: " + x.cells[0].innerHTML;
        label2.textContent  = "User ID: " + x.cells[1].innerHTML;

        textbox1.value = x.cells[0].innerHTML;
        textbox2.value = x.cells[1].innerHTML;
        textbox3.value = x.cells[2].innerHTML;
        textbox4.value = x.cells[4].innerHTML;
        textbox5.value = x.cells[5].innerHTML;
        textbox6.value = x.cells[6].innerHTML;
        textbox7.value = x.cells[7].innerHTML;

    
    
    //for Alert // not that important
        var col1;
        var col2; 
        var col3; 
        var col4; 
        var col5;
        var col6;
        var col7;
    
        col1 = textbox1.value;
        col2 = textbox2.value;
        col3 = textbox3.value;
        col4 = textbox4.value;
        col5 = textbox5.value;
        col6 = textbox6.value;
        col7 = textbox7.value;
    
        var Data = col1 + " " + col2 + " " + col3 + " " + col4 + " " + col5 + " " + col6 + " " + col7;
        alert(Data);

    
    }