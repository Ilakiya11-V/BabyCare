let quantity = 1;

function increaseQty(){
    quantity++;
    document.getElementById("qty").innerHTML = quantity;
}

function decreaseQty(){
    if(quantity > 1){
        quantity--;
        document.getElementById("qty").innerHTML = quantity;
    }
}