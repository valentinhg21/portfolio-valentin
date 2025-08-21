const dateFormat = date =>  {
    const dia = date.getDate().toString().padStart(2, '0');
    const mes = (date.getMonth() + 1).toString().padStart(2, '0');
    const ano = date.getFullYear();
    return `${dia}/${mes}/${ano}`;
}
const currentDate = () =>  {
    const date = new Date();
    const dia = date.getDate().toString().padStart(2, '0');
    const mes = (date.getMonth() + 1).toString().padStart(2, '0');
    const ano = date.getFullYear();
    
    // Obtiene la fecha actual en formato "dd/mm/yyyy"
    const current = `${dia}/${mes}/${ano}`;
    
    // Calcula la siguiente fecha
    const nextDate = new Date(date);
    nextDate.setDate(date.getDate() + 1); // Incrementa el día en 1
    const nextDia = nextDate.getDate().toString().padStart(2, '0');
    const nextMes = (nextDate.getMonth() + 1).toString().padStart(2, '0');
    const nextAno = nextDate.getFullYear();
    const next = `${nextDia}/${nextMes}/${nextAno}`;
    
    // Objeto con las fechas
    const dateObj = {
        current: current,
        next: next
    };

    return dateObj
}



const setupCalendar = (ingreso, salida) => {
    const inputIngreso = document.getElementById(ingreso);
    const inputSalida = document.getElementById(salida);
    inputSalida.addEventListener('focus', e => {
        inputIngreso.click();
    })
    const fpReserva = flatpickr(inputIngreso, {
        locale: "es",
        mode: "range",
        minDate: "today",
        dateFormat: "d/m/Y",
        position: "below",

        onReady: function(selectedDates, dateStr, instance) {

            const dates = currentDate();
            instance.setDate([dates.current, dates.next], true); 
            inputIngreso.value = dates.current
        },
        onClose: function(selectedDates, dateStr, instance) {
            if (selectedDates.length === 1) {
                inputSalida.value = dateFormat(selectedDates[0]);
            } else if (selectedDates.length === 2) {
                inputSalida.value = dateFormat(selectedDates[1]);
                inputIngreso.value = dateFormat(selectedDates[0]);
    
                const diferencia = Math.abs(selectedDates[1] - selectedDates[0]);
                const diasDiferencia = Math.ceil(diferencia / (1000 * 60 * 60 * 24));
                inputSalida.dataset.total = diasDiferencia;
            }
        }
    });
}

const countDay = (ingreso, salida)  => {
    const fechaIngreso = new Date(ingreso);
    const fechaSalida = new Date(salida);
    // Calcula la diferencia en milisegundos entre las fechas
    const diferencia = fechaSalida.getTime() - fechaIngreso.getTime();

    // Convierte la diferencia de milisegundos a días
    const diasDiferencia = diferencia / (1000 * 3600 * 24);

    console.log("Número de días entre las fechas: " + diasDiferencia);
}