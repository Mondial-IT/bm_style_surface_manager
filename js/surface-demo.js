(function (Drupal, once) {
  Drupal.behaviors.bmSurfaceDemoColors = {
    attach(context) {
      const root = once('bm-surface-demo-colors', '.bm-style-surface-manager-demo-colors', context);
      if (!root.length) {
        return;
      }
      const container = root[0];
      const colors = [
        { level: 1, selector: '--surface-1' },
        { level: 2, selector: '--surface-2' },
        { level: 3, selector: '--surface-3' },
        { level: 4, selector: '--surface-4' },
      ];

      colors.forEach(({ level, selector }) => {
        const input = container.querySelector(`[data-surface-picker="${selector}"]`);
        if (!input) {
          return;
        }
        const update = (value) => {
          document.documentElement.style.setProperty(selector, value);
        };
        input.addEventListener('input', (e) => update(e.target.value));
      });
    },
  };
})(Drupal, once);
