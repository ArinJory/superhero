<div style="max-width:800px;margin:40px auto;font-family:Arial">
  <h2>Reporte 5: Buscar Superhéroes</h2>
  <input id="searchInput" type="text" placeholder="Escribe el nombre..." 
         style="width:100%;padding:10px;font-size:16px" />
  <ul id="results" style="list-style:none;padding:0;margin-top:12px"></ul>
</div>

<script>
(function(){
  const searchInput = document.getElementById('searchInput');
  const resultsEl = document.getElementById('results');
  let timer = null;

  function renderResults(items){
    resultsEl.innerHTML = '';
    if (!items.length) {
      resultsEl.innerHTML = '<li style="padding:8px;color:#666">No hay coincidencias</li>';
      return;
    }
    items.forEach(item => {
      const li = document.createElement('li');
      li.style.padding = '8px';
      li.style.borderBottom = '1px solid #eee';
      li.innerHTML = `
        <div style="display:flex;justify-content:space-between;align-items:center">
          <div><strong>${item.name}</strong></div>
          <div>
            <a href="superheroes/${item.id}/print" target="_blank" 
              style="padding:6px 10px;border:none;border-radius:4px;background:#1976d2;color:white;text-decoration:none">
              Imprimir poderes
            </a>
          </div>
        </div>`;
      resultsEl.appendChild(li);
    });
  }

  function doSearch(q){
    if (!q) { resultsEl.innerHTML = ''; return; }
    fetch('superheroes/ajax-search?q=' + encodeURIComponent(q))
      .then(r => r.json())
      .then(data => renderResults(data))
      .catch(err => console.error(err));
  }

  searchInput.addEventListener('input', e=>{
    clearTimeout(timer);
    timer = setTimeout(()=> doSearch(e.target.value), 300);
  });
})();
</script>
