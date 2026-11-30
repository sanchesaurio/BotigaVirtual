const seccio = document.getElementById('productes');
const titol = document.getElementById('productes-titol');
const llista = document.getElementById('productes-llista');
const enllacos = document.querySelectorAll('.enllac-categoria');
const detall =  document.getElementById('detall');

enllacos.forEach(function (enllac) {
    enllac.addEventListener('click', function (event) {
        event.preventDefault();
        carregarProductes(enllac.dataset.categoriaId, enllac.dataset.categoriaNom);
    });
});

async function carregarProductes(id, nom) {
    const resposta = await fetch('index.php?accio=productes&categoria_id=' + encodeURIComponent(id));

    if (!resposta.ok) {
        llista.innerHTML = '<p class="missatge">No s\'han pogut carregar els pòsters. Torna-ho a provar.</p>';
        seccio.hidden = false;
    }
    else
    {
        const html = await resposta.text();

        titol.textContent = nom;
        llista.innerHTML = html;
        seccio.hidden = false;
        seccio.scrollIntoView({ behavior: 'smooth' });
    }
}

//preguntar profesora, a catgories podem fer querySelectorAll perque els enllaços de les categories ha s'han carregat a la pagina, pero al voler llegir els enllaços de productes (que no s'han carregat) s'ha de escoltar la seccio a la que es troben, i a partir d'alla si es clica a un element html (com el preu per exemple) s'asocia al link final del producte.


llista.addEventListener('click', function (event) {
    const enllac = event.target.closest('.enllac-producte');
    if (!enllac) {
        return;
    }
    event.preventDefault();
    carregarDetall(enllac.dataset.producteId);
});

async function carregarDetall(id) {
    const resposta = await fetch('index.php?accio=producte&id=' + encodeURIComponent(id));
    if (!resposta.ok) {
        detall.innerHTML = '<p class="missatge">No s\'ha pogut carregar el pòster. Torna-ho a provar.</p>';
        detall.hidden = false;
    }
    const html = await resposta.text();
        
    detall.innerHTML = html;
    detall.hidden = false;
    detall.scrollIntoView({ behavior: 'smooth' });

}

detall.addEventListener('submit', async function (event) {
    event.preventDefault();

    const form = event.target;
    const missatge = detall.querySelector('.missatge-cabas');
    const resposta = await fetch('index.php?accio=cabas_processar', {
        method: 'POST',
        body: new FormData(form) 
    });
    
    if(resposta.ok)
    {
        const dades = await resposta.json();
        missatge.textContent = dades.missatge;
        document.getElementById('cabas-quantitat').textContent = dades.quantitat;
        document.getElementById('cabas-total').textContent = dades.total;
    }
    else
    {
        missatge.textContent = 'No s\'ha pogut afegir el producte al cabàs.';
    }
});