(function (Drupal, once) {
  Drupal.behaviors.laikipiaServiceDirectory = {
    attach(context) {
      once('laikipia-service-directory', '[data-service-directory]', context).forEach((section) => {
        const search = section.querySelector('[data-service-search]');
        const input = search.querySelector('input');
        const empty = section.querySelector('[data-service-empty]');
        const cards = [...section.querySelectorAll('[data-service-card]')];
        const matchText = cards.map((card) => card.textContent.toLocaleLowerCase());

        function filterServices() {
          const terms = input.value.trim().toLocaleLowerCase().split(/\s+/);
          let hasResults = false;
          cards.forEach((card, index) => {
            const matched = terms.every((term) => matchText[index].includes(term));
            card.hidden = !matched;
            hasResults ||= matched;
          });
          empty.hidden = hasResults;
        }

        input.addEventListener('input', filterServices);
        search.hidden = false;
        filterServices();
      });
    },
  };
})(Drupal, once);
