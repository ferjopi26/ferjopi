
document.onreadystatechange = function () {
    if (document.readyState == 'complete'){
        startTime();
        loadDatePicker();
        getClasses();
    }
}

function startTime() {
    const today = new Date();
    let h = today.getHours();
    let m = today.getMinutes();
    let s = today.getSeconds();
    
    // Add a leading zero to numbers less than 10
    m = checkTime(m);
    s = checkTime(s);
    
    // Update the content of the 'clock' element
    document.getElementById('clock').innerHTML = h + ":" + m + ":" + s;
    
    // Call the function again after 500 milliseconds (half a second)
    // using setTimeout for continuous updates
    setTimeout(startTime, 500); 
}

function checkTime(i) {
    if (i < 10) {
        i = "0" + i; // add zero in front of numbers < 10
    }
    return i;
}

function loadDatePicker() {
    var nowdate = new Date();
    var today = nowdate.getFullYear() + '-' + (nowdate.getMonth() + 1) + '-' + nowdate.getDate();
    
    var monthStartDay = new Date(nowdate.getFullYear(), nowdate.getMonth(), 1);
    var monthEndDay = new Date(nowdate.getFullYear(), nowdate.getMonth() + 1, 0);

    document.getElementById("input_dataini").valueAsDate = monthStartDay;
    document.getElementById("input_datafin").valueAsDate = monthEndDay;
    
}

function getClasses() {
    fetch("../php/classes.php")
    .then((Body) => {
        let data = Body.json()
        return data
    })
    .then ((data) => {
        let cmbClasse = document.getElementById("cmbClasse");
        let option;

        for (let i = 0; i < data.length; i++) {
            option = document.createElement("option");
            option.value = data[i].idclasse;
            option.innerHTML = data[i].classe;
            cmbClasse.appendChild(option);
        }
        getItens();
    })
    .catch((error) => {
        console.log(error)
    })
    
}

function getItens() {
    let dataini = document.getElementById("input_dataini").value;
    let datafin = document.getElementById("input_datafin").value;
    let classe = document.getElementById("cmbClasse").value;

    fetch("../php/itens.php?dataini=" + dataini + "&datafin=" + datafin + "&classe=" + classe)
    .then((Body) => {
        let data = Body.json()
        return data
    })
    .then ((data) => {
        if (data.length == 1) {
            fillEmptyRow()
        }
        else {
            fillTable(data);
        }
    })
    .catch((error) => {
        console.log(error)
    })
}

function fillTable(data) {
    let tbody = document.getElementById("tbody");

    let total = 0;
    
    tbody.innerHTML = "";

    for (let i = 0; i < data.length-1; i++) {
        let tr = document.createElement("tr");

        let td = document.createElement("td");
        td.style.setProperty('text-align', 'right');
        td.style.setProperty('width', '5rem');
        td.innerText = data[i].iditem;
        tr.appendChild(td);

        td = document.createElement("td");
        td.style.setProperty('width', '10rem');
        td.innerText = data[i].data;
        tr.appendChild(td);

        td = document.createElement("td");
        td.innerText = data[i].item;
        tr.appendChild(td);

        td = document.createElement("td");
        td.style.setProperty('text-align', 'right');
        td.style.setProperty('width', '10rem');
        td.innerText = data[i].valor;
        tr.appendChild(td);
        total += parseFloat(data[i].valor);

        td = document.createElement("td");
        td.style.setProperty('width', '10rem');
        td.innerText = data[i].tipo;
        tr.appendChild(td);

        tbody.appendChild(tr);
    }

    let tr = document.createElement("tr");

    let td = document.createElement("td");
    tr.appendChild(td);

    td = document.createElement("td");
    td.innerText = "Total da Classe";
    tr.appendChild(td);

    td = document.createElement("td");
    tr.appendChild(td);

    td = document.createElement("td");
    td.style.setProperty('text-align', 'right');
    td.innerText = total.toFixed(2);
    tr.appendChild(td);

    td = document.createElement("td");
    tr.appendChild(td);

    tbody.appendChild(tr);
}

function fillEmptyRow() {
    let tbody = document.getElementById("tbody");
    tbody.innerHTML = "";

    let tr = document.createElement("tr");

    let td = document.createElement("td");
    td.style.setProperty('colspan', '2');
    td.style.setProperty('width', '5rem');
    td.innerText = "";
    tr.appendChild(td);

    td = document.createElement("td");
    td.style.setProperty('width', '10rem');
    td.innerText = " ";
    tr.appendChild(td);

    td = document.createElement("td");
    td.innerText = "";
    tr.appendChild(td);

    td = document.createElement("td");
    td.style.setProperty('text-align', 'right');
    td.style.setProperty('width', '10rem');
    td.innerText = " ";
    tr.appendChild(td);
    
    td = document.createElement("td");
    td.style.setProperty('width', '10rem');
    td.innerText = " ";
    tr.appendChild(td);

    tbody.appendChild(tr);
}

function novaClasse() {
    document.location.href = "#modalNovaClasse";
}
