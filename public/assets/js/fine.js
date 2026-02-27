
//for admin
function a_getTableValues(x){

    //for getting the ID# to the textbox
        let textbox1 = document.getElementById("fine-id");
        let textbox2 = document.getElementById("transaction-id");
        let textbox3 = document.getElementById("reason");
        let textbox4 = document.getElementById("amount");
        let textbox5 = document.getElementById("paid");

        let label1 = document.getElementById("fine-label");
        let label2 = document.getElementById("transaction-label");
        let label3 = document.getElementById("user-label");
        label1.textContent = "Fine ID: " + x.cells[0].innerHTML;
        label2.textContent = "Transaction ID: " + x.cells[1].innerHTML;
        label3.textContent = "User ID: " + x.cells[2].innerHTML;

        textbox1.value = x.cells[0].innerHTML;
        textbox2.value = x.cells[1].innerHTML;
        textbox3.value = x.cells[5].innerHTML;
        textbox4.value = x.cells[6].innerHTML;
        textbox5.value = x.cells[7].innerHTML;
    
    }