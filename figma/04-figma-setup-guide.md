# Figma Setup Guide — Pak Rentals

Step-by-step instructions to build the Figma file from these specs.

---

## Step 1 — Create the File

1. Open Figma → New File
2. Rename it: **"Pak Rentals — Design System"**
3. Create these pages:
   - `🎨 Design Tokens`
   - `🧩 Components`
   - `📱 Desktop Screens`
   - `📲 Mobile Screens`
   - `🔲 Overlays`

---

## Step 2 — Set Up Design Tokens (Styles)

### Color Styles
Go to `🎨 Design Tokens` page → create these as Figma Color Styles:

**Background**
- `bg/base`    → `#030712`
- `bg/surface` → `#0A0F1E`
- `bg/glass`   → `rgba(15,23,42,0.40)`

**Border**
- `border/glass` → `rgba(255,255,255,0.08)`
- `border/glow`  → `rgba(56,189,248,0.30)`

**Text**
- `text/primary`   → `#FFFFFF`
- `text/secondary` → `#94A3B8`
- `text/muted`     → `#64748B`

**Accent**
- `accent/cyan`   → `#00F2FE`
- `accent/blue`   → `#4FACFE`
- `accent/purple` → `#A18CD1`
- `accent/pink`   → `#FBC2EB`

**Status**
- `status/success` → `#10B981`
- `status/warning` → `#F59E0B`
- `status/danger`  → `#EF4444`

**Gradients** (use Figma gradient fills)
- `gradient/primary` → `135° #00C6FF → #0072FF`
- `gradient/text`    → `90° #00F2FE → #A18CD1 → #FBC2EB`
- `gradient/hero-bg` → `135° #0F1F3D → #1A2D50`

### Text Styles
Install fonts first: **Outfit** and **Plus Jakarta Sans** from Google Fonts.

Create these Text Styles:

| Style Name          | Font                    | Size | Weight | Color     |
|---------------------|-------------------------|------|--------|-----------|
| `heading/h1`        | Outfit                  | 72px | 800    | #FFFFFF   |
| `heading/h2`        | Outfit                  | 48px | 700    | #FFFFFF   |
| `heading/h3`        | Outfit                  | 30px | 700    | #FFFFFF   |
| `heading/h4`        | Outfit                  | 24px | 700    | #FFFFFF   |
| `heading/h5`        | Outfit                  | 20px | 700    | #FFFFFF   |
| `body/xl`           | Plus Jakarta Sans       | 20px | 300    | #94A3B8   |
| `body/lg`           | Plus Jakarta Sans       | 16px | 400    | #FFFFFF   |
| `body/md`           | Plus Jakarta Sans       | 15px | 400    | #FFFFFF   |
| `body/base`         | Plus Jakarta Sans       | 14px | 400    | #94A3B8   |
| `body/sm`           | Plus Jakarta Sans       | 13px | 400    | #94A3B8   |
| `body/xs`           | Plus Jakarta Sans       | 12px | 400    | #64748B   |
| `label/uppercase`   | Plus Jakarta Sans       | 13px | 600    | #94A3B8   |
| `label/tiny`        | Outfit                  | 10px | 700    | #64748B   |
| `btn/label`         | Outfit                  | 14px | 600    | #FFFFFF   |

### Effect Styles
Create these as Figma Effect Styles:

| Style Name        | Type          | Values                                              |
|-------------------|---------------|-----------------------------------------------------|
| `shadow/glass`    | Drop Shadow   | x:0 y:8 blur:32 spread:0 rgba(0,0,0,0.37)          |
| `shadow/card-hover` | Drop Shadow | x:0 y:20 blur:40 spread:-10 rgba(0,242,254,0.15)   |
| `shadow/btn-primary` | Drop Shadow | x:0 y:4 blur:15 spread:0 rgba(0,114,255,0.30)      |
| `glow/cyan`       | Drop Shadow   | x:0 y:0 blur:20 spread:0 rgba(0,242,254,0.30)      |
| `glow/purple`     | Drop Shadow   | x:0 y:0 blur:20 spread:0 rgba(161,140,209,0.30)    |
| `glow/pink`       | Drop Shadow   | x:0 y:0 blur:20 spread:0 rgba(251,194,235,0.30)    |
| `blur/glass`      | Background Blur | blur:24px                                         |
| `blur/navbar`     | Background Blur | blur:20px                                         |

---

## Step 3 — Build Components

Go to `🧩 Components` page. Build each component as a Figma Component (Ctrl+Alt+K).

### Order to build:
1. **StatusBadge** (simplest — just text + border)
2. **InputLabel**
3. **InputField** (with focus variant)
4. **ButtonPrimary** (with sm/md/lg sizes + hover state)
5. **ButtonOutline** (with hover state)
6. **CityTag**
7. **AlertBanner** (success + error variants)
8. **ChatBubble** (sent + received variants)
9. **GlassPanel** (base component)
10. **GlassCard** (with hover state)
11. **UserDropdown**
12. **StatCard** (cyan/purple/pink variants)
13. **CategoryCard**
14. **ListingCard**
15. **BookingCard**
16. **SearchBar**
17. **ProgressStepper** (3 steps, active/inactive states)
18. **AdminSidebar**
19. **Navbar** (logged-out + logged-in variants)

### Tips for glass effect in Figma:
- Set fill to `rgba(15,23,42,0.40)`
- Add **Background Blur** effect: `24px`
- Add border: `1px inside rgba(255,255,255,0.08)`
- Add drop shadow: `shadow/glass` style

### Tips for gradient text in Figma:
- Type the text
- Set fill to **Linear Gradient**
- Stops: `#00F2FE` → `#A18CD1` → `#FBC2EB`
- Direction: left → right (90°)

---

## Step 4 — Build Desktop Screens

Go to `📱 Desktop Screens` page.

Create frames in this order:

| # | Frame Name              | Size        |
|---|-------------------------|-------------|
| 1 | Home — Landing          | 1440 × 3200 |
| 2 | Browse — Explore        | 1440 × 2400 |
| 3 | Listing Detail          | 1440 × 2200 |
| 4 | Dashboard               | 1440 × 2600 |
| 5 | Create Listing — Step 1 | 1440 × 900  |
| 6 | Create Listing — Step 2 | 1440 × 900  |
| 7 | Create Listing — Step 3 | 1440 × 900  |
| 8 | Inbox / Messages        | 1440 × 900  |
| 9 | Login                   | 1440 × 900  |
|10 | Register                | 1440 × 900  |
|11 | Admin Dashboard         | 1440 × 1200 |
|12 | Admin Listings          | 1440 × 1600 |
|13 | Admin Reports           | 1440 × 1600 |
|14 | Payment Page            | 1440 × 900  |
|15 | Notifications           | 1440 × 2000 |
|16 | Availability Calendar   | 1440 × 1200 |

### Background setup for each frame:
1. Fill: `#030712`
2. Add rectangle layer (full frame): radial gradient mesh
   - Radial 1: center 20% 50%, `rgba(79,172,254,0.08)` → transparent
   - Radial 2: center 80% 80%, `rgba(161,140,209,0.08)` → transparent
   - Radial 3: center 40% 20%, `rgba(79,172,254,0.06)` → transparent
3. Add rectangle layer (full frame): grid lines
   - Fill: transparent
   - Stroke: `rgba(255,255,255,0.02)` 1px
   - Use Figma's grid overlay: 50px columns + rows

---

## Step 5 — Build Mobile Screens

Go to `📲 Mobile Screens` page.

| # | Frame Name         | Size      |
|---|--------------------|-----------|
| 1 | Mobile — Home      | 375 × 2800|
| 2 | Mobile — Browse    | 375 × 3200|
| 3 | Mobile — Dashboard | 375 × 3600|
| 4 | Mobile — Login     | 375 × 812 |
| 5 | Mobile — Register  | 375 × 812 |
| 6 | Mobile — Inbox     | 375 × 812 |

---

## Step 6 — Build Overlays

Go to `🔲 Overlays` page.

| # | Frame Name              | Size      |
|---|-------------------------|-----------|
| 1 | User Dropdown           | 224 × 220 |
| 2 | Mobile Nav Drawer       | 375 × 480 |
| 3 | Toast — Success         | 320 × 60  |
| 4 | Toast — Error           | 320 × 60  |
| 5 | Toast — Info            | 320 × 60  |

---

## Step 7 — Prototype Connections

Add these prototype flows:

| From                    | Trigger      | To                      |
|-------------------------|--------------|-------------------------|
| Navbar "Explore"        | Click        | Browse Page             |
| Navbar "List Item"      | Click        | Create Listing Step 1   |
| Navbar "Dashboard"      | Click        | Dashboard               |
| Navbar User Avatar      | Click        | User Dropdown overlay   |
| Home SearchBar          | Click Submit | Browse Page             |
| Home Category Card      | Click        | Browse Page             |
| Home Listing Card       | Click        | Listing Detail          |
| Browse Listing Card     | Click        | Listing Detail          |
| Listing "Confirm Booking"| Click       | Dashboard               |
| Dashboard "Pay Now"     | Click        | Payment Page            |
| Dashboard "New Listing" | Click        | Create Listing Step 1   |
| Wizard "Continue"       | Click        | Next Step (same frame)  |
| Wizard "Publish"        | Click        | Dashboard               |
| Login "Sign In"         | Click        | Dashboard               |
| Login "Create one free" | Click        | Register                |
| Register "Create Account"| Click       | Dashboard               |
| Navbar Logo             | Click        | Home                    |

---

## Step 8 — Auto Layout Tips

Use Auto Layout on:
- Navbar (horizontal, space-between)
- Button components (horizontal, center)
- Card bodies (vertical, gap:16-20px)
- Form groups (vertical, gap:8px)
- Grid sections (use Figma grid layout)
- Stats row (horizontal, gap:24px)

---

## Step 9 — Export Settings

For developer handoff:
- Components: Export at 1x PNG + SVG
- Icons: Export as SVG
- Images: Export at 2x PNG
- Design tokens: Use Figma Tokens plugin to export as JSON

---

## Recommended Figma Plugins

| Plugin              | Use                                      |
|---------------------|------------------------------------------|
| **Figma Tokens**    | Sync design tokens with code             |
| **Unsplash**        | Add real property/vehicle photos         |
| **Iconify**         | Get SVG icons (Heroicons, Lucide)        |
| **Blobs**           | Generate organic background shapes      |
| **Noise & Texture** | Add subtle grain to glass surfaces      |
| **html.to.design**  | Import your live app directly to Figma  |
| **Figma to Code**   | Export Tailwind CSS from components     |

---

## Color Palette Quick Reference

```
┌─────────────────────────────────────────────────────┐
│  BACKGROUNDS                                        │
│  ■ #030712  Base (space black)                      │
│  ■ #0A0F1E  Surface                                 │
│  ■ rgba(15,23,42,0.40)  Glass                       │
├─────────────────────────────────────────────────────┤
│  ACCENTS                                            │
│  ■ #00F2FE  Cyan  (primary CTA)                     │
│  ■ #4FACFE  Blue  (secondary)                       │
│  ■ #A18CD1  Purple (premium)                        │
│  ■ #FBC2EB  Pink  (lifestyle)                       │
├─────────────────────────────────────────────────────┤
│  TEXT                                               │
│  ■ #FFFFFF  Primary                                 │
│  ■ #94A3B8  Secondary                               │
│  ■ #64748B  Muted                                   │
├─────────────────────────────────────────────────────┤
│  STATUS                                             │
│  ■ #10B981  Success (emerald)                       │
│  ■ #F59E0B  Warning (amber)                         │
│  ■ #EF4444  Danger  (red)                           │
└─────────────────────────────────────────────────────┘
```

---

## Typography Quick Reference

```
Headings  →  Outfit (Google Fonts)
Body      →  Plus Jakarta Sans (Google Fonts)

H1  Outfit ExtraBold 72px  #FFFFFF
H2  Outfit Bold      48px  #FFFFFF
H3  Outfit Bold      30px  #FFFFFF
H4  Outfit Bold      24px  #FFFFFF

Body XL   Plus Jakarta Sans Light    20px  #94A3B8
Body LG   Plus Jakarta Sans Regular  16px  #FFFFFF
Body MD   Plus Jakarta Sans Regular  15px  #FFFFFF
Body Base Plus Jakarta Sans Regular  14px  #94A3B8
Body SM   Plus Jakarta Sans Regular  13px  #94A3B8
Body XS   Plus Jakarta Sans Regular  12px  #64748B

Labels    Plus Jakarta Sans SemiBold 13px  #94A3B8  UPPERCASE  0.05em
Buttons   Outfit SemiBold            14px  #FFFFFF
Badges    Outfit Bold                10px  UPPERCASE  0.05em
```

---

## Spacing System

```
4px   8px   12px   16px   20px   24px
32px  40px  48px   64px   80px   96px
```

---

## Border Radius System

```
8px   12px   16px   20px   24px   32px   9999px(pill)
```

---

## Fastest Way to Get Started

If you want to skip manual building:

1. Run your app: `php artisan serve`
2. Open Chrome → install **html.to.design** extension
3. Visit each page of your app
4. Click the extension → "Import to Figma"
5. It will create editable Figma layers from your actual HTML/CSS
6. Then apply the component library from this spec on top

This gives you a 90% accurate Figma file in minutes.
