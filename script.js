function validateMenuForm() {
    let name = document.querySelector("input[name='name']").value;
    let category = document.querySelector("input[name='category']").value;
    let price = document.querySelector("input[name='price']").value;

    if (name === "" || category === "" || price === "") {
        alert("Please fill in all Menu fields!");
        return false;
    }
    return true;
}

function validateOrderForm() {
    let customer = document.querySelector("input[name='customer_name']").value;
    let item = document.querySelector("select[name='menu_item_id']").value;
    let quantity = document.querySelector("input[name='quantity']").value;

    if (customer === "" || item === "" || quantity === "") {
        alert("Please fill in all Order fields!");
        return false;
    }
    return true;
}
