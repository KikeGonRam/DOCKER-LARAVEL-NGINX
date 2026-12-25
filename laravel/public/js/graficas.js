/* Dibuja las gráficas de usuarios. Cada lienzo trae su tipo y sus datos en atributos. */
const COLORES = ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0', '#9966ff', '#ff9f40'];

const ESTILOS = {
    doughnut: { backgroundColor: COLORES, borderColor: '#fff' },
    line: { borderColor: '#4bc0c0', backgroundColor: 'rgba(75, 192, 192, 0.3)', fill: true, tension: 0.4 },
    bar: { backgroundColor: 'rgba(54, 162, 235, 0.8)', borderRadius: 8, maxBarThickness: 120 },
};

for (const lienzo of document.querySelectorAll('canvas[data-tipo]')) {
    const { tipo, etiquetas, totales } = lienzo.dataset;
    const circular = tipo === 'doughnut';

    new Chart(lienzo, {
        type: tipo,
        data: {
            labels: JSON.parse(etiquetas),
            datasets: [{ label: 'Usuarios', data: JSON.parse(totales), ...ESTILOS[tipo] }],
        },
        options: {
            maintainAspectRatio: false,
            animation: matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 600 },
            plugins: { legend: { display: circular, position: 'top' } },
            scales: circular ? {} : { y: { beginAtZero: true, ticks: { precision: 0 } } },
        },
    });
}
