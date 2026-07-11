let idclasse = 0;
let iditem = 0;
let idtipo = 0;

document.onreadystatechange = function () {
    if (document.readyState == 'complete') {
        startTime();
        loadDatePicker();
        getItens();
        getClasses();
        getTipos();
        limpaCampos();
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
    
    document.getElementById("inputNewData").valueAsDate = new Date(nowdate.getFullYear(), nowdate.getMonth(), nowdate.getDate());
}

function getItens() {
    let dataini = document.getElementById("input_dataini").value;
    let datafin = document.getElementById("input_datafin").value;

    fetch("../php/itens.php?dataini=" + dataini + "&datafin=" + datafin)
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
    let i = 0;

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
        tr.appendChild(td);
        
        td = document.createElement('td');
        td.innerText = data[i].classe;
        tr.appendChild(td);
        
        td = document.createElement('td');
        td.innerText = data[i].tipo;
        tr.appendChild(td);
        
        td = document.createElement('td');
        td.style.display = "none";
        td.innerText = data[i].idclasse;
        tr.appendChild(td);
        
        td = document.createElement('td');
        td.style.display = "none";
        td.innerText = data[i].idtipo;
        tr.appendChild(td);
        
        tbody.appendChild(tr);
    }

    let tr = document.createElement('tr');

    let td = document.createElement("td");
    td.innerText = "Receitas";
    tr.appendChild(td);

    td = document.createElement('td');
    td.innerText = data[i].receitas;
    tr.appendChild(td);
    
    td = document.createElement("td");
    td.innerText = "Despesas";
    tr.appendChild(td);

    td = document.createElement('td');
    td.innerText = data[i].despesas;
    td.style.setProperty('text-align', 'right');
    tr.appendChild(td);
    
    td = document.createElement("td");
    td.innerText = "Saldo";
    tr.appendChild(td);

    td = document.createElement('td');
    td.innerText = data[i].saldo;
    tr.appendChild(td);
    
    tbody.appendChild(tr);
}

function novoItem() {
    document.getElementById("inputNewItem").focus()
    document.location.href = "#modalNovoItem"
}

function getClasses() {
    fetch("../php/classes.php")
    .then((Body) => {
        let data = Body.json()
        return data
    })
    .then ((data) => {
        let cmbNewClasse = document.getElementById("cmbNewClasse");
        let cmbEditClasse = document.getElementById("cmbEditClasse");
        let option;

        for (let i = 0; i < data.length; i++) {
            option = document.createElement("option");
            option.value = data[i].idclasse;
            option.innerHTML = data[i].classe;
            cmbNewClasse.appendChild(option);
        }
        
        for (let i = 0; i < data.length; i++) {
            option = document.createElement("option");
            option.value = data[i].idclasse;
            option.innerHTML = data[i].classe;
            cmbEditClasse.appendChild(option);
        }
        
    })
    .catch((error) => {
        console.log(error)
    })
}

function getTipos() {
    fetch("../php/tipos.php")
    .then((Body) => {
        let data = Body.json()
        return data
    })
    .then ((data) => {
        let cmbNewTipo = document.getElementById("cmbNewTipo");
        let cmbEditTipo = document.getElementById("cmbEditTipo");
        let option;

        for (let i = 0; i < data.length; i++) {
            option = document.createElement("option");
            option.value = data[i].idtipo;
            option.innerHTML = data[i].tipo;
            cmbNewTipo.appendChild(option);
        }
        
        for (let i = 0; i < data.length; i++) {
            option = document.createElement("option");
            option.value = data[i].idtipo;
            option.innerHTML = data[i].tipo;
            cmbEditTipo.appendChild(option);
        }
        
    })
    .catch((error) => {
        console.log(error)
    })
}

function saveNewItem() {
    let data = document.getElementById("inputNewData").value;
    let item = document.getElementById("inputNewItem").value;
    let valor = document.getElementById("inputNewValor").value;
    let classe = document.getElementById("cmbNewClasse").value;
    let tipo = document.getElementById("cmbNewTipo").value;

    fetch('../php/itens.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            data:data,
            item:item,
            valor:valor,
            classe:classe,
            tipo:tipo,
        })
    })
    .then(function(response) {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(function(data) {
        showMessage(data);
        getItens();
    })
    .catch(function(error) {
        console.log('Error: ', error);
    });

}

function limpaCampos(){
    document.getElementById("inputNewItem").value = ""
    document.getElementById("inputNewValor").value = ""
    
    document.getElementById("inputNewItem").focus()
}

function atualiza_item(row) {
    iditem = row.cells[0].innerText;
    idclasse = row.cells[6].innerText;
    idtipo = row.cells[7].innerText;
    
    let data = row.cells[1].innerText;
    const [day, month, year] = data.split('/');
    const date = new Date(year, month - 1, day); 

    document.getElementById("inputEditData").valueAsDate = date;
    document.getElementById("inputEditItem").value = row.cells[2].innerText;
    document.getElementById("inputEditValor").value = row.cells[3].innerText;
    document.getElementById("cmbEditClasse").value = idclasse;
    document.getElementById("cmbEditTipo").value = idtipo;

    document.location.href = "#modalAtualizaItem";
}

function showMessage(msg){
    document.getElementById('infoMessage').innerHTML = msg;
    document.location.href = '#modalInfo';
}

function updateItem() {
    let data = document.getElementById("inputEditData").value;
    let item = document.getElementById("inputEditItem").value;
    let valor = document.getElementById("inputEditValor").value;
    let classe = document.getElementById("cmbEditClasse").value;
    let tipo = document.getElementById("cmbEditTipo").value;

    fetch('../php/itens.php', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            data:data,
            item:item,
            valor:valor,
            classe:classe,
            tipo:tipo,
            iditem:iditem,
        })
    })
    .then(function(response) {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(function(data) {
        showMessage(data);
        getItens();
    })
    .catch(function(error) {
        console.log('Error: ', error);
    });
}

function relatorioMensal() {
    let dataini = document.getElementById("input_dataini"). value;
    let datafin = document.getElementById("input_datafin"). value;

    //window.open('../php/relatorio_mensal.php?dataini=' + dataini + "&datafin=" + datafin, 'window name', "modal=yes")
    window.open('../php/relatorio_mensal.php?dataini=' + dataini + "&datafin=" + datafin, 'target=_blank');

}

function relatorioAnual(){
    let dataini = document.getElementById("input_dataini").value;
    let datafin = document.getElementById("input_datafin").value;
    let ano = dataini.split("-")[0];
    
    //window.open('../php/relatorio_anual.php?ano=' + ano, 'window name', "modal=yes");
    window.open('../php/relatorio_anual.php?ano=' + ano, 'target=_blank');
}
