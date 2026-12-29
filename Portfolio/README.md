# Rajeswari S — Portfolio

A light, editorial portfolio built with **React 18 + Vite**. No paid libraries, no backend, no Claude account needed — once built, it is a plain static website you can host anywhere for free.

---

## 1. Run it on your computer

1. Install **Node.js 18 or newer** from https://nodejs.org (LTS).
2. Extract the ZIP and open the `rajeswari-portfolio` folder in **VS Code**.
3. Open the VS Code terminal (**Terminal → New Terminal**) and run:

```bash
npm install      # first time only
npm run dev      # starts a preview at http://localhost:5173
```

Edits to files appear instantly in the browser.

## 2. Publish it for free (Netlify Drop)

```bash
npm run build
```

This creates a `dist` folder. Go to **https://app.netlify.com/drop** and drag the whole `dist` folder onto the page. You get a live URL in seconds (create a free Netlify account to keep it and rename the URL). To update later, build again and drag the new `dist` folder onto your site's **Deploys** tab.

The `dist` folder also works on GitHub Pages, Vercel, Hostinger/cPanel — just upload its contents.

---

## 3. Where to edit things

| What | File |
| --- | --- |
| Name, photo, intro, about text, email, LinkedIn, GitHub | `src/data/profile.js` |
| All 11 projects (text, tech, role, links, screenshots) | `src/data/projects.js` |
| UI/UX gallery + posters / promotions / T-shirt designs | `src/data/designs.js` |
| Experience timeline | `src/data/experience.js` |
| Skills cards | `src/components/Skills.jsx` (the `GROUPS` list) |
| Colours and fonts | top of `src/styles/base.css` (`:root`) |

Leave any text as `''` to hide it. LinkedIn and GitHub buttons appear automatically once you fill in their URLs.

### Your profile photo
Save it as `public/images/profile/profile.jpg`, then in `src/data/profile.js` set:
```js
photo: './images/profile/profile.jpg',
```

### Adding project screenshots
1. Copy images into that project's folder, e.g. `public/images/projects/worklent/candidate-dashboard.png`
2. In `src/data/projects.js`, add them to the project's `gallery`:
```js
gallery: [
  { src: './images/projects/worklent/candidate-dashboard.png', caption: 'Candidate dashboard', device: 'desktop' },
  { src: './images/projects/worklent/offer-letter.png',        caption: 'Offer letter flow',  device: 'desktop' },
],
```
`device` can be `'mobile'` (shown in a phone frame), `'desktop'` or `'design'` (Figma boards).

3. To show real screens on the project's **card cover** too, list them in `cover.screens` (first image = main frame):
```js
cover: { variant: 'recruit-board', accent: '#6A4BD6', tint: '#F0ECFC', screens: ['./images/projects/worklent/candidate-dashboard.png'] },
```
Once a project has screenshots of a device type, the dashed placeholder slots for that type disappear. Once `cover.screens` has images, the "Preview mockup" tag disappears.

Tip: export mobile screens at 1080×2340 (or any 9:19.5 ratio) and desktop screens at 1440×900 so they fit the frames nicely.

### Adding posters / T-shirt designs
Put the image in `public/images/graphics/` and add a line to `graphicDesigns` in `src/data/designs.js`:
```js
{ title: 'T-shirt design — Summer', tag: 'Apparel', src: './images/graphics/tshirt-summer.jpg' },
```

### Filling in case-study sections
Each project has optional `objective`, `process`, `flows`, `implementation` and `learnings` fields. Empty ones are hidden, so the case study only shows what you've written. `contributions` is split into `design`, `frontend`, `ios`, `backend` and `deployment` — this also drives the contribution map in the Experience section.

---

## 4. Project structure

```
public/
  favicon.svg
  _redirects                 Netlify fallback
  images/profile/            your photo
  images/projects/<slug>/    screenshots per project
  images/graphics/           posters & promotions
src/
  data/                      ← all your content lives here
  components/                Nav, Hero, About, Skills, Work, ProjectCard,
                             ProjectCover (11 unique cover layouts), Showcase,
                             DesignGallery, Experience, Contact, Footer,
                             Lightbox, primitives (Img, Phone, Browser, icons)
  pages/                     Home, ProjectDetail (case study)
  styles/                    base.css, sections.css, covers.css
```

Routing uses URL hashes (`#/project/kovahouse`), so every page works on any static host without server configuration.

## 5. Notes

- Several gallery images and two project covers load directly from your Behance account. If you ever remove them from Behance, the site shows a neutral "Image unavailable" tile instead of a broken image — but for a fully self-contained site, download them and put them in `public/images/`.
- The contact form opens the visitor's email app with the message pre-filled (no server needed).
