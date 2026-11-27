# Changelog — MathJax for OJS (mathJaxRender)

This branch supports **OJS 3.3**. OJS 3.4 and 3.5 are served by the 2.x releases.

## 1.1.0.13 — 2026-11-27

- Interface languages the plugin does not ship now show the English texts instead of raw
  `##…##` keys, in the plugin list and the settings form.
- Installed on OJS 3.4 or 3.5, this package now stays off and the site keeps working (before,
  OJS 3.4 still ran it). When upgrading OJS, install the 3.4–3.5 package.
- After an update, OJS 3.3 no longer keeps using its old compiled copy of the plugin's texts.
- `version.xml` states the OJS line the package is for (3.3).
- Readme: updating and upgrading steps; Turkish menu names and the Turkish name of the HTML
  Article Galley plugin corrected.

## 1.1.0.12 — 2026-10-11

First public release.

- Renders inline `\( ... \)` and display `$$ ... $$` / `\[ ... \]` TeX formulas in article titles, abstracts,
  references, the *How to cite* box, issue and search listings and HTML full texts.
- Runs MathJax in safe mode: links written in formulas are limited to http and https, and the
  class, id and style macros are restricted.
- Per-journal settings: the pages MathJax is loaded on, a bundled self-hosted MathJax 3.2.2 copy
  (default) or the jsDelivr CDN, optional single-dollar inline math, optional MathML and AsciiMath
  input.
- Typesets content that a page inserts after it has loaded, such as the citation formats of the
  *How to cite* box.
- Optional rendering in the editorial interface (experimental, off by default); rich-text editors
  are never typeset.
- Settings form and plugin description in English, Spanish and Turkish.
- Readme in English and Turkish, with screenshots, tested versions, external requests and upgrade
  notes.
