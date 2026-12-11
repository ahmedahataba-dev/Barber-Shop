function TakeInfo(event){
   
    var fd = new FormData();
    const selectedRadio = document.querySelector('input[name="haircut"]:checked');
    fd.append("haircut", selectedRadio?.value ?? "");
    const selectedBeardRadio = document.querySelector('input[name="beard"]:checked');
    fd.append("beard", selectedBeardRadio?.value ?? "");

    const label = selectedRadio?.closest(".haircut-item");
    const price = parseInt(label?.querySelector(".haircut-price")?.getAttribute("value") ?? "0", 10) || 0;

    
    const beardprice = parseInt(selectedBeardRadio?.dataset.price ?? "0", 10) || 0;
    event.preventDefault();
    var totalprice = price + beardprice;
    fd.append("totalprice", totalprice);

    console.log({ price, beardprice, totalprice });

    
}