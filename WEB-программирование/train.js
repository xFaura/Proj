document.addEventListener("submit", function (){
    const mas = document.getElementById("txt").value.split(",");
    let sum = 0;
    for (let index = 0; index < mas.length; index++) {
        sum += Number(mas[index]); 
    }
    alert(sum);
});