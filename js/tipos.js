
document.onreadystatechange = function () {
    if (document.readyState == 'complete'){
        startTime();
        loadDatePicker();
        getTipos();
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
    
    //document.getElementById("inputNewData").valueAsDate = new Date(nowdate.getFullYear(), nowdate.getMonth(), nowdate.getDate());
}

function getTipos() {
    fetch("../php/tipos.php")
    .then((Body) => {
        let data = Body.json()
        return data
    })
    .then ((data) => {
        let cmbTipo = document.getElementById("cmbTipo");
        let option;

        for (let i = 0; i < data.length; i++) {
            option = document.createElement("option");
            option.value = data[i].idtipo;
            option.innerHTML = data[i].tipo;
            cmbTipo.appendChild(option);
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
    let tipo = document.getElementById("cmbTipo").value;
    console.log(tipo);
    fetch("../php/itens.php?dataini=" + dataini + "&datafin=" + datafin + "&tipo=" + tipo)
    .then((Body) => {
        let data = Body.json()
        return data
    })
    .then ((data) => {
        fillTable(data);
        //console.log(data);
    })
    .catch((error) => {
        console.log(error)
    })
}

function fillTable(data) {
    let tbody = document.getElementById('tbody');
    tbody.innerHTML = '';
    let total = 0;
    
    for (i = 0; i < data.length -1; i++) {
        let tr = document.createElement('tr');
        
        tr.setAttribute('onclick', 'atualiza_item(this)');
        tr.setAttribute('title', 'Clique para editar')
        
        let td = document.createElement('td');
        td.innerText = data[i].iditem;
        tr.appendChild(td);
        
        td = document.createElement('td');
        td.innerText = data[i].data;
        tr.appendChild(td);
        
        td = document.createElement('td');
        td.innerText = data[i].item;
        tr.appendChild(td);
        

        td = document.createElement('td');
        td.style.setProperty('text-align', 'right');
        td.innerText = data[i].valor;
        total += parseFloat(data[i].valor);
        tr.appendChild(td);
        
        td = document.createElement('td');
        td.innerText = data[i].classe;
        tr.appendChild(td);
        
        tbody.appendChild(tr);
    }

    let tr = document.createElement("tr");

    let td = document.createElement("td");
    tr.appendChild(td);

    td = document.createElement("td");
    td.innerText = "Total do Tipo";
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
