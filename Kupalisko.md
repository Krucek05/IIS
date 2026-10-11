# Koupaliště — zadání informačního systému

[Přehled projektu](README.md) · [Obecné zadání](GeneralAssignment.md)

## Popis systému

Provozovatelka Tatiana se rozhodla zmodernizovat městské koupaliště, které dosud fungovalo na papírových lístcích a excelovských tabulkách. Chce informační systém, který pomůže spravovat kapacity bazénů, kurzy pro veřejnost a prodej vstupů, a zároveň zákazníkům usnadní plánování návštěvy.

Koupaliště se skládá z více bazénů (např. velký bazén, dětský bazén, plavecký bazén), přičemž každý bazén má svou kapacitu (maximální počet návštěvníků najednou) a případně i typ (vnitřní/venkovní, teplota vody). Koupaliště nabízí různé typy vstupů – jednorázový vstup, časově omezený vstup (např. 2 hodiny) nebo permanentku na určitý počet vstupů/dní. Kromě volného koupání koupaliště pořádá kurzy (např. plavání pro děti, aqua-aerobik), které mají svůj rozvrh (datum, čas, kapacita, instruktor) a zákazníci se na ně mohou předem přihlásit. Ke kurzu se eviduje i docházka účastníků. Systém by měl hlásit, když je kapacita bazénu nebo kurzu naplněna, a neumožnit další přihlášení/vstup nad rámec kapacity.

## Uživatelské role

Uživatelé budou moci systém využívat následujícím způsobem:

### Administrátor

- spravuje uživatele a jejich role
- spravuje bazény a jejich kapacity

### Instruktor / plavčík

- vytváří a spravuje kurzy (rozvrh, kapacita, popis)
- eviduje docházku účastníků kurzu
- zaznamenává případné mimořádné události (např. překročení kapacity, incident)

### Zákazník (registrovaný)

- kupuje jednorázové vstupy nebo permanentky
- přihlašuje se na kurzy podle volné kapacity
- vidí historii svých vstupů a přihlášení na kurzy
- upravuje svůj profil

### Návštěvník (neregistrovaný)

- prohlíží si aktuální obsazenost bazénů a nabídku kurzů
- vidí ceník a otevírací dobu

## Tipy na možná rozšíření

- online rezervace konkrétního časového pásma při vysoké návštěvnosti (např. rezervace vstupu na konkrétní hodinu, když je koupaliště přeplněné)
- přehled aktuální obsazenosti bazénů v reálném čase (např. semafor volno/plno)
- věrnostní program a slevy pro rodiny nebo při opakovaných nákupech permanentek
- případně jiné (popište v dokumentaci).
