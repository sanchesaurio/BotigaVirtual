const seccio = document.getElementById('productes');
const titol = document.getElementById('productes-titol');
const llista = document.getElementById('productes-llista');
const enllacos = document.querySelectorAll('.enllac-categoria');

enllacos.forEach(function (enllac) {
    enllac.addEventListener('click', function (event) {
        event.preventDefault();
        carregarProductes(enllac.dataset.categoriaId, enllac.dataset.categoriaNom);
    });
});

async function carregarProductes(id, nom) {
    try {
        const resposta = await fetch('index.php?accio=productes&categoria_id=' + encodeURIComponent(id));

        if (!resposta.ok) {
            throw new Error('Error ' + resposta.status);
        }

        const html = await resposta.text();

        titol.textContent = nom;
        llista.innerHTML = html;
        seccio.hidden = false;
        seccio.scrollIntoView({ behavior: 'smooth' });
    } catch (error) {
        llista.innerHTML = '<p class="missatge">No s\'han pogut carregar els pòsters. Torna-ho a provar.</p>';
        seccio.hidden = false;
    }
}