---
title: "Gitarre designen ohne CAD-Kenntnisse: Der neue HITZEN audio GuitarBuilder"
date: "2026-12-27"
cover: "/images/blog/guitarbuilder-2D-abpausen.png"
description: "Eigene E-Gitarren und E-Bässe im Browser planen – von der ersten Kontur über Mensur, Halswinkel und Kabelbohrungen bis zum fertigen 1:1-Plan für Drucker, CNC oder Shaper Origin."
---

# Gitarre designen ohne CAD-Kenntnisse: Der neue HITZEN audio GuitarBuilder

Wer schon einmal versucht hat, eine eigene E-Gitarre oder einen eigenen Bass komplett selbst zu entwerfen, kennt das Problem: Entweder man zeichnet tagelang mit Kurvenlineal auf riesigen Bögen Millimeterpapier – oder man kämpft sich wochenlang durch komplexe CAD-Programme wie Fusion 360 oder Rhino, die eigentlich für Maschinenbau gedacht sind.

Genau vor dieser Hürde stand ich in der Werkstatt selbst. Bisher habe ich vor allem klassische T- und S-Style-Gitarren gebaut, wollte aber endlich meine eigenen Designs umsetzen – ohne erst CAD studieren zu müssen. Also habe ich mir das Werkzeug gebaut, das ich mir als Gitarrenbauer immer gewünscht habe: den **GuitarBuilder by HITZEN audio**.

- **Projekt:** GuitarBuilder by HITZEN audio (Browser-App für E-Gitarre & E-Bass)
- **Zielgruppe:** Gitarrenbauer, Hobby-Luthier & Custom-Shop-Tüftler ohne CAD-Vorwissen
- **Plattform:** Läuft direkt im Browser – kostenlos, ohne Account, mit lokalem Auto-Save
- **Exporte:** 1:1 PDF (A0 & gekachelt A4/A3), Shaper Origin SVG (mit Frästiefen), CNC-DXF & `.guitar.json`

---

## Warum klassisches CAD im Gitarrenbau oft im Weg steht

Ein normales CAD-Programm weiß nicht, was eine **647,7-mm-Mensur** ist, warum der **Halswinkel** bei einer Tune-O-Matic-Brücke anders sein muss als bei einer flachen Hardtail-Bridge, oder wie viel Rest-Holz unter dem **Trussrod** am ersten Bund stehen bleiben sollte, damit man beim Hals-Shaping nicht plötzlich ins Metall schleift.

Der GuitarBuilder denkt von Grund auf wie ein Gitarrenbauer. Die gesamte Mathematik im Hintergrund orientiert sich an bewährten Werkstatt-Standards (wie Martin Kochs *Building Electric Guitars* und den Methoden der *Crimson Guitars School of Luthiery*).

![2D Draufsicht mit Bild zum Abpausen der Form](/images/blog/guitarbuilder-2D-abpausen.png)
---

## Die wichtigsten Features aus der Werkstatt-Praxis

### 1. Starten mit echten Vorlagen – oder frei abpausen
Du musst nicht bei einem leeren Blatt anfangen. Für **E-Gitarren** (6-Saiter) und **E-Bässe** (4- und 5-Saiter) sind klassische Formen wie `'62 Strat`, `Telecaster`, `Les Paul`, `LP Special Double-Cut`, `Precision Bass`, `Jazz Bass` und `StingRay` direkt als Startpunkt hinterlegt.

Noch cooler: Mit der **Abpausen-Funktion („Trace“)** kannst du dir einfach ein Foto oder einen Blueprint in die 2D-Ansicht laden, maßstabsgetreu an Sattel und Brücke ausrichten, sperren – und die glatten Kurvenpunkte von **Korpus, Kopfplatte, Schlagbrett und E-Fach** direkt darüber nachziehen oder frei abwandeln.

### 2. Mensur, Halswinkel & Konstruktion automatisch im Griff
Sobald du Mensur, Bundzahl, Brücke (Hardtail, Tremolo oder Tune-O-Matic + Stopbar), Griffbrettstärke und Reveal einstellst, rechnet das Tool live den exakten **Halswinkel**, die **Halstaschentiefe** und das **Rest-Holz** aus – sichtbar in einer eigenen **2D-Seitenansicht**.

Du kannst frei zwischen **geschraubtem Hals (Bolt-On)** – wahlweise mit verschiebbarer Halsplatte oder frei platzierbaren **4×, 5× oder 6× Ferrules** – und **eingeleimtem Hals (Set-Neck / Mortise & Tenon)** umschalten.

### 3. Kabelkanäle, Fräsungen & „Decke abnehmen“
Einer der klassischsten Momente beim Eigenbau: Man hat die Decke schon aufgeleimt und merkt erst danach, dass man gar nicht mehr weiß, wie das Kabel vom Hals-Pickup ins E-Fach kommen soll.

Im GuitarBuilder planst du **3D-Kabelbohrungen** (inkl. automatischer Berechnung von Bohrlänge, Bohrwinkel und Durchbruch-Warnung) genauso wie **offene Fräskanäle** und **Weight-Relief-Kammern**. Mit einem Klick auf **„Ohne Decke“** blendest du in 2D die Decke und Hardware aus und siehst exakt die Fräsungen, die vor dem Aufleimen ins Korpus-Unterteil müssen.

![Kantenmodell mit Snapping](/images/blog/guitarbuilder-kantenmodus.png)

### 4. Kantenmodell, Smart Snapping & Live-Sicherheits-Checks
Für das exakte Ausrichten von Potis, Schaltern, Buchse und Hals-Ferrules lässt sich jederzeit auf ein transparentes **Kantenmodell (Wireframe)** umschalten, bei dem das Millimeter-Raster voll durchscheint. Dank **Smart Snapping** rasten Potis und Ferrules automatisch aneinander (und an der Mittellinie) ein.

Im Hintergrund läuft ständig eine **Plausibilitätsprüfung**, die dich warnt, wenn z. B. zu wenig Holz unter dem Trussrod bleibt, ein E-Fach zu tief gefräst wäre oder eine Halsschraube zu nah am Cutaway-Rand sitzt.

### 5. Holz, Beizen & 3D-Explosionsansicht
Bevor das erste Stück Holz unter die Fräse kommt, kannst du verschiedene Tonhölzer (*Flamed/Quilted Maple, Sumpfesche, Erle, Mahagoni, Walnuss, Roasted Maple* usw.) mit **Öl, transluzenten Beizen, Sunburst, Decklacken** (inkl. freiem Color Wheel) und **Faux Binding** ausprobieren.

In der **3D-Vorschau** drehst du dein Design aus jedem Blickwinkel, schaltest den **Röntgenmodus (X-Ray)** für interne Kammern und Kabelbohrungen ein – oder ziehst die Gitarre über den **Explosionsansicht-Slider** Schicht für Schicht auseinander.

![Screenshot: 3D-Vorschau mit Farbwähler](/images/blog/guitarbuilder-3d-ansicht.png)

### 6. Direkt vom Browser auf die Werkbank (1:1 Export)
Wenn das Design steht, spuckt der GuitarBuilder dir direkt fertige Werkstatt-Dateien im Maßstab **1:1 (in Millimetern)** aus:
- **1:1 PDF** als großer **A0-Plotterplan** oder **gekachelt für normale A4/A3-Drucker** (inkl. Passermarken, Bundtabelle und 100-mm-Kalibrierleiste)
- **Shaper Origin SVG** mit offizieller Farbcodierung und Frästiefen (`shaper:cutDepth`) für Korpus, Kammern, Hals und Schlagbrett
- **CNC-DXF** mit sauber getrennten Layern für alle, die auf einer klassischen CNC fräsen
- **Automatische Stückliste (BOM)** & **Pre-Glue / Pre-Spray Checklisten**, damit beim Bauen nichts vergessen wird.

---

## Fazit

Der GuitarBuilder ersetzt keinen guten Hobel und keine ruhige Hand an der Oberfräse – aber er nimmt dir die komplette Angst vor der Konstruktion und verhindert teure Denkfehler, noch bevor der erste Span fällt.

Probier das Tool gerne einfach direkt im Browser aus – deine Projekte werden automatisch lokal gespeichert und lassen sich jederzeit als `.guitar.json`-Datei sichern oder an Freunde weitergeben.

Hast du Feedback, Ideen für weitere Features oder planst gerade dein erstes eigenes Instrument und brauchst Unterstützung bei der Umsetzung (oder bei Fräs-Templates)? Schreib mir gerne – ich freue mich über jedes neue Design aus der Community!
