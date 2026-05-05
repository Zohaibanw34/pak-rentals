# Pak Rentals — Figma Screen Specifications

All frames are **1440 × auto** (desktop) unless noted.
Background on every frame: `#030712` + `pr-aurora-bg` radial gradient layer.

---

## FRAME 1 — Home / Landing Page
**Route:** `/`  **Frame size:** 1440 × 3200

### Layer order (bottom → top)
1. `bg-base` fill `#030712`
2. `aurora-bg` — 3 radial gradients blurred 60px, animated
3. `grid-lines` — 50×50 grid, 2% white opacity
4. `Navbar` component (sticky, 80px)
5. `Hero Section` (min-height 600px)
6. `Categories Section`
7. `Featured Listings Section`

### Hero Section — 1440 × 700
```
Layout: flex column center, padding 40px 32px 80px

[Orb Cyan]   position: absolute top:-100 left:-200  size:500×500  blur:80px  fill:#00F2FE  opacity:0.15
[Orb Purple] position: absolute bottom:-150 right:-200  size:600×600  blur:80px  fill:#A18CD1  opacity:0.15

[Badge Pill]
  fill: rgba(255,255,255,0.05)  border: 1px solid rgba(56,189,248,0.30)
  backdropBlur: 12px  borderRadius: 9999px  padding: 8px 16px
  shadow: 0 0 15px rgba(0,242,254,0.15)
  children:
    [Dot] size:8×8  borderRadius:9999px  fill:#00F2FE  animation:pulse
    [Text] "PAKISTAN'S #1 RENTAL MARKETPLACE"
           font: Plus Jakarta Sans SemiBold 12px #00F2FE  letterSpacing:0.1em

[H1]
  "Rent Anything in"  font: Outfit ExtraBold 72px #FFFFFF  lineHeight:1.2
  "Pakistan"          font: Outfit ExtraBold 72px  gradient-text (cyan→purple→pink)
  marginTop: 24px

[Subtitle]
  "Experience the future of rentals. Homes, Vehicles, Shadi Wear & More – Nationwide."
  font: Plus Jakarta Sans Light 20px #94A3B8  maxWidth:672px  lineHeight:1.7
  marginTop: 24px

[SearchBar component]  marginTop: 40px  maxWidth: 768px

[City Tags row]  marginTop: 32px  gap:12px  justify:center
  Tags: 🏠 Bahawalpur  🏙️ Lahore  🌆 Karachi  🕌 Islamabad
```

### Categories Section — 1440 × 480
```
padding: 80px 32px
maxWidth: 1400px  margin: 0 auto

[Section Header]
  "Browse by " font: Outfit Bold 30px #FFFFFF
  "Category"   font: Outfit Bold 30px #A18CD1

[Grid] 5 columns  gap:24px
  5× CategoryCard component
  Icons: 🏠 Properties  🏎️ Vehicles  👗 Shadi Wear  💻 Electronics  🔧 Tools
```

### Featured Listings Section — 1440 × 900
```
padding: 0 32px 128px
maxWidth: 1400px  margin: 0 auto

[Section Header row]
  Left:
    "Featured " font: Outfit Bold 30px #FFFFFF
    "Listings"  font: Outfit Bold 30px #00F2FE
    subtitle: "Discover top-rated rentals across the country."
              font: Plus Jakarta Sans Regular 14px #64748B
  Right:
    ButtonOutline "View All →"

[Grid] 4 columns  gap:24px
  4× ListingCard component
```

---

## FRAME 2 — Browse / Explore Page
**Route:** `/browse`  **Frame size:** 1440 × 2400

```
[Navbar]

[Page Header]  padding: 40px 32px 0
  Back link: "← Back to Home"  font: Plus Jakarta Sans Regular 14px #94A3B8
  H1: "Browse " + gradient "Listings"  font: Outfit Bold 48px
  Subtitle: "Discover verified rentals across Pakistan"  font: 14px #94A3B8

[Filter Panel]  GlassPanel  borderRadius:32px  padding:32px  margin:32px
  Grid 5 columns:
    [Search Input]  col-span:2  label:"🔍 Search"  height:56px
    [Category Select]  label:"📂 Category"  height:56px
    [City Input]  label:"📍 City"  height:56px
    [Price Range]  label:"💰 Price / Day (Rs)"  2× inputs side by side

  [Loading indicator]  row  gap:12px  color:#00F2FE  animate:pulse
    spinner SVG + "Filtering through the matrix..."

[Results Count row]
  "Found X stunning results"  font: Plus Jakarta Sans Medium 14px #94A3B8
  ButtonPrimary "✨ List Your Item"

[Listings Grid]  4 columns  gap:32px
  12× ListingCard component

[Pagination]  GlassPanel  borderRadius:16px  padding:8px  centered
```

---

## FRAME 3 — Listing Detail Page
**Route:** `/listings/{id}`  **Frame size:** 1440 × 2200

```
[Navbar]

[Header slot]
  "← Back to Browse"  font: 14px #94A3B8

[Image Gallery]  height:450px  grid 3-col  gap:16px  margin:24px 32px
  [Main Image]  col-span:2  borderRadius:32px  overflow:hidden
    img object-cover  hover:scale(1.05)
    overlay: gradient-to-top from #030712
    label pill "Main Photo" bottom-left
  [Side Images]  2 rows  gap:16px
    [Image 2]  borderRadius:32px
    [Image 3]  borderRadius:32px
      overlay: "＋ Show all photos"  bg:rgba(0,0,0,0.60)  backdropBlur:4px

[Content Grid]  3 columns  gap:48px  padding:0 32px

  [LEFT col-span:2]
    [Title Block]
      H1: listing title  font: Outfit Bold 48px #FFFFFF
      Meta row: 📍 city  ·  Category pill  ·  ★ 4.8 amber
      Attribute pills (bedrooms / vehicle model)

    [Host Row]  GlassPanel  borderRadius:32px  padding:20px
      Avatar circle 56×56  gradient purple→pink  initial letter
      "Hosted by Name"  font: Outfit Bold 16px
      "✓ Identity Verified"  font: 12px #00F2FE
      ButtonOutline "Message Host"

    [Description]  GlassPanel  borderRadius:32px  padding:24px
      H3 "✨ About this Listing"  font: Outfit Bold 20px
      Body text  font: Plus Jakarta Sans Light 15px #94A3B8  lineHeight:1.7

  [RIGHT col:1]  sticky top:96px
    [Booking Panel]  GlassPanel  borderRadius:32px  padding:24px
      borderTop: 2px solid #A18CD1
      shadow: 0 10px 40px rgba(161,140,209,0.15)
      Ambient glow: absolute top-right  32×32  fill:#A18CD1/20  blur:50px

      Price: "Rs X,XXX" gradient-text 30px  "/ day" 14px #94A3B8
      Weekly note if available

      [Booking Form — Livewire]
        Start Date input
        End Date input
        Price breakdown table
        Total row  gradient-text 20px bold
        ButtonPrimary "Confirm Booking Request"  full-width  py:16px
```

---

## FRAME 4 — Dashboard
**Route:** `/dashboard`  **Frame size:** 1440 × 2600

```
[Navbar]

[Page Content]  maxWidth:1400px  padding:32px

  [Header row]
    H1: "Welcome back, Name 👋"  font: Outfit Bold 36px
        "Name" = gradient-text
    Subtitle: date + "Your Rental Dashboard"  font: 14px #94A3B8
    ButtonPrimary "✨ New Listing"

  [Success Alert]  AlertBanner success variant  (conditional)

  [Stats Row]  3 columns  gap:24px
    StatCard cyan   "Listings"         value
    StatCard purple "Pending Payments" value
    StatCard pink   "Open Reports"     value

  [Content Grid]  2 columns  gap:32px

    [My Listings Panel]  GlassPanel  borderRadius:32px  padding:32px
      Header: "🏠 My Listings"  +  "Add New →" link cyan
      List of listing rows (title, city, price, status badge, calendar link)
      Empty state: 📭 emoji + CTA

    [My Rentals Panel]  GlassPanel  borderRadius:32px  padding:32px  col-span:2
      Header: "👜 My Rentals (As Renter)"  +  "Find More →" link pink
      3-col grid of BookingCard components
      Empty state: 👜 emoji + CTA

    [Booking Requests Panel]  GlassPanel  borderRadius:32px  padding:32px
      Header: "📬 Booking Requests (As Host)"
      List of BookingCard components with Approve/Reject buttons
      Empty state: 📮 emoji
```

---

## FRAME 5 — Create Listing Wizard
**Route:** `/listings/create`  **Frame size:** 1440 × 900

```
[Navbar]

[Centered Container]  maxWidth:896px  margin:0 auto  padding:48px 32px

  [Wizard Card]  GlassPanel  borderRadius:32px  overflow:hidden
    shadow: 0 20px 50px rgba(0,0,0,0.80)
    border: 1px solid rgba(56,189,248,0.30)

    [Header]  padding:40px 32px 32px  borderBottom  fill:rgba(255,255,255,0.05)
      H1: "List Your " + gradient "Item"  font: Outfit Bold 30px  centered
      ProgressStepper component  maxWidth:512px  centered

    [Step Body]  padding:40px  minHeight:450px
      STEP 1 — Category Grid
        5-col grid of category buttons (glass, hover cyan)
        OR selected category display + subcategory select

      STEP 2 — Details Form
        Title input
        Description textarea
        City + Tehsil inputs (2-col)
        Dynamic attribute (bedrooms / vehicle model / wear size)
        Image upload dropzone

      STEP 3 — Pricing
        5-col grid: price inputs left (3 cols) + live preview right (2 cols)
        Live Preview card: GlassPanel  sticky  shows daily/weekly/monthly/deposit

    [Footer]  padding:24px 40px  fill:rgba(255,255,255,0.05)  borderTop
      Back button (outline)  +  Continue/Publish button (primary)
```

---

## FRAME 6 — Inbox / Messages
**Route:** `/inbox`  **Frame size:** 1440 × 900

```
[Navbar]

[Page]  maxWidth:1400px  padding:32px  height:calc(100vh - 80px)

  [Header]  "✉️ Messages"  font: Outfit Bold 30px
  
  [Chat Container]  GlassPanel  borderRadius:32px  flex  overflow:hidden  flex:1

    [Sidebar]  width:320px  borderRight:1px solid rgba(255,255,255,0.10)
      fill: rgba(0,0,0,0.40)
      Header: "CONVERSATIONS"  font: 12px uppercase tracking-widest #64748B
      Thread list:
        Each thread: padding:20px  borderBottom  hover:fill(rgba(255,255,255,0.05))
          Avatar circle 48×48  gradient blue→purple  initial
          Name  font: Outfit Bold 14px
          Listing title  font: 11px #00F2FE
          Last message  font: 12px #94A3B8  (bold white if unread)
          Timestamp  font: 10px #64748B

    [Chat Area]  flex:1  flex-col
      [Chat Header]  padding:20px  borderBottom  fill:rgba(255,255,255,0.05)
        Online dot 8×8 emerald  +  Partner name  +  Listing tag

      [Messages]  flex:1  overflow-y:auto  padding:24px  gap:24px
        ChatBubble sent / received variants

      [Input Row]  padding:20px  borderTop  fill:rgba(255,255,255,0.05)
        Textarea  +  Send button 56×56 rounded-2xl fill:#4FACFE
```

---

## FRAME 7 — Login Page
**Route:** `/login`  **Frame size:** 1440 × 900

```
[Background]  fill:#030712
[Mesh BG]  radial gradients
[Grid Lines]
[Orb Blue]   position:fixed top:-100 left:-100  size:400×400  blur:80px  fill:#3B82F6  opacity:0.40
[Orb Violet] position:fixed bottom:-80 right:-80  size:350×350  blur:80px  fill:#7C3AED  opacity:0.35

[Center Column]  flex-col  align:center  padding:32px

  [Logo]
    Icon 56×56  borderRadius:16px  fill:linear-gradient(135deg,#2563EB,#7C3AED)
    animation: pulseGlow
    Text "Pak Rentals"  font: Space Grotesk Bold 21px  gradient blue→violet

  [Auth Card]  maxWidth:420px  GlassPanel  padding:36px  borderRadius:16px
    H1 "Welcome back 👋"  font: Space Grotesk Bold 24px #FFFFFF  centered
    Subtitle  font: 13px #94A3B8  centered

    [Error Alert]  pr-alert-danger  (conditional)

    [Form]
      Email label + input
      Password label + input  (with "Forgot password?" link right-aligned)
      Remember me checkbox row
      ButtonPrimary "Sign In"  full-width  height:48px

    [Footer]  centered  "Don't have an account? Create one free →"
              font: 13px  link: #93C5FD
```

---

## FRAME 8 — Register Page
**Route:** `/register`  **Frame size:** 1440 × 900

```
Same background as Login.

[Auth Card]  maxWidth:420px
  H1 "Create Account 🚀"
  Subtitle "Join Pakistan's premier rental marketplace"

  [Form]
    Name input
    Email input
    Password input
    Confirm Password input
    Terms checkbox + link
    ButtonPrimary "Create Account"  full-width

  [Footer]  "Already have an account? Sign in →"
```

---

## FRAME 9 — Admin Dashboard
**Route:** `/admin`  **Frame size:** 1440 × 1200

```
[Navbar]

[Page]  maxWidth:1500px  padding:24px  flex-row  gap:24px

  [AdminSidebar component]  width:240px

  [Main Content]  flex:1
    H2 "Platform Analytics"  font: Outfit Bold 28px
    Subtitle: month/year

    [Stats Grid]  4 columns  gap:24px
      StatCard cyan   "Total Revenue"    Rs X,XXX
      StatCard purple "Active Users"     X,XXX
      StatCard green  "Total Bookings"   X,XXX
      StatCard pink   "Pending Listings" X

    [Charts Grid]  2 columns  gap:32px
      [Bar Chart Card]  GlassPanel  borderRadius:32px  padding:32px
        H3 "📊 Listings by Category"
        Bar chart: 5 bars  colors: cyan/purple/pink/emerald/amber
        Each bar: gradient fill, hover tooltip

      [Quick Actions Card]  GlassPanel  borderRadius:32px  padding:32px
        H3 "⚡ Quick Actions"
        2× action rows (Review Listings, Review Reports)
        Each: icon badge + title + subtitle + arrow
```

---

## FRAME 10 — Payment Page
**Route:** `/bookings/{id}/pay`  **Frame size:** 1440 × 900

```
[Navbar]

[Centered]  maxWidth:672px  padding:32px

  [Payment Card]  GlassPanel  borderRadius:32px  overflow:hidden
    [Top Accent Bar]  height:6px  fill:linear-gradient(90deg,#00F2FE,#A18CD1)

    [Body]  padding:32px
      H2 "💳 Complete Payment"  font: Outfit Bold 24px

      [Booking Summary]  fill:rgba(255,255,255,0.05)  borderRadius:16px  padding:24px
        Ambient glow top-right
        Rows: Listing / Dates / Total
        Total: gradient-text 24px bold

      [Payment Methods]  3× radio options
        Each: border  hover:border-cyan  padding:16px  borderRadius:12px
        JazzCash 💚 / EasyPaisa 🟠 / Bank Transfer 🏦

      [Demo Note]  amber tinted box  "Demo Mode Active"

      ButtonPrimary "Confirm Payment · Rs X,XXX"  full-width  height:56px
```

---

## FRAME 11 — Notifications Page
**Route:** `/notifications`  **Frame size:** 1440 × 2000

```
[Navbar]

[Content]  maxWidth:1000px  padding:48px 32px

  H2 "🔔 Notifications"  font: Outfit Bold 36px
  Subtitle  font: 14px #94A3B8

  4× Notification Sections (GlassPanel each):
    1. ✉️ Unread Messages
    2. 💳 Pending Payments
    3. 📬 Hosting Requests
    4. 🚩 My Open Reports

  Each section:
    Header: icon + title + count badge
    List rows: content + CTA button
    Empty state: emoji + message
```

---

## MOBILE FRAMES (375px wide)

### Mobile — Home
```
Frame: 375 × 2800
Navbar: hamburger menu  height:64px
Hero: single column  H1: 48px  search bar: stacked
Categories: 2-col grid
Featured: 1-col list
```

### Mobile — Browse
```
Frame: 375 × 3200
Filters: stacked single column
Grid: 1-col listing cards
```

### Mobile — Dashboard
```
Frame: 375 × 3600
Stats: 1-col
Panels: full-width stacked
```

### Mobile — Login
```
Frame: 375 × 812
Full-screen auth card  padding:24px
```

---

## OVERLAY FRAMES

### User Dropdown Menu
```
Frame: 224 × 220
Position: top-right of navbar
UserDropdown component
```

### Mobile Navigation Drawer
```
Frame: 375 × auto
fill: rgba(3,7,18,0.95)  backdropBlur:20px
borderBottom: 1px solid rgba(255,255,255,0.10)
Links stacked  padding:16px
```

### Toast Notification
```
Frame: 320 × 60
position: fixed top:20 right:20
GlassPanel  borderRadius:12px  padding:16px 24px
borderLeft: 4px solid accent
font: Plus Jakarta Sans SemiBold 14px #FFFFFF
```
