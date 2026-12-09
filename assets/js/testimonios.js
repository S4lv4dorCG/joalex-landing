/* =========================================================
   JOALEX — Fuente única de Testimonios (2026)
   Comparte los mismos testimonios entre:
   - historias-que-inspiran.html (carrusel completo + modal)
   - index.html ("Experiencias que nos respaldan")

   Para agregar un nuevo testimonio permanente para todos los
   visitantes, añádelo al inicio del arreglo DEFAULT_TESTIMONIOS.
   ========================================================= */
(function (window) {
  'use strict';

  var STORAGE_KEY = 'joalex_testimonios_v1';
  var MAX_ITEMS = 20;

  var DEFAULT_TESTIMONIOS = [
    {
      nombre: 'Carlos M.',
      vehiculo: 'VW Taos',
      comentario:
        'Josue se encargó de todo el trámite. Logró conseguirme un crédito con tasa preferencial y el auto me lo entregaron impecable. ¡Súper recomendado!',
      rating: 5
    },
    {
      nombre: 'Ana L.',
      vehiculo: 'Mazda 3',
      comentario:
        'Buscaba un modelo muy específico y además de encontrarlo, conseguimos un precio mejor que en agencia. Da mucha confianza tratar con un profesional.',
      rating: 5
    },
    {
      nombre: 'Roberto G.',
      vehiculo: 'Kia Forte',
      comentario:
        'Evité tener que ir a perder el tiempo a un montón de lugares. Josue me mandó las opciones, escogimos la mejor, aprobó mi crédito y ¡listo! Súper fácil.',
      rating: 5
    }
  ];

  function readSaved() {
    try {
      var raw = window.localStorage.getItem(STORAGE_KEY);
      if (!raw) return [];
      var parsed = JSON.parse(raw);
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  }

  function writeSaved(list) {
    try {
      window.localStorage.setItem(STORAGE_KEY, JSON.stringify(list.slice(0, MAX_ITEMS)));
    } catch (e) {
      // Sin almacenamiento local disponible
    }
  }

  function normalize(item) {
    var r = parseInt(item && item.rating, 10);
    if (isNaN(r) || r < 1 || r > 5) r = 5;
    return {
      nombre: String((item && item.nombre) || '').trim(),
      vehiculo: String((item && item.vehiculo) || '').trim(),
      comentario: String((item && item.comentario) || '').trim().replace(/^["“]+|["”]+$/g, ''),
      rating: r
    };
  }

  function getAll() {
    var saved = readSaved().map(normalize).filter(function (t) {
      return t.nombre && t.comentario;
    });
    return saved.concat(DEFAULT_TESTIMONIOS).slice(0, MAX_ITEMS);
  }

  function add(item) {
    var clean = normalize(item);
    if (!clean.nombre || !clean.comentario) return getAll();
    var saved = readSaved();
    saved.unshift(clean);
    writeSaved(saved);
    return getAll();
  }

  function getInitials(nombre) {
    var parts = String(nombre || '')
      .trim()
      .split(/\s+/)
      .filter(Boolean);
    if (!parts.length) return 'JX';
    if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
    return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
  }

  function renderStarsSvg(rating) {
    var r = parseInt(rating, 10) || 5;
    var html = '';
    for (var i = 0; i < 5; i++) {
      if (i < r) {
        html +=
          '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
      } else {
        html +=
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
      }
    }
    return html;
  }

  function formatVehiculo(vehiculo) {
    var v = String(vehiculo || '').trim();
    if (!v) return '';
    return /^adquiri[oó]/i.test(v) ? v : 'Adquirió un ' + v;
  }

  function renderHistoriasTrack(trackEl) {
    if (!trackEl) return;
    var items = getAll();
    trackEl.innerHTML = '';

    items.forEach(function (t) {
      var card = document.createElement('div');
      card.className = 'testimonio-card';

      var ratingDiv = document.createElement('div');
      ratingDiv.className = 'testimonio-rating';
      ratingDiv.setAttribute('aria-label', t.rating + ' de 5 estrellas');
      ratingDiv.innerHTML = renderStarsSvg(t.rating);

      var textoP = document.createElement('p');
      textoP.className = 'testimonio-texto';
      textoP.textContent = '"' + t.comentario + '"';

      var autorDiv = document.createElement('div');
      autorDiv.className = 'testimonio-autor';

      var nombreStrong = document.createElement('strong');
      nombreStrong.textContent = t.nombre;
      autorDiv.appendChild(nombreStrong);

      var vehText = formatVehiculo(t.vehiculo);
      if (vehText) {
        var vehSpan = document.createElement('span');
        vehSpan.textContent = vehText;
        autorDiv.appendChild(vehSpan);
      }

      card.appendChild(ratingDiv);
      card.appendChild(textoP);
      card.appendChild(autorDiv);
      trackEl.appendChild(card);
    });
  }

  function renderHomeGrid(gridEl, maxCount) {
    if (!gridEl) return;
    var limit = maxCount || 3;
    var items = getAll().slice(0, limit);
    gridEl.innerHTML = '';

    items.forEach(function (t) {
      var article = document.createElement('article');
      article.className = 'jx-testimonial-card';

      var avatar = document.createElement('div');
      avatar.className = 'jx-testimonial-avatar';
      avatar.setAttribute('aria-hidden', 'true');
      avatar.textContent = getInitials(t.nombre);

      var body = document.createElement('div');
      body.className = 'jx-testimonial-body';

      var quote = document.createElement('p');
      quote.className = 'jx-testimonial-quote';
      quote.textContent = '\u201C' + t.comentario + '\u201D';

      var foot = document.createElement('div');
      foot.className = 'jx-testimonial-foot';

      var authorWrap = document.createElement('div');
      authorWrap.className = 'jx-testimonial-author-wrap';

      var author = document.createElement('span');
      author.className = 'jx-testimonial-author';
      author.textContent = '\u2014 ' + t.nombre;
      authorWrap.appendChild(author);

      var vehText = formatVehiculo(t.vehiculo);
      if (vehText) {
        var veh = document.createElement('span');
        veh.className = 'jx-testimonial-vehicle';
        veh.textContent = vehText;
        authorWrap.appendChild(veh);
      }

      var stars = document.createElement('div');
      stars.className = 'jx-stars';
      stars.setAttribute('aria-label', t.rating + ' de 5 estrellas');
      stars.innerHTML = renderStarsSvg(t.rating);

      foot.appendChild(authorWrap);
      foot.appendChild(stars);

      body.appendChild(quote);
      body.appendChild(foot);

      article.appendChild(avatar);
      article.appendChild(body);
      gridEl.appendChild(article);
    });
  }

  window.JoalexTestimonios = {
    STORAGE_KEY: STORAGE_KEY,
    DEFAULT_TESTIMONIOS: DEFAULT_TESTIMONIOS,
    getAll: getAll,
    add: add,
    getInitials: getInitials,
    renderStarsSvg: renderStarsSvg,
    renderHistoriasTrack: renderHistoriasTrack,
    renderHomeGrid: renderHomeGrid
  };
})(window);
