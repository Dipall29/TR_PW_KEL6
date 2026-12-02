(function () {
  'use strict';

  var rp = function (n) {
    return 'Rp ' + Number(n).toLocaleString('id-ID');
  };


  /* ---------- Menu mobile ---------- */
  var burger = document.getElementById('burger');
  var menu = document.getElementById('menu');

  if (burger && menu) {
    burger.addEventListener('click', function () {
      var open = menu.classList.toggle('open');
      burger.setAttribute('aria-expanded', open);
    });
  }


  /* ---------- Katalog: filter kategori + pencarian ---------- */
  var list = document.getElementById('list');

  if (list) {
    var cards = [].slice.call(list.querySelectorAll('.card'));
    var tabs = [].slice.call(document.querySelectorAll('.tab'));
    var search = document.getElementById('cari');
    var none = document.getElementById('kosong');
    var cat = 'all';

    var apply = function () {
      var q = search.value.trim().toLowerCase();
      var shown = 0;

      cards.forEach(function (card) {
        var cocokKategori = cat === 'all' || card.dataset.cat === cat;
        var cocokNama = card.dataset.name.indexOf(q) !== -1;
        var ok = cocokKategori && cocokNama;

        card.hidden = !ok;

        if (ok) {
          shown++;
        }
      });

      none.hidden = shown !== 0;
    };

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        tabs.forEach(function (x) {
          x.classList.remove('on');
        });

        tab.classList.add('on');
        cat = tab.dataset.cat;
        apply();
      });
    });

    search.addEventListener('input', apply);
    search.addEventListener('search', apply);
    apply();
  }


  /* ---------- Detail produk: ukuran, jumlah, pesan WhatsApp ---------- */
  var order = document.getElementById('order');

  if (order) {
    var qty = 1;
    var out = document.getElementById('qty');
    var total = document.getElementById('total');
    var btn = document.getElementById('wa-btn');
    var minus = document.getElementById('minus');
    var plus = document.getElementById('plus');
    var sizes = [].slice.call(order.querySelectorAll('input[name="size"]'));

    var update = function () {
      var chosen = order.querySelector('input[name="size"]:checked');

      if (!chosen) {
        return;
      }

      var sum = Number(chosen.dataset.price) * qty;

      out.textContent = qty;
      total.textContent = rp(sum);

      if (btn) {
        var msg = 'Halo Lattea Coffee, saya mau pesan:\n'
          + qty + 'x ' + order.dataset.name
          + ' (' + chosen.dataset.label + ') - ' + rp(sum);

        btn.href = 'https://wa.me/' + order.dataset.wa
          + '?text=' + encodeURIComponent(msg);
      }
    };

    minus.addEventListener('click', function () {
      if (qty > 1) {
        qty--;
        update();
      }
    });

    plus.addEventListener('click', function () {
      if (qty < 20) {
        qty++;
        update();
      }
    });

    sizes.forEach(function (input) {
      input.addEventListener('change', update);
    });

    update();
  }


  /* ---------- Kontak: teruskan ke WhatsApp ---------- */
  var form = document.getElementById('kontak-form');

  if (form) {
    form.addEventListener('submit', function (ev) {
      ev.preventDefault();

      var f = new FormData(form);
      var msg = 'Halo Lattea Coffee,\n'
        + 'Nama: ' + f.get('nama') + '\n'
        + 'No. HP: ' + f.get('hp') + '\n'
        + 'Pesan: ' + f.get('pesan');
      var wa = form.querySelector('button').dataset.wa;

      window.open('https://wa.me/' + wa + '?text=' + encodeURIComponent(msg), '_blank', 'noopener');
    });
  }
})();