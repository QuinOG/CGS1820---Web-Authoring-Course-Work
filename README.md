<div align="center">

# CGS1820 Web Authoring Coursework

**15 weekly web authoring modules and a 6-page travel blog final project built with HTML5, CSS3, vanilla JavaScript, PHP, and Bootstrap.**

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![Bootstrap 3](https://img.shields.io/badge/Bootstrap-3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)

[Final project](#final-project) · [Weekly modules](#weekly-modules) · [View locally](#view-locally)

</div>

---

This repository archives all 15 weekly assignments and the multi-page final project created by Quinlan Davis for CGS1820 (Web Authoring, 2024).

## Final project (`final_project/`)

A 6-page **Travel Blog** site styled with glassmorphism CSS (`styles.css`, `styles2.css`, `tables.css`, `tablesb.css`, `tablesc.css`) and page-level SEO metadata:

| Page | Content |
| --- | --- |
| `final_project/index.html` | Home page covering Antelope Canyon, Kootenai River, and an SEO overview section. |
| `final_project/page2.html` | Travel posts for Antelope Canyon, Kootenai River, Horseshoe Bend, and the Grand Canyon. |
| `final_project/page3.html` | National Park Patches shop layout. |
| `final_project/page3b.html` | Data table ranking US states by number of National Parks. |
| `final_project/page3c.html` | Compressed table layout of the National Parks ranking. |
| `final_project/page4.html` | Placeholder page marked "Coming Soon!". |

## Weekly modules

<details open>
<summary>Modules 1 through 15</summary>

| Module | Title / Topic | Stack |
| --- | --- | --- |
| `Mod1` | Basic HTML headings (`h1` through `h3`) and inline-styled paragraphs (extensionless HTML file) | HTML |
| `mod2/` | Base HTML, CSS, and JavaScript page template | HTML, CSS, JS |
| `mod3/` | Florida's State Parks static page with gallery images | HTML, CSS |
| `mod4/` | Favorite Holidays page with custom stylesheet and favicon | HTML, CSS |
| `mod5/` | CSS box model exercise | HTML, CSS |
| `mod6/` | My Dinosaur Assignment (5-page site with navigation) | HTML, CSS |
| `mod7/` | Secret Florida Vacation Spots | HTML, CSS |
| `mod8/` | Semantic HTML layout (Stories by Washington Irving) | HTML5, CSS |
| `mod9/` | Florida's State Parks rebuilt with expanded CSS layout | HTML, CSS |
| `mod10/` | Books by Ray Bradbury with cover gallery | HTML, CSS |
| `mod11/` | Styled HTML data table example | HTML, CSS |
| `mod12/` | HTML form submitting POST data to `results.php` with sanitized output | HTML, CSS, PHP |
| `mod13/` | Multi-page branching link exercise (`index.html`, `yes.html`, `no.html`) | HTML, CSS |
| `mod14/` | Treble Clef Music Store interactive instrument toggle (`mod14/js/scripts.js`) | HTML, CSS, JS |
| `mod15/` | Image Art Gallery storefront (`index.html`, `buy.html`, `reciept.html`) passing selections via `localStorage` | HTML, Bootstrap 3, jQuery |

</details>

## View locally

### Static modules and final project

Serve the repository root with any local static server (or open any module's `index.html` directly in a browser):

```bash
git clone https://github.com/QuinOG/CGS1820---Web-Authoring-Course-Work.git
cd CGS1820---Web-Authoring-Course-Work
python -m http.server 8000
```

Then open `http://localhost:8000/final_project/` or any module folder (`http://localhost:8000/mod15/`).

### Module 12 (PHP form handler)

`mod12/results.php` requires PHP to process form submissions:

```bash
cd mod12
php -S localhost:8000
```
